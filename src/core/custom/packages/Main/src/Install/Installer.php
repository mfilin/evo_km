<?php

declare(strict_types=1);

namespace EvolutionCMS\Main\Install;

use EvolutionCMS\Facades\Console;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

final class Installer
{
    private string $basePath;

    /** @var object */
    private $evo;

    public function __construct(?string $basePath = null)
    {
        $this->basePath = rtrim($basePath ?: MODX_BASE_PATH, '/\\') . DIRECTORY_SEPARATOR;
        $this->evo = \evolutionCMS();
    }

    public function isInstalled(): bool
    {
        return is_file($this->basePath . 'core/.install') && Schema::hasTable('site_content');
    }

    public function install(): void
    {
        $this->adminPassword();

        $this->ensureDirectories();

        $this->line('Running database migrations...');
        $this->runMigrations();

        $this->line('Seeding project data...');
        $this->seedProjectData();

        $this->line('Ensuring manager administrator...');
        $this->ensureAdminUser();

        $this->line('Clearing caches...');
        $this->finish();

        $this->line('Evolution CMS project installation completed.');
    }

    private function ensureDirectories(): void
    {
        $directories = [
            'core/storage/blade',
            'core/storage/bootstrap',
            'core/storage/cache',
            'core/storage/sessions',
            'core/storage/updater',
            'core/bootstrap/cache',
            'assets/cache',
        ];

        foreach ($directories as $relative) {
            $path = $this->basePath . $relative;
            if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
                throw new RuntimeException('Unable to create directory: ' . $path);
            }
        }
    }

    private function runMigrations(): void
    {
        $exitCode = Console::call('migrate', [
            '--path' => 'custom/install/migrations',
            '--force' => true,
        ]);

        $output = Console::output();
        if ($output !== '') {
            echo $output . (str_ends_with($output, "\n") ? '' : "\n");
        }

        if ($exitCode !== 0) {
            throw new RuntimeException('Database migrations failed with exit code ' . $exitCode);
        }
    }

    private function seedProjectData(): void
    {
        $dataFile = $this->basePath . 'core/custom/install/data/project.json';
        if (!is_file($dataFile)) {
            throw new RuntimeException('Project seed data not found: ' . $dataFile);
        }

        $data = json_decode((string) file_get_contents($dataFile), true, 512, JSON_THROW_ON_ERROR);
        $tables = $data['tables'] ?? [];

        $keys = [
            'categories' => ['id'],
            'system_eventnames' => ['name'],
            'permissions_groups' => ['id'],
            'permissions' => ['id'],
            'user_roles' => ['id'],
            'role_permissions' => ['id'],
            'site_templates' => ['id'],
            'site_htmlsnippets' => ['id'],
            'site_snippets' => ['id'],
            'site_plugins' => ['id'],
            'site_modules' => ['id'],
            'site_content' => ['id'],
            'pagebuilder' => ['id'],
        ];

        foreach ($keys as $table => $keyColumns) {
            $rows = $tables[$table] ?? [];
            foreach ($rows as $row) {
                $attributes = [];
                foreach ($keyColumns as $column) {
                    if (!array_key_exists($column, $row)) {
                        throw new RuntimeException("Seed row for {$table} is missing key column {$column}");
                    }
                    $attributes[$column] = $row[$column];
                }
                DB::table($table)->updateOrInsert($attributes, $row);
            }
            $this->line("  seeded {$table}: " . count($rows));
        }

        $this->seedPluginEvents($data['plugin_events'] ?? []);
        $this->seedSettings($data['settings'] ?? []);
    }

    private function seedPluginEvents(array $events): void
    {
        $count = 0;
        foreach ($events as $event) {
            $pluginId = DB::table('site_plugins')->where('name', $event['plugin'])->value('id');
            $eventId = DB::table('system_eventnames')->where('name', $event['event'])->value('id');

            if (!$pluginId || !$eventId) {
                throw new RuntimeException(sprintf(
                    'Cannot resolve plugin event %s -> %s',
                    $event['plugin'] ?? '?',
                    $event['event'] ?? '?'
                ));
            }

            DB::table('site_plugin_events')->updateOrInsert(
                ['pluginid' => $pluginId, 'evtid' => $eventId],
                ['priority' => (int) ($event['priority'] ?? 0)]
            );
            $count++;
        }
        $this->line("  seeded site_plugin_events: {$count}");
    }

    private function seedSettings(array $settings): void
    {
        foreach ($settings as $name => $value) {
            DB::table('system_settings')->updateOrInsert(
                ['setting_name' => $name],
                ['setting_value' => $value]
            );
        }
        $this->line('  seeded system_settings: ' . count($settings));
    }

    private function ensureAdminUser(): void
    {
        $username = (string) (env('CMS_ADMIN_USERNAME') ?: 'admin');
        $email = (string) (env('CMS_ADMIN_EMAIL') ?: 'admin@local.ru');
        $password = $this->adminPassword();

        $roleId = DB::table('user_roles')->where('name', 'Administrator')->value('id');
        $roleId = $roleId !== null ? (int) $roleId : 0;
        if (!$roleId) {
            $roleId = (int) DB::table('user_roles')->insertGetId([
                'name' => 'Administrator',
                'description' => 'Site administrators have full access to all functions',
            ]);
        }

        $user = DB::table('users')->where('username', $username)->first();
        if ($user) {
            $userId = (int) $user->id;
            $existingEmail = DB::table('user_attributes')->where('internalKey', $userId)->value('email');
            if ($existingEmail === null) {
                $this->insertAdminAttributes($userId, $roleId, $email);
            }
            $this->line("  administrator '{$username}' already exists");
            return;
        }

        $hash = $this->evo->getPasswordHash()->HashPassword($password);
        $userId = (int) DB::table('users')->insertGetId([
            'username' => $username,
            'password' => $hash,
            'cachepwd' => '',
        ]);
        $this->insertAdminAttributes($userId, $roleId, $email);
        $this->line("  created administrator '{$username}'");
    }

    private function adminPassword(): string
    {
        $password = (string) env('CMS_ADMIN_PASSWORD', '');
        if (trim($password) === '') {
            throw new RuntimeException('CMS_ADMIN_PASSWORD is not set. Set it in .env before installing.');
        }

        return $password;
    }

    private function insertAdminAttributes(int $userId, int $roleId, string $email): void
    {
        DB::table('user_attributes')->insert([
            'internalKey' => $userId,
            'role' => $roleId,
            'email' => $email,
            'verified' => 1,
            'createdon' => time(),
            'editedon' => time(),
        ]);
    }

    private function finish(): void
    {
        $installProc = $this->basePath . 'assets/cache/installProc.inc.php';
        if (is_file($installProc)) {
            @unlink($installProc);
        }

        file_put_contents($this->basePath . 'core/.install', (string) time());
        $this->evo->clearCache('full');
    }

    private function line(string $message): void
    {
        echo '[install] ' . $message . PHP_EOL;
    }
}
