<?php

$compiledPath = env('VIEW_COMPILED_PATH');

if ($compiledPath && ! preg_match('/^(?:[A-Za-z]:[\/\\\\]|[\/\\\\])/', $compiledPath)) {
    $compiledPath = base_path($compiledPath);
}

if (DIRECTORY_SEPARATOR === '\\' && $compiledPath) {
    $compiledPath = str_replace('/', '\\', $compiledPath);
}

return [
    'paths' => [
        resource_path('views'),
    ],

    'compiled' => $compiledPath ?: realpath(storage_path('framework/views')),
];
