<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

echo json_encode([
    'maintenanceMode' => MAINTENANCE_MODE,
    'smartFormatSelection' => SMART_FORMAT_SELECTION,
    'rateLimitEnabled' => RATE_LIMIT_ENABLED,
    'redirectMode' => REDIRECT_MODE,
    'hotlinkProtection' => HOTLINK_PROTECTION,
    'rateLimitThreshold' => $rateLimitThreshold,
    'supportedFormats' => $supportedFormats,
    'imageDir' => str_replace(__DIR__ . '/', '', $imageDir),
    'blacklistFile' => str_replace(__DIR__ . '/', '', $blacklistFile),
    'whitelistFile' => str_replace(__DIR__ . '/', '', $whitelistFile),
    'rateLimitFile' => str_replace(__DIR__ . '/', '', $rateLimitFile),
    'allowedDomains' => $allowedDomains
]);
