<?php

use App\Http\Middleware\HandleInertiaRequests;
use DimitrienkoV\LaravelModules\Enums\RouteTypeEnum;
use Illuminate\Routing\Middleware\SubstituteBindings;

return [
    'paths' => [
        'modules' => 'app/Modules',
        'config' => 'Config',
        'routes' => 'Routes',
        'database' => 'Database',
        'migrations' => 'Migrations',
        'factories' => 'Factories',
        'models' => 'Models',
    ],
    'routing' => [
        'types' => [
            'api' => [
                'prefix' => 'api',
                'middleware' => [SubstituteBindings::class],
            ],
            'web' => [
                'prefix' => null,
                'middleware' => [],
            ],
            'inertia' => [
                'prefix' => null,
                'middleware' => HandleInertiaRequests::class,
            ],
        ],
    ],
];
