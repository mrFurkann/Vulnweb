<?php 
require 'includes/config.php'; 
require 'includes/auth.php'; 

$currentUser = getUser(); 
$is_logged_in = (bool)$currentUser; 

$post_stmt = $db->prepare('SELECT posts.*, users.fullname FROM posts INNER JOIN users ON posts.user_id = users.id'); 
$post_stmt->execute(); 
$all_posts = $post_stmt->fetchAll(PDO::FETCH_ASSOC); 



$visible_posts = []; 
foreach ($all_posts as $post) { 
    $is_public = ($post['status'] == 'public'); 
    $is_private_and_owner = ($post['status'] == 'private' && $currentUser && $post['user_id'] == $currentUser['id']); 
    if ($is_public || $is_private_and_owner) 
        $visible_posts[] = $post; 
} 
?> 

<!DOCTYPE html> 
<html lang="tr"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>Vulnweb</title> 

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
    /* Izgara deseni */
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
    position: sticky;
    top: 0;
    z-index: 100;
}




header h1 {
    font-size: 22px;
    margin: 0;
    font-weight: 700;
    
}


header h1 a {
    text-decoration: none;     
    color: var(--text-main);    
    transition: all 0.3s ease;  
    display: flex;             
    align-items: center;
}


header h1 a:hover {
    color: var(--neon-green);   
    text-shadow: 0 0 15px rgba(71, 255, 156, 0.6);
    transform: scale(1.02);     
}


header h1 a span {
    color: var(--neon-green);   
    opacity: 0.5;               
    transition: all 0.3s ease;
}


header h1 a:hover span {
    opacity: 1;                 
    text-shadow: 0 0 20px var(--neon-green); 
}
nav a {
    color: var(--text-dim);
    text-decoration: none;
    font-size: 14px;
    margin-left: 25px;
    transition: 0.2s;
}
nav a:hover {
    color: var(--neon-blue);
    text-shadow: 0 0 8px rgba(85,200,255,0.4);
}

/* MAIN CONTAINER */
.main-container {
    max-width: 880px;
    margin: 60px auto;
    padding: 0 25px;
}

/* POST CARD*/
.post-card {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    
    margin-bottom: 60px; 

    box-shadow:
        0 0 25px var(--card-glow),
        0 15px 35px rgba(0,0,0,0.5);
    overflow: hidden;
    transition: 0.25s ease;
}

/* Hover Efekti */
.post-card:hover {
    transform: translateY(-4px) scale(1.008);
    border-color: var(--neon-green);
    box-shadow:
        0 0 35px rgba(71,255,156,0.15),
        0 18px 45px rgba(0,0,0,0.55);
}

/* PENCERE BAŞLIĞI*/
.card-header {
    background: #0a0e14;
    padding: 12px 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.window-controls {
    position: absolute;
    left: 15px;
    display: flex;
    gap: 8px;
}

.window-controls .dot {
    width: 11px; height: 11px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.1);
    transition: 0.25s;
}
.window-controls .dot:hover { transform: scale(1.25); }
.close { background-color: #ff5f56; }
.minimize { background-color: #ffbd2e; }
.maximize { background-color: #27c93f; }

.cmd-title { font-size: 13px; opacity: 0.75; }

/* KART İÇERİĞİ */
.card-body { padding: 30px; }

.terminal-prompt {
    color: var(--neon-blue);
    font-size: 19px;
    margin: 0 0 20px 0;
    font-weight: 600;
    text-shadow: 0 0 10px rgba(85,200,255,0.4);
}
.prompt-sign { color: var(--neon-green); font-weight: 700; }

/* META BİLGİLERİ */
.meta {
    display: flex;
    gap: 20px;
    color: var(--text-dim);
    font-size: 13px;
    border-bottom: 1px dashed var(--border);
    padding-bottom: 15px;
    margin-bottom: 22px;
}

.badge {
    padding: 2px 8px;
    border-radius: 5px;
    font-weight: 500;
}
.public { color: var(--neon-green); border: 1px solid var(--neon-green); }
.private { color: var(--neon-red); border: 1px solid var(--neon-red); }

/* METİN */
.output-text {
    font-size: 15px;
    line-height: 1.65;
    color: var(--text-main);
    opacity: 0.95;
}

.read-more {
    font-size: 12px; font-weight: bold; text-decoration: none;
    color: var(--neon-green); transition: 0.25s;
}
.read-more:hover {
    background: var(--neon-green); color: #000; padding: 3px 8px; border-radius: 4px;
}

/* BUTON */
.add-post-btn {
    display: block; width: fit-content; margin: 50px auto; padding: 14px 32px;
    border: 1px solid var(--neon-blue); color: var(--neon-blue);
    font-size: 14px; font-weight: bold; text-decoration: none;
    border-radius: 6px; transition: 0.25s;
}
.add-post-btn:hover {
    background: var(--neon-blue); color: #0b0f14;
    box-shadow: 0 0 20px rgba(85,200,255,0.5); transform: translateY(-2px);
}

/* BOŞ DURUM */
.empty-state {
    text-align: center; padding: 55px;
    border: 1px dashed var(--border);
    color: var(--text-dim);
    border-radius: 8px;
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
    
    <?php if (empty($all_posts)): ?> 
        <div class="empty-state"> 
            <p>System check complete. No logs found.</p> 
        </div> 
    <?php elseif (empty($visible_posts)): ?> 
        <div class="empty-state"> 
            <p style="color: var(--neon-red);">ACCESS DENIED: Insufficient privileges.</p> 
        </div> 
    <?php else: ?> 
        <?php foreach($visible_posts as $post): ?> 
            <?= showPost($post) ?> 
        <?php endforeach; ?> 
    <?php endif; ?> 

    <?php if($is_logged_in): ?> 
        <a class="add-post-btn" href="new_post.php">INITIALIZE_NEW_ENTRY</a> 
    <?php else: ?> 
        <a class="add-post-btn" href="login.php">AUTHENTICATE_SYSTEM</a> 
    <?php endif; ?> 
</div> 

</body> 
</html>