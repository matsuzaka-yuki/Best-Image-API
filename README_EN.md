Modern Random Image API with Intelligent Format Negotiation and Security Protection

[中文](README.md) | [English](README_en.md) | [日本語](README_ja.md) | [繁體中文](README_zh-TW.md)

![logo_20250430_uugai.com_1746025757985.png](https://img.picui.cn/free/2025/04/30/68123d2f187e0.png)

## Features

- 🖼 Intelligent image format negotiation (WebP preferred)
- 🔒 IP blacklist/whitelist and auto-ban
- 🚦 Fine-grained rate limiting
- 🔗 Domain anti-leech protection
- ⚡ Redis acceleration support
- 😉Nginx cache support
- 📊 Access log recording
- 😊AVIF image support (in development)

## Security Note
- 🔑 Default admin password: 123456 (can be modified in configuration files)

## Quick Deployment

### Requirements
- PHP >= 7.3
- GD image extension

### Usage
- /admin directory is the backend for various settings
- pc.txt/pe.txt store external image links (one per line), can also mix with other image APIs
- generate_images.php is a GD-based image processor, requires password to generate other formats
- API supports both local and external images, configurable via backend or manually
- blacklist.txt and whitelist.txt for IP access control
- rate_limit.txt for logging
- Place categorized images in images folder (pc/pe)
- Configure firewall and features in config file or via backend