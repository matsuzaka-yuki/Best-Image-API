<?php

// 系统运行模式配置
    define('MAINTENANCE_MODE', false);    // 维护模式开关
    define('SMART_FORMAT_SELECTION', true); // 智能图片格式选择
    define('RATE_LIMIT_ENABLED', true);   // 访问频率限制开关
    define('REDIRECT_MODE', 1);           // 重定向模式
    define('HOTLINK_PROTECTION', false);   // 防盗链保护开关

// 访问频率限制配置
$rateLimitThreshold = 15; // 每分钟最大请求数限制

// 支持的图片格式配置
$supportedFormats = [
    'webp', // WEBP格式
    'jpg', // JPG格式
    'jpeg', // JPEG格式
    'png', // PNG格式
    'gif', // GIF格式
];

// 文件路径配置
$imageDir = __DIR__ . '/images/';       // 图片存储目录
$blacklistFile = __DIR__ . '/blacklist.txt'; // IP黑名单文件路径
$whitelistFile = __DIR__ . '/whitelist.txt'; // IP白名单文件路径
$rateLimitFile = __DIR__ . '/rate_limit.txt'; // 访问频率记录文件路径

// 防盗链允许域名配置
$allowedDomains = [
    'example.com',
];
