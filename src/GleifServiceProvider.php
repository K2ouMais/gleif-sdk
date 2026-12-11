<?php

declare(strict_types=1);

namespace K2ouMais\Gleif;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class GleifServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('gleif-sdk')
            ->hasConfigFile();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(GleifApi::class, fn (): GleifApi => new GleifApi);
    }
}
