<?php
require '../includes/config.php';
require '../includes/auth.php';

$currentUser = getUser();

if (!$currentUser) {
    header('Location: ../login.php');
    exit;
}

$fullname= $currentUser['fullname'];
$email= $currentUser['email'];
$role= $currentUser['role'];


switch ($role) {
    case 'user':
        $role = "User";
        break;
    case 'author':
        $role = "Author";
        break;
    case 'admin';
        $role = 'Admin';
        break;
    default:
        $role = "Undefined Role ";
        break;
}

$stmt=$db->prepare('SELECT * from posts WHERE user_id = ?');
$stmt->execute([$currentUser['id']]);
$user_post = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($user_post) {
    $count=0;   // kısa hali olarak count fonksiyonu kulalanrak foreach e gerek kalmadan halledebilriiz ama böyle tercih ettim açık olsun diye count($user_post); diyerek sayıya ulaşabiliriz.
    foreach ($user_post as $p) {
        $count++;
    }
}
?>

<!DOCTYPE html> 
<html lang="tr"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>Vulnweb_Identity</title> 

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
    --neon-purple: #bd93f9; /* Profil için ekstra renk */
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
    position: sticky;
    top: 0;
    z-index: 100;
}

header h1 { font-size: 22px; margin: 0; font-weight: 700; }
header h1 a {
    text-decoration: none; color: var(--text-main); transition: all 0.3s ease; display: flex; align-items: center;
}
header h1 a:hover {
    color: var(--neon-green); text-shadow: 0 0 15px rgba(71, 255, 156, 0.6); transform: scale(1.02);
}
header h1 a span { color: var(--neon-green); opacity: 0.5; transition: all 0.3s ease; }
header h1 a:hover span { opacity: 1; text-shadow: 0 0 20px var(--neon-green); }

nav a {
    color: var(--text-dim); text-decoration: none; font-size: 14px; margin-left: 25px; transition: 0.2s;
}
nav a:hover { color: var(--neon-blue); text-shadow: 0 0 8px rgba(85,200,255,0.4); }

/* MAIN CONTAINER */
.main-container { max-width: 880px; margin: 60px auto; padding: 0 25px; }

/* CARD STYLE */
.post-card {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    margin-bottom: 60px;
    box-shadow: 0 0 25px var(--card-glow), 0 15px 35px rgba(0,0,0,0.5);
    overflow: hidden;
    transition: 0.25s ease;
}
.post-card:hover {
    border-color: var(--neon-green);
    box-shadow: 0 0 35px rgba(71,255,156,0.15), 0 18px 45px rgba(0,0,0,0.55);
}

.card-header {
    background: #0a0e14; padding: 12px 18px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center; position: relative;
}

.window-controls { position: absolute; left: 15px; display: flex; gap: 8px; }
.window-controls .dot {
    width: 11px; height: 11px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.1); transition: 0.25s;
}
.close { background-color: #ff5f56; }
.minimize { background-color: #ffbd2e; }
.maximize { background-color: #27c93f; }
.cmd-title { font-size: 13px; opacity: 0.75; }

/* PROFILE SPECIFIC STYLES */
.card-body { padding: 40px; }

.terminal-prompt {
    color: var(--neon-purple); /* Profil başlığı mor olsun */
    font-size: 19px; margin: 0 0 30px 0; font-weight: 600;
    text-shadow: 0 0 10px rgba(189, 147, 249, 0.4);
    border-bottom: 1px dashed var(--border);
    padding-bottom: 15px;
}
.prompt-sign { color: var(--neon-green); font-weight: 700; margin-right: 10px; }

.info-row {
    margin-bottom: 18px;
    font-size: 15px;
    display: flex;
    align-items: center;
}

.label {
    color: var(--neon-blue);
    width: 140px;
    display: inline-block;
    font-weight: bold;
    opacity: 0.9;
}

.value {
    color: var(--text-main);
    font-family: 'Fira Code', monospace;
}

.value.highlight {
    color: var(--neon-green);
    background: rgba(71, 255, 156, 0.05);
    padding: 2px 6px;
    border-radius: 4px;
}

.action-area {
    margin-top: 40px;
    border-top: 1px solid var(--border);
    padding-top: 25px;
    text-align: right;
}

/* BUTONLAR */
.manage-btn {
    display: inline-block; padding: 12px 24px;
    border: 1px solid var(--neon-blue); color: var(--neon-blue);
    font-size: 13px; font-weight: bold; text-decoration: none;
    border-radius: 4px; transition: 0.25s;
    background: transparent;
    cursor: pointer;
}
.manage-btn:hover {
    background: var(--neon-blue); color: #0b0f14;
    box-shadow: 0 0 15px rgba(85,200,255,0.4);
}

.status-indicator {
    display: inline-block; width: 8px; height: 8px; background: var(--neon-green);
    border-radius: 50%; margin-right: 8px; box-shadow: 0 0 8px var(--neon-green);
}

</style>
</head> 

<body> 

<header> 
    <h1><a href="../index.php">Vulnweb<span style="opacity:0.5;">_Console</span></a></h1> 
    <nav> 
        <a href="profile.php" style="color: var(--neon-green);">./.profile</a> 
        <a href="../new_post.php">./write_log</a> 
        <a href="../logout.php" style="color: var(--neon-red);">./logout</a> 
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
            <span class="cmd-title">root@vulnweb:~/users/<?= htmlspecialchars($currentUser['fullname'] ?? 'admin') ?></span>
        </div>

        <div class="card-body">
            <h2 class="terminal-prompt">
                <span class="prompt-sign">#</span> SYSTEM_IDENTITY_CARD
            </h2> 

            <div class="info-row">
                <span class="label">> FULLNAME:</span>
                <span class="value"><?= htmlspecialchars($fullname) ?></span>
            </div>

            <div class="info-row">
                <span class="label">> EMAIL_ADDR:</span>
                <span class="value"><?= htmlspecialchars($email) ?></span>
            </div>

            <div class="info-row">
                <span class="label">> PRIVILEGE:</span>
                <span class="value highlight"><?= htmlspecialchars($role) ?></span>
            </div>

            <div class="info-row">
                <span class="label">> LOG_COUNT:</span>
                <span class="value"><?= isset($count) ? $count : 0 ?> entries found</span>
            </div>
            
            <div class="info-row">
                <span class="label">> STATUS:</span>
                <span class="value"><span class="status-indicator"></span>ONLINE (ACTIVE_SESSION)</span>
            </div>

            <div class="action-area">
                <a href="posts.php" class="manage-btn">[ EXECUTE_MANAGE_POSTS ]</a>
            </div>
        </div>
    </div> 

</div> 

</body> 
</html>