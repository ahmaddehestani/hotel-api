<?php

use App\Models\GalleryMedia;

return [
    'media_model' => GalleryMedia::class,
    'disk_name' => 'public',
    'max_file_size' => 50 * 1024 * 1024,
];
