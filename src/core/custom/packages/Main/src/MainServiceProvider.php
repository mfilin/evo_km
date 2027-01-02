<?php

declare(strict_types=1);

namespace EvolutionCMS\Main;

use EvolutionCMS\Main\Console\InstallCommand;
use EvolutionCMS\ServiceProvider;

final class MainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
            ]);
        }
    }
}
