# Random Image API Service

Modern random image API with smart format negotiation and security protection


![logo_20250430_uugai.com_1746025757985.png](https://img.picui.cn/free/2025/04/30/68123d2f187e0.png)


## Features

- 🖼 Smart image format negotiation (WebP first)
- 🔒 IP blacklist/whitelist with auto-ban
- 🚦 Fine-grained rate limiting
- 🔗 Hotlink protection
- ⚡ Redis acceleration (in development)
- 📊 Access logging
- 😊 AVIF image support (in development)

## Quick Deployment

### Requirements
- PHP >= 7.3
- GD image extension

### Usage
- admin.html is the admin panel for quick configuration editing (no password protection, you can delete it or set up whitelist access rules)
- pc.txt/pe.txt store image URLs, one per line (can also mix with other image APIs)
- generate_images.php is a GD-based image processor (configure directory and password before use)
- Supports both local and external images (configurable in admin panel or config file)
- blacklist.txt and whitelist.txt for IP restrictions, rate_limit.txt for logging
- Place categorized images in images folder
- Configure firewall and features in config file (or use admin.html)