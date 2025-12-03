<?php
require '../includes/config.php';
require '../includes/auth.php';

$current_user= getUser();
$is_logged_in= (bool)$current_user;
//Posts List
$post_stmt = $db->prepare('SELECT posts.*, users.fullname FROM posts INNER JOIN users ON posts.user_id = users.id WHERE user_id=?'); 
$post_stmt->execute([$current_user['id']]); 
$all_posts = $post_stmt->fetchAll(PDO::FETCH_ASSOC); 

//DELETE 
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'] ?? null;
    $db->prepare('DELETE FROM posts WHERE id=?')->execute([$delete_id]);
    header('Location: posts.php');
    exit;
}





?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Logs | Vulnweb Console</title>

<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg-dark: #0b0f14;
    --bg-grid: rgba(255,255,255,0.03);
    --card-bg: #11161f;
    --card-glow: rgba(80, 240, 190, 0.12);
    --neon-green: #47ff9c;
    --neon-blue: #55c8ff;
    --neon-red: #ff4d5c;
    --text-main: #e6eaef;
    --text-dim: #8c97a4;
    --border: #2e3641;
}

/* Global BG */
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

/* Header */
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


/* Layout */
.main-container {
    max-width: 880px;
    margin: 50px auto;
    padding: 0 25px;
}

/* Post Card */
.post-card {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    margin-bottom: 40px;
    box-shadow:
        0 0 25px var(--card-glow),
        0 12px 30px rgba(0,0,0,0.5);
    overflow: hidden;
    transition: 0.25s;
}
.post-card:hover {
    border-color: var(--neon-green);
    transform: translateY(-4px);
}

/* Header */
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
    position: absolute; left: 15px; display: flex; gap: 8px;
}
.dot {
    width: 11px; height: 11px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.1);
}
.close { background: #ff5f56; }
.minimize { background: #ffbd2e; }
.maximize { background: #27c93f; }

/* Body */
.card-body { padding: 30px; }

.title {
    font-size: 19px;
    color: var(--neon-blue);
    margin-bottom: 15px;
}

.meta {
    font-size: 13px;
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    color: var(--text-dim);
}

.badge {
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid;
}
.public { color: var(--neon-green); border-color: var(--neon-green); }
.private { color: var(--neon-red); border-color: var(--neon-red); }

/* Content */
.preview {
    color: var(--text-main);
    opacity: 0.85;
    line-height: 1.5;
}

/* Action Buttons */
.actions {
    margin-top: 25px;
    border-top: 1px solid var(--border);
    padding-top: 18px;
    display: flex;
    gap: 15px;
}

.btn {
    padding: 8px 16px;
    font-size: 13px;
    text-decoration: none;
    border-radius: 4px;
    border: 1px solid;
    transition: 0.25s;
}
.btn:hover { transform: translateY(-2px); }

.edit-btn {
    color: var(--neon-blue);
    border-color: var(--neon-blue);
}
.edit-btn:hover {
    background: var(--neon-blue); color: #000;
}

.delete-btn {
    color: var(--neon-red);
    border-color: var(--neon-red);
}
.delete-btn:hover {
    background: var(--neon-red); color: #000;
}

.view-btn {
    color: var(--neon-green);
    border-color: var(--neon-green);
}
.view-btn:hover {
    background: var(--neon-green); color: #000;
}

/* Empty State */
.empty {
    text-align: center;
    margin-top: 80px;
    padding: 40px;
    border: 1px dashed var(--border);
    border-radius: 10px;
    color: var(--text-dim);
    font-size: 15px;
}
</style>
</head>

<body>

<header>
    <h1><a href="../index.php">Vulnweb<span style="opacity:0.5;">_Console</span></a></h1>

    <nav>
        <a href="profile.php">./profile</a>
        <a href="../new_post.php">./write_log</a>
        <a href="../logout.php" style="color: var(--neon-red);">./logout</a>
    </nav>
</header>

<div class="main-container">

<?php if (empty($all_posts)): ?>
    <div class="empty">NO USER LOGS FOUND.</div>

<?php else: ?>
    <?php foreach ($all_posts as $post): ?>
        
        <div class="post-card">
            <div class="card-header">
                <div class="window-controls">
                    <span class="dot close"></span>
                    <span class="dot minimize"></span>
                    <span class="dot maximize"></span>
                </div>
                <span class="cmd-title">root@vulnweb:~/logs/id_<?= $post['id'] ?></span>
            </div>

            <div class="card-body">

                <div class="title">$ <?= htmlspecialchars($post['title']) ?></div>

                <div class="meta">
                    <span>[ <?= htmlspecialchars($post['created_at']) ?> ]</span>

                    <?php if ($post['status'] == "public"): ?>
                        <span class="badge public">PUBLIC</span>
                    <?php else: ?>
                        <span class="badge private">PRIVATE</span>
                    <?php endif; ?>
                </div>

                <div class="preview">
                    <?php if(strlen($post['content']) > 200): ?> 
                    <?= htmlspecialchars(substr($post['content'], 0, 180)) ?>...
                    <?php else:?>
                        <?= htmlspecialchars(substr($post['content'], 0, 180)) ?>
                    <?php endif;?>

                </div>

                <div class="actions">
                    <a class="btn edit-btn" href="edit_post.php?edit=<?= $post['id'] ?>">[ EDIT_LOG ]</a>
                    <a class="btn delete-btn" href="posts.php?delete=<?= $post['id'] ?>">[ DELETE_LOG ]</a>
                    <a class="btn view-btn" href="../view_post.php?id=<?= $post['id'] ?>">[ VIEW_FULL ]</a>
                </div>

            </div>
        </div>

    <?php endforeach; ?>
<?php endif; ?>

</div>

</body>
</html>

