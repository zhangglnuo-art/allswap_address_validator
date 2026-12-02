<?php

declare(strict_types=1);

return [
    'routes' => [
        ['name' => 'page#index', 'url' => '/', 'verb' => 'GET'],
        ['name' => 'api#rules', 'url' => '/api/v1/rules', 'verb' => 'GET'],
        ['name' => 'api#validate', 'url' => '/api/v1/validate', 'verb' => 'POST'],
    ],
];
