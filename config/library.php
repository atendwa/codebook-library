<?php

declare(strict_types=1);

return [
    'projects' => env('LIBRARY_PROJECTS') ?: dirname(base_path()),
];
