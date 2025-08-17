<?php

namespace App\Providers;

use App\Macros\SchemaMacros;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Application;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /** @var Application $app */
        $app = $this->app;

        $this->securitySettings($app);

        JsonResource::withoutWrapping();
        SchemaMacros::register();
    }

    public function securitySettings(Application $app): void
    {
        Model::preventAccessingMissingAttributes();
        Model::preventSilentlyDiscardingAttributes();

        Model::preventLazyLoading(! $app->isProduction());

        Password::defaults(static function (): Password {
            return Password::min(6)->mixedCase()->uncompromised();
        });
    }
}
