<?php
    require 'includes/config.php';
    require 'includes/auth.php';

    $current_user=getUser()?? null;
    

    if ($_SERVER['REQUEST_METHOD']==='POST') {
        
        $title = $_POST['title'] ?? null;
        $content= $_POST['content'] ?? null;
        $status=  $_POST['status'] ?? null;

        if ($title &&  $content && $current_user) {
            $stmt=$db->prepare('INSERT INTO posts (user_id, title, content, status) VALUES (?,?,?,?)');
            $stmt->execute([$current_user['id'],$title,$content,$status]);

            header('Location: index.php');
            exit;
        }else {
            $error_message = "ERROR: Missing parameters (title, content or auth).";
        }
        
    }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnweb :: New Entry</title>
    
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
        --input-bg: #0d1117;
    }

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


/*
52 6b 78 42 52 79 68 5a 4d 48 4a 31 62 56 39 54 59 54 46 79 62 47 46 79 61 56 38 77 62 6a 4e 74 62 44 45 70
*/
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
        color: var(--text-dim); text-decoration: none; font-size: 14px; margin-left: 25px; transition: 0.2s;
    }
    nav a:hover { color: var(--neon-blue); text-shadow: 0 0 8px rgba(85,200,255,0.4); }

    /* CONTAINER */
    .main-container { max-width: 800px; margin: 60px auto; padding: 0 25px; }

    /* POST CARD */
    .post-card {
        background-color: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 0 25px var(--card-glow), 0 15px 35px rgba(0,0,0,0.5);
        overflow: hidden;
    }

    /* WINDOW BAR */
    .card-header {
        background: #0a0e14; padding: 12px 18px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center; position: relative;
    }
    .window-controls { position: absolute; left: 15px; display: flex; gap: 8px; }
    .window-controls .dot { width: 11px; height: 11px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.1); }
    .close { background-color: #ff5f56; }
    .minimize { background-color: #ffbd2e; }
    .maximize { background-color: #27c93f; }
    .cmd-title { font-size: 13px; opacity: 0.75; }

    /* FORM ALANI */
    .card-body { padding: 40px; }

    h2 {
        margin: 0 0 30px 0; color: var(--neon-blue); font-size: 20px; text-align: center;
    }

    .form-group { margin-bottom: 25px; }

    label {
        display: block; margin-bottom: 8px; color: var(--neon-green); font-size: 13px; font-weight: bold;
    }

    /* INPUT STİLLERİ */
    input[type="text"], textarea {
        width: 100%;
        background-color: var(--input-bg);
        border: 1px solid var(--border);
        color: var(--text-main);
        padding: 12px;
        border-radius: 4px;
        font-family: 'Fira Code', monospace;
        font-size: 14px;
        box-sizing: border-box;
        transition: 0.2s;
    }

    input[type="text"]:focus, textarea:focus {
        outline: none;
        border-color: var(--neon-green);
        box-shadow: 0 0 10px rgba(71, 255, 156, 0.15);
    }

    textarea { resize: vertical; min-height: 150px; }


    .radio-group {
        display: flex; gap: 20px; padding: 10px 0;
    }
    .radio-option {
        display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--text-dim);
    }
    .radio-option:hover { color: var(--text-main); }
    
    input[type="radio"] {
        accent-color: var(--neon-green);
        cursor: pointer;
        width: 16px; height: 16px;
    }

    /* BUTTON */
    button[type="submit"] {
        width: 100%;
        padding: 14px;
        margin-top: 20px;
        background-color: transparent;
        border: 1px solid var(--neon-blue);
        color: var(--neon-blue);
        font-family: 'Fira Code', monospace;
        font-weight: bold;
        font-size: 15px;
        cursor: pointer;
        border-radius: 6px;
        transition: 0.25s;
        text-transform: uppercase;
    }

    button[type="submit"]:hover {
        background-color: var(--neon-blue);
        color: #0b0f14;
        box-shadow: 0 0 20px rgba(85,200,255,0.4);
        transform: translateY(-2px);
    }

    .error-msg {
        color: var(--neon-red); text-align: center; margin-bottom: 20px; border: 1px dashed var(--neon-red); padding: 10px;
    }
    </style>
</head>
<body>

<header>
    <h1><a href="index.php">Vulnweb<span style="opacity:0.5;">_Console</span></a></h1>
    <nav>
        <a href="index.php">./dashboard</a>
        <a href="user/profile.php">./profile</a>
        <a href="logout.php" style="color: var(--neon-red);">./logout</a>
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
            <span class="cmd-title">root@vulnweb:~/scripts/new_entry.sh</span>
        </div>

        <div class="card-body">
            <h2>> INITIALIZE_NEW_LOG</h2>

            <?php if(isset($error_message)): ?>
                <div class="error-msg">
                    [SYSTEM_ERROR]: <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="Title">TARGET_TITLE:</label>
                    <input type="text" name="title" id="Title" placeholder="Enter log title..." required>
                </div>

                <div class="form-group">
                    <label for="Content">PAYLOAD_CONTENT:</label>
                    <textarea name="content" id="Content" placeholder="Enter system log data..." required></textarea>
                </div>

                <div class="form-group">
                    <label>VISIBILITY_LEVEL:</label>
                    <div class="radio-group">
                        <label class="radio-option" for="status1">
                            <input type="radio" name="status" id="status1" value="public" required checked>
                            <span>[PUBLIC]</span>
                        </label>
                        <label class="radio-option" for="status2">
                            <input type="radio" name="status" id="status2" value="private" required>
                            <span>[PRIVATE/ENCRYPTED]</span>
                        </label>
                    </div>
                </div>

                <button type="submit">EXECUTE_UPLOAD</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>