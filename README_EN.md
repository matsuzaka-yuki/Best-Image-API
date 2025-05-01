# Random Image API Service

Modern random image API with intelligent format negotiation and security protection

![logo_20250430_uugai.com_1746025757985.png](https://img.picui.cn/free/2025/04/30/68123d2f187e0.png)

## Features

Current version: v1.5
- 😒Frontend refactored with Vue3
- 🥪Optimized backend logic
- 😶Fixed critical PHP injection vulnerability
- 📸 Random mobile/PC images
- 📸 Random image fetching
- 🖼 Intelligent image format negotiation (WebP preferred)
- 🔒 IP blacklist/whitelist with auto-ban
- 🚦 Granular rate limiting
- 🔗 Domain anti-hotlinking protection
- ⚡ Redis acceleration support
- 😉Nginx cache support
- 📊 Access logging
- 😊AVIF image support (in development)

## Security Notice
- 🔑 Admin default password: 123456 (can be modified in config file)

## Quick Deployment

### Requirements
- PHP >= 7.3
- GD image extension

### Usage
- /admin directory is the backend panel for various settings!
- pc.txt/pe.txt store image URLs, one per line (can also input other image APIs to create hybrid API mode)
- generate_images.php is a GD-based image processor, you can access it to generate other format files after entering password, please configure directory and password first!
- API supports both local and external images, configurable via backend or manual config file modification
- blacklist.txt and whitelist.txt are IP restriction config files, rate_limit.txt for logging
- Please organize mobile/PC images in categories under images folder
- Firewall and feature toggles can be configured in config file, use backend panel if unfamiliar with manual configuration