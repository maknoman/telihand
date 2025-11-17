<?php

return [
    'version' => env('APP_VERSION'),
    'demo' => env('IS_DEMO_SITE', false),
    'disable_update_auth' => env('DISABLE_UPDATE_AUTH', false),
    // When true, API requests require 'api.access' permission (stricter).
    // When false, the VerifyApiAccessMiddleware will not block API requests
    // based solely on the 'api.access' permission. Authorization policies
    // on controllers still apply.
    'require_api_access_permission' => env('REQUIRE_API_ACCESS_PERMISSION', false),
];
