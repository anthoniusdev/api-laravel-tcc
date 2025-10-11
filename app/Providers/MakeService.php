<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;

class MakeService extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Artisan::command('make:service {name}', function ($name) {
            $servicePath = app_path('Services');
            if (!file_exists($servicePath)) {
                mkdir($servicePath, 0755, true);
            }
            $servicePath .= "/{$name}.php";
            if (file_exists($servicePath)) {
                $this->error("Service {$name} already exists!");
                return;
            }

            $stub = "<?php
            
namespace App\Services;
            
class {$name}
{
    //
}
            ";
            file_put_contents($servicePath, $stub);
            $this->info("Service {$name} created successfully. App/Services/{$name}.php");
        })->describe('Create a new service class');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
