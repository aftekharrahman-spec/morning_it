<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Cloud Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Cloudinary credentials can be provided either via a single unified
    | CLOUDINARY_URL connection string:
    |   cloudinary://<api_key>:<api_secret>@<cloud_name>
    | or individual variables:
    |   CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, CLOUDINARY_API_SECRET
    |
    */
    'cloud_url' => env('CLOUDINARY_URL'),
    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),
    'secure' => env('CLOUDINARY_SECURE', true),
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
    'folder' => env('CLOUDINARY_FOLDER', 'morning_it'),
];
