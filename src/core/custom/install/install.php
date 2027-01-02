<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Forbidden: CLI only.');
}

$basePath = dirname(__DIR__, 3) . '/';
$args = $argv ?? [];
$auto = in_array('--auto', $args, true);
$force = in_array('--force', $args, true);

define('MODX_API_MODE', true);
define('MODX_BASE_PATH', $basePath);
define('MODX_BASE_URL', '/');
define('MODX_SITE_URL', '/');
define('EVO_CORE_PATH', $basePath . 'core/');
define('IN_INSTALL_MODE', true);
define('IN_MANAGER_MODE', true);
define('MODX_CLI', true);
define('EVO_CLI_USER', 0);

if (!isset($_SERVER['REQUEST_TIME'])) {
    $_SERVER['REQUEST_TIME'] = time();
}
if (!isset($_SERVER['REQUEST_TIME_FLOAT'])) {
    $_SERVER['REQUEST_TIME_FLOAT'] = microtime(true);
}

foreach ([
    'core/storage/blade',
    'core/storage/bootstrap',
    'core/storage/cache',
    'core/storage/sessions',
    'core/storage/updater',
    'core/bootstrap/cache',
    'assets/cache',
] as $relative) {
    $dir = $basePath . $relative;
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

require $basePath . 'index.php';

try {
    $installer = new \EvolutionCMS\Main\Install\Installer($basePath);

    if ($auto && !$force && $installer->isInstalled()) {
        echo "[install] Already installed; skipping.\n";
        exit(0);
    }

    $installer->install();
    echo "[install] OK\n";
    exit(0);
} catch (\Throwable $e) {
    fwrite(STDERR, '[install] ERROR: ' . $e->getMessage() . "\n");
    fwrite(STDERR, $e->getTraceAsString() . "\n");
    exit(1);
}
