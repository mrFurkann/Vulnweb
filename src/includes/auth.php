<?php
session_start();
define('BASE_URL', '/');

function getUser(){
    global $db;

    if(!isset($_COOKIE['user_id'])){
        return null;
    }

    $user_id = $_COOKIE['user_id'];

    $vulnquery=$db->query("SELECT * FROM users WHERE id = $user_id");
    $user= $vulnquery->fetch(PDO::FETCH_ASSOC);
    return $user ?: null;
}

function isAdmin(){
    $user=getUser();
    return $user && strtolower($user['role'])==='admin';
}

function showPost($post) { 
    // Avatar baş harfi
    $fullname = $post['fullname'] ?? '';
    $avatarInitial = !empty($fullname) ? strtoupper(mb_substr($fullname, 0, 1, "UTF-8")) : '?';

    ob_start(); ?> 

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
            <h2 class="terminal-prompt">
                <span class="prompt-sign">$</span> <?= htmlspecialchars($post['title']) ?>
            </h2> 
            
            <div class="meta"> 
                <span class="user-tag">
                    [Author: <?= htmlspecialchars($fullname) ?>]
                </span> 
                <?php if($post['status'] == 'public'): ?>
                    <span class="badge public">STATUS: PUBLIC</span>
                <?php else: ?>
                    <span class="badge private">STATUS: ENCRYPTED</span>
                <?php endif; ?>
            </div> 
            
            <div class="content"> 
                <?php if(strlen($post['content']) > 200): ?> 
                    <span class="output-text"><?= htmlspecialchars(substr($post['content'], 0, 200)) ?>...</span>
                    <br><br>
                    <a class="read-more" href="<?= BASE_URL ?>view_post.php?id=<?= $post['id']?>">[ EXECUTE_FULL_READ ]</a> 
                <?php else: ?> 
                    <span class="output-text"><?= htmlspecialchars($post['content']) ?></span>
                <?php endif; ?> 
            </div> 
        </div>
    </div> 

<?php 
return ob_get_clean(); 
} 




?>