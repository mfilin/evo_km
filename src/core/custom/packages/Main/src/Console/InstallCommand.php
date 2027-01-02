<?php

declare(strict_types=1);

namespace EvolutionCMS\Main\Console;

use EvolutionCMS\Main\Install\Installer;
use Illuminate\Console\Command;

final class InstallCommand extends Command
{
    protected $signature = 'evo:install {--force : Run installation even when it is already installed}';

    protected $description = 'Install or reseed the KM-Initiative Evolution CMS project data';

    public function handle(): int
    {
        $installer = new Installer(MODX_BASE_PATH);

        if (!$this->option('force') && $installer->isInstalled()) {
            $this->info('Evolution CMS project is already installed. Use --force to reseed.');
            return 0;
        }

        try {
            $installer->install();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return 1;
        }

        return 0;
    }
}
