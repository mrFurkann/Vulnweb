<?php
require 'includes/config.php';
require 'includes/auth.php';

$currentUser = getUser(); 
$is_logged_in = (bool)$currentUser;

$post_id=$_GET['id'];
$stmt= $db->prepare('SELECT posts.*, users.fullname FROM posts INNER JOIN users ON posts.user_id = users.id WHERE posts.id = ? ');  // BURADA BİLEREK ZAFİYET BIRAKILMIŞTIR BU KISIMDA KULLANICI PRİVATE OLAN VE SAHİBİ KENDİ OLMADIĞI POSTA ERİŞEBİLMEKTEDİR bu sorunu isterseniz sql sorugsunda veya daha sonra kendi kontrolleriniz ile çözebilrisiniz sql sorgusunun sonuna AND users.id = ? ve execute([$current_user['id']]) Yazabilirsiniz.
$stmt->execute([$post_id]);
$post=$stmt->fetch();


if (!$post) {
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Vulnweb :: ERROR_LOG</title>

        <style>
            body {
                margin: 0;
                background-color: #0b0f14;
                font-family: 'Fira Code', monospace;
                color: #e6eaef;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }

            .error-box {
                background-color: #11161f;
                border: 1px solid #ff4d5c;
                box-shadow: 0 0 25px rgba(255, 77, 92, 0.25);
                padding: 40px;
                border-radius: 10px;
                max-width: 600px;
                text-align: center;
            }

            .error-title {
                font-size: 22px;
                font-weight: bold;
                color: #ff4d5c;
                margin-bottom: 25px;
                text-shadow: 0 0 15px rgba(255, 77, 92, 0.5);
            }

            .error-details {
                color: #8c97a4;
                margin-bottom: 30px;
                font-size: 14px;
            }

            .back-btn {
                display: inline-block;
                padding: 12px 28px;
                color: #ff4d5c;
                border: 1px solid #ff4d5c;
                border-radius: 6px;
                text-decoration: none;
                transition: 0.25s;
                font-size: 14px;
                font-weight: bold;
            }

            .back-btn:hover {
                background: #ff4d5c;
                color: #0b0f14;
                box-shadow: 0 0 20px rgba(255, 77, 92, 0.55);
                transform: translateY(-2px);
            }
        </style>
    </head>

    <body>
        <div class="error-box">
            <div class="error-title">[SYSTEM_ERROR]: LOG_FILE_NOT_FOUND</div>

            <div class="error-details">
                The requested log file does not exist or cannot be accessed.<br>
                <br>
                <strong>Log ID:</strong> <?= htmlspecialchars($post_id) ?>
            </div>

            <a href="index.php" class="back-btn"><< RETURN_TO_ROOT</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnweb || View Log</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>


    :root {
        --bg-dark: #0b0f14;
        --bg-grid: rgba(255,255,255,0.03);

        --card-bg: #11161f;
        --card-glow: rgba(80, 240, 190, 0.12);

        --header-bg: rgba(14, 18, 26, 0.85);

        --neon-green: #47ff9c;
        --neon-blue: #55c8ff;
        --neon-red: #ff4d5c;
        
        --text-main: #e6eaef;
        --text-dim: #8c97a4;

        --border: #2e3641;
    }

    /* GLOBAL BACKGROUND */
    body {
        margin: 0;
        background-color: var(--bg-dark);
        background-image:
            linear-gradient(var(--bg-grid) 1px, transparent 1px),
            linear-gradient(90deg, var(--bg-grid) 1px, transparent 1px);
        background-size: 42px 42px;
        font-family: 'Fira Code', monospace;
        color: var(--text-main);
    }

    /* HEADER */
    header {
        background: var(--header-bg);
        backdrop-filter: blur(12px) saturate(1.6);
        border-bottom: 1px solid rgba(255,255,255,0.05);
        box-shadow: 0 4px 25px rgba(0,0,0,0.6);
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 68px;
        padding: 0 40px;
        position: sticky; top: 0; z-index: 100;
    }

    /* HEADER LOGO LINK AYARLARI (GÜNCELLENMİŞ HALİ) */
    header h1 { font-size: 22px; margin: 0; font-weight: 700; }
    
    header h1 a {
        text-decoration: none; color: var(--text-main);
        transition: all 0.3s ease; display: flex; align-items: center;
    }
    header h1 a:hover {
        color: var(--neon-green);
        text-shadow: 0 0 15px rgba(71, 255, 156, 0.6);
        transform: scale(1.02);
    }
    header h1 a span {
        color: var(--neon-green); opacity: 0.5; transition: all 0.3s ease;
    }
    header h1 a:hover span {
        opacity: 1; text-shadow: 0 0 20px var(--neon-green);
    }

    nav a {
        color: var(--text-dim); text-decoration: none; font-size: 14px; margin-left: 25px; transition: 0.2s;
    }
    nav a:hover { color: var(--neon-blue); text-shadow: 0 0 8px rgba(85,200,255,0.4); }

    /* MAIN CONTAINER */
    .main-container { max-width: 880px; margin: 60px auto; padding: 0 25px; }

    /* POST CARD (TERMINAL PENCERESİ) */
    .post-card {
        background-color: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 40px;
        box-shadow: 0 0 25px var(--card-glow), 0 15px 35px rgba(0,0,0,0.5);
        overflow: hidden;
    }

    /* PENCERE BAŞLIĞI */
    .card-header {
        background: #0a0e14; padding: 12px 18px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center; position: relative;
    }
    .window-controls { position: absolute; left: 15px; display: flex; gap: 8px; }
    .window-controls .dot {
        width: 11px; height: 11px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.1);
    }
    .close { background-color: #ff5f56; }
    .minimize { background-color: #ffbd2e; }
    .maximize { background-color: #27c93f; }
    .cmd-title { font-size: 13px; opacity: 0.75; }

    /* KART İÇERİĞİ */
    .card-body { padding: 40px; }

    .terminal-prompt {
        color: var(--neon-blue); font-size: 22px; margin: 0 0 20px 0; font-weight: 600;
        text-shadow: 0 0 10px rgba(85,200,255,0.4); border-bottom: 1px solid var(--border); padding-bottom: 15px;
    }
    .prompt-sign { color: var(--neon-green); font-weight: 700; margin-right: 10px; }

    /* META BİLGİLERİ */
    .meta {
        display: flex; gap: 20px; color: var(--text-dim); font-size: 13px; margin-bottom: 30px;
    }
    .badge { padding: 2px 8px; border-radius: 5px; font-weight: 500; }
    .public { color: var(--neon-green); border: 1px solid var(--neon-green); }
    .private { color: var(--neon-red); border: 1px solid var(--neon-red); }

    /* İÇERİK (FULL VIEW) */
    .content {
        font-size: 15px; line-height: 1.8; color: var(--text-main); opacity: 0.95;
        white-space: normal; /* Satır başlarını korur */
    }

    /* GERİ DÖN BUTONU */
    .back-btn {
        display: block; width: fit-content; margin: 0 auto 60px auto; padding: 14px 32px;
        border: 1px solid var(--neon-red); color: var(--neon-red);
        font-size: 14px; font-weight: bold; text-decoration: none; border-radius: 6px; transition: 0.25s;
    }
    .back-btn:hover {
        background: var(--neon-red); color: #0b0f14;
        box-shadow: 0 0 20px rgba(255, 77, 92, 0.5); transform: translateY(-2px);
    }
    </style>
</head>

<body>

<header>
    <h1><a href="index.php">Vulnweb<span style="opacity:0.5;">_Console</span></a></h1>
    <nav>
        <?php if($is_logged_in): ?>
            <a href="user/profile.php">./profile</a>
            <a href="new_post.php">./write_log</a>
            <a href="logout.php" style="color: var(--neon-red);">./logout</a>
        <?php else: ?>
            <a href="login.php">./login</a>
            <a href="register.php">./init_user</a>
        <?php endif; ?>
    </nav>
</header>

<div class="main-container">
    <div class="post-card">
        <div class="card-header">
            <div class="window-controls">
                <span class="dot close"></span>
                <span class="dot minimize"></span>
                <span class="dot maximize"></span>
            </div>
            <span class="cmd-title">root@vulnweb:~/logs/view_log_id_<?= $post['id'] ?></span>
        </div>

        <div class="card-body">
            <h2 class="terminal-prompt">
                <span class="prompt-sign">#</span> <?= htmlspecialchars($post['title']) ?>
            </h2>
            
            <div class="meta">
                <span class="user-tag">
                    [Author: <?= htmlspecialchars($post['fullname']) ?>]
                </span>
                <?php if($post['status'] == 'public'): ?>
                    <span class="badge public">STATUS: PUBLIC</span>
                <?php else: ?>
                    <span class="badge private">STATUS: ENCRYPTED</span>
                <?php endif; ?>
            </div>

            <div class="content">
                <?= htmlspecialchars($post['content']) ?>
            </div>
        </div>
    </div>

    <a href="index.php" class="back-btn"><< RETURN_TO_ROOT</a>
</div>

</body>
</html>