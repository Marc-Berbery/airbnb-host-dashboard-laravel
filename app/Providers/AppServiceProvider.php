<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Platforms\AbstractPlatform;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
                // Check if Doctrine DBAL supports tinyInteger, otherwise register it
       // Ensure Doctrine recognizes 'tinyInteger' type
        if (!Type::hasType('tinyinteger')) {
        Type::addType('tinyinteger', \Doctrine\DBAL\Types\IntegerType::class);
    }

    // Map 'tinyinteger' to 'integer' for the database platform
    $platform = \DB::getDoctrineSchemaManager()->getDatabasePlatform();
    if ($platform instanceof AbstractPlatform) {
        $platform->registerDoctrineTypeMapping('tinyinteger', 'integer');
    }
    }
}
