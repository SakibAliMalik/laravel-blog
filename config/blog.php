<?php

return [
    /*
     * The Eloquent model used as the author/user in the blog.
     * This should be the fully qualified class name of your User model.
     */
    'user_model' => \App\Models\User::class,

    /*
     * Auth middleware applied to admin blog routes.
     * Change this to match your project's authentication middleware.
     */
    'admin_middleware' => ['auth:sanctum'],

    /*
     * The disk used to store media files.
     */
    'storage_disk' => 'public',

    /*
     * Public site URL used for canonical links and the logo in the article schema.
     * Falls back to app.url.
     */
    'frontend_url' => env('FRONTEND_URL'),

    /*
     * Path of a post on the public site, used for the canonical URL.
     * Placeholders: {category}/ and {slug}.
     */
    'post_path' => 'resources/{category}/{slug}',

    /*
     * Publisher name in the article schema. Falls back to app.name.
     */
    'publisher_name' => env('BLOG_PUBLISHER_NAME'),

    /*
     * File types accepted by the media upload, checked against the file contents.
     * Do not add scripts or markup (php, html, svg): uploads are served publicly.
     */
    'upload_mimes' => [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt',
        'mp4', 'webm', 'mov', 'mp3', 'wav', 'ogg',
    ],

    /*
     * Prefix applied to all blog table names.
     * Default: '' → posts, categories, tags, etc.
     * Set to 'blog_' to use prefixed table names: blog_posts, blog_categories, etc.
     */
    'table_prefix' => '',

    /*
     * The attribute(s) on your User model used as the display name in API responses.
     * String: single field  → 'name'
     * Array:  multiple fields joined with a space → ['first_name', 'last_name']
     */
    'user_name_attribute' => ['first_name', 'last_name'],

    /*
     * The timezone in which published_at dates are submitted from the frontend.
     * If set, incoming published_at values are converted from this timezone to UTC before saving.
     * Leave null to skip conversion (when the frontend already sends UTC).
     * Example: 'Asia/Karachi', 'America/New_York'
     */
    'input_timezone' => null,
];
