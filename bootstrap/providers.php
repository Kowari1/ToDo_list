<?php

return [
    App\Providers\AppServiceProvider::class,
];

$app->booted(function () {
    $router = $app['router'];

    $router->group([
        'prefix' => 'api',
        'middleware' => 'api',
    ], function ($router) {
        require base_path('routes/api.php');
    });

    $router->group([
        'middleware' => 'web',
    ], function ($router) {
        require base_path('routes/web.php');
    });
});
