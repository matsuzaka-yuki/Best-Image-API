<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Image API - 文档</title>
    <style>
        :root {
            --bg: #0a0a0a;
            --neon-blue: #0ff;
            --neon-purple: #9c2aff;
            --text: #fff;
            --card-bg: rgba(25, 25, 25, 0.9);
        }

        ▪ {

            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* 导航栏 */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        /* 粒子背景 */
        #particles {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* 卡片样式 */
        .card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            box-shadow: 0 0 20px rgba(156, 42, 255, 0.3);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* 代码高亮 */
        pre {
            background: #1e1e1e;
            padding: 1.5rem;
            border-radius: 8px;
            overflow-x: auto;
            margin: 1rem 0;
        }

        code {
            color: var(--neon-blue);
            font-family: 'Fira Code', monospace;
            font-size: 0.95rem;
        }

        /* 动态标题 */
        .title {
            font-size: 3rem;
            text-align: center;
            margin: 2rem 0;
            position: relative;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-purple));
            transform: translateX(-50%);
        }

        /* 参数表格 */
        .params-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
        }

        .params-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .params-table td:first-child {
            width: 30%;
            color: var(--neon-purple);
        }

        /* 可复制代码框样式 */
        .code-copy {
            position: relative;
            display: inline-block;
            margin: 1rem 0;
        }
        
        .code-copy pre {
            display: inline-block;
            padding-right: 60px; /* 为按钮留出空间 */
        }
        
        .copy-btn {
            position: absolute;
            right: 0;
            top: 0;
            background: var(--neon-purple);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .copy-btn:hover {
            background: #8a2be2;
        }
    </style>
</head>
<body>
    <!-- 粒子背景 -->
    <canvas id="particles"></canvas>

    <div class="container">
        <h1 class="title">🚀 Best Image API 文档</h1>
        
        <div class="card">
            <h2 id="basic">基本调用</h2>
            
            <div class="code-copy" id="api-url-container">
              <pre><code id="api-url">// 基本调用URL</code></pre>
                <button class="copy-btn" onclick="copyApiUrl()">复制</button>
            </div>
            
            <div class="code-copy" id="pc-url-container">
              <pre><code id="pc-url">// PC端调用URL</code></pre>
                <button class="copy-btn" onclick="copyPcUrl()">复制</button>
            </div>
            
            <div class="code-copy" id="pe-url-container">
              <pre><code id="pe-url">// PE端调用URL</code></pre>
                <button class="copy-btn" onclick="copyPeUrl()">复制</button>
            </div>
        </div>
  
        <div class="card">
            
    
            <h2>功能特性</h2>
            <ul>
                <li>🖼 智能图片格式协商（WebP优先）</li>
                <li>🔒 IP黑白名单与自动封禁</li>
                <li>🚦 精细化速率限制</li>
                <li>🔗 域名防盗链保护</li>
                <li>⚡ Redis加速支持</li>
                <li>📊 访问日志记录</li>
                <li>😉Nginx缓存支持</li>
                <li>😊 AVIF图片支持(开发中)</li>
            </ul>
            
            <h2>快速部署</h2>
            
            <h3>环境要求</h3>
            <ul>
                <li>PHP &gt;= 7.3</li>
                <li>GD图像扩展</li>
            </ul>
            
            <h3>使用说明</h3>
            <ul>
                <li><strong>/admin目录</strong>为程序后台，可以进行各种设定！</li>
                <li><strong>pc.txt/pe.txt</strong>分别存储图片外链，一行一条(也可以填写其他图片API做成混合接口模式)</li>
                <li><strong>generate_images.php</strong>是一个基于GD扩展的图片处理文件，你可以访问他，输入密码后可以生成其他格式的文件，处理前请先打开文件配置目录，也可以设定密码！</li>
                <li>API支持本地图片和外链图片功能，可以在后台设定或者手动修改配置文件</li>
                <li><strong>blacklist.txt</strong>和<strong>whitelist.txt</strong>分别是黑白名单配置文件，你可以用于限制ip访问，<strong>rate_limit.txt</strong>用于记录日志</li>
                <li>请在<strong>images</strong>文件夹按照分类放置手机电脑图片</li>
                <li>在配置文件可以设定防火墙和各种功能的开关，如果你不会配置可以使用<strong>admin.html</strong>来配置他</li>
            </ul>
            <div class="code-copy" id="api-url-container">
              
            </div>
        </div>

        <?php
// 获取当前URL的基本部分（不含查询字符串）
$currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
// 确保不以斜杠结尾
$currentUrl = rtrim($currentUrl, '/');
?>
<div class="card">
    <h2 id="basic">返回测试</h2>
    
    <div class="code-copy" id="api-url-container" style="max-width: 100%; overflow: hidden;">
        <img src="<?php echo $currentUrl . 'api.php'; ?>" style="max-width: 100%; height: auto; display: block;">
    </div>
</div>
         
<div class="card">
            <h2 id="basic">版本号：1.2</h2>
            
            <div class="code-copy" id="api-url-container">
             1.Nginx缓存支持
             2.redis支持
             3.PHP后台支持
             4.防盗链支持
             5.IP黑白名单支持
             6.访问频率限制
             7.访问日志记录
             8.图片格式协商
             9.图片缓存
             10.图片压缩
            </div>
        </div>
  
        <script>
            // 获取当前页面的 URL
            var currentUrl = window.location.href;
            
            // 确保 URL 以 / 结尾（如果还没有）
            if (!currentUrl.endsWith('/')) {
                currentUrl += '/';
            }
            
            // 设置 img 的 src 属性
            document.getElementById('api-image').src = currentUrl + 'api.php';
        </script>
            
        </div>
        <script>
            // 生成API URL
            function generateApiUrl(endpoint) {
                // 获取当前页面的origin和pathname
                const origin = window.location.origin;
                const pathname = window.location.pathname;
                
                // 移除可能存在的/index.html或其他文件名
                const basePath = pathname.replace(/\/[^/]+$/, '/');
                
                // 如果路径以/结尾，直接添加endpoint，否则先加/再加endpoint
                return basePath.endsWith('/') 
                    ? `${origin}${basePath}${endpoint}` 
                    : `${origin}${basePath}/${endpoint}`;
            }
            
            // 显示API URLs
            document.getElementById('api-url').textContent = generateApiUrl('api.php');
            document.getElementById('pc-url').textContent = generateApiUrl('pc.php');
            document.getElementById('pe-url').textContent = generateApiUrl('pe.php');
            
            // 复制功能
            function copyApiUrl() {
                const apiUrl = document.getElementById('api-url').textContent.replace('// ', '');
                navigator.clipboard.writeText(apiUrl)
                    .then(() => {
                        const copyBtn = document.querySelector('#api-url-container .copy-btn');
                        copyBtn.textContent = '已复制!';
                        setTimeout(() => {
                            copyBtn.textContent = '复制';
                        }, 2000);
                    })
                    .catch(err => {
                        console.error('复制失败:', err);
                        alert('复制失败，请手动复制');
                    });
            }
            
            function copyPcUrl() {
                const pcUrl = document.getElementById('pc-url').textContent.replace('// ', '');
                navigator.clipboard.writeText(pcUrl)
                    .then(() => {
                        const copyBtn = document.querySelector('#pc-url-container .copy-btn');
                        copyBtn.textContent = '已复制!';
                        setTimeout(() => {
                            copyBtn.textContent = '复制';
                        }, 2000);
                    })
                    .catch(err => {
                        console.error('复制失败:', err);
                        alert('复制失败，请手动复制');
                    });
            }
            
            function copyPeUrl() {
                const peUrl = document.getElementById('pe-url').textContent.replace('// ', '');
                navigator.clipboard.writeText(peUrl)
                    .then(() => {
                        const copyBtn = document.querySelector('#pe-url-container .copy-btn');
                        copyBtn.textContent = '已复制!';
                        setTimeout(() => {
                            copyBtn.textContent = '复制';
                        }, 2000);
                    })
                    .catch(err => {
                        console.error('复制失败:', err);
                        alert('复制失败，请手动复制');
                    });
            }
        </script>
    </div>

    <!-- 粒子动画脚本 -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        particlesJS('particles', {
            particles: {
                number: { value: 80 },
                color: { value: '#ffffff' },
                shape: { type: 'circle' },
                move: {
                    enable: true,
                    speed: 2,
                    direction: 'none'
                }
            },
            interactivity: {
                events: {
                    onhover: { enable: true, mode: 'repulse' }
                }
            }
        });
    </script>
</body>
</html>


<div class="card">
    <h2>Redis连接测试</h2>
    <button onclick="testRedisConnection()">测试Redis连接</button>
    <div id="redisResult" style="margin-top: 10px;"></div>
</div>

<script>
    function testRedisConnection() {
        fetch('test_redis.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('redisResult').innerText = data;
            })
            .catch(error => {
                document.getElementById('redisResult').innerText = '连接失败: ' + error;
            });
    }
</script>

