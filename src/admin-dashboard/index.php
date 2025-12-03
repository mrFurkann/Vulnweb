<?php
ob_start();
require '../includes/auth.php';
require '../includes/config.php';

if (!isAdmin()) {
    header('HTTP/1.1 403 Forbidden');
    echo '<!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>403 : ACCESS DENIED</title>
        <style>
            :root {
                --bg-dark: #0b0f14;
                --grid: rgba(255,255,255,0.03);
                --neon-green: #47ff9c;
                --neon-blue: #55c8ff;
                --neon-red: #ff4d5c;
                --text-main: #e6eaef;
                --text-dim: #8c97a4;
                --border: #2e3641;
            }

            body {
                margin: 0;
                background-color: var(--bg-dark);
                background-image:
                    linear-gradient(var(--grid) 1px, transparent 1px),
                    linear-gradient(90deg, var(--grid) 1px, transparent 1px),
                    url("https://grainy-gradients.vercel.app/noise.svg");
                background-size: 45px 45px, 45px 45px, auto;
                background-blend-mode: soft-light;
                font-family: "Fira Code", monospace;
                color: var(--text-main);
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
            }

            .error-box {
                background: #11161f;
                border: 1px solid var(--border);
                border-radius: 10px;
                width: 600px;
                padding: 45px;
                text-align: center;
                box-shadow: 0 0 35px rgba(255,0,0,0.15);
                animation: fadeIn .35s ease-out;
            }

            @keyframes fadeIn {
                from { opacity:0; transform:scale(.95); }
                to   { opacity:1; transform:scale(1); }
            }

            .error-code { font-size:90px; color:var(--neon-red); }
            .error-title { font-size:26px; color:var(--neon-blue); }
            .return-btn {
                padding:12px 30px;
                border:1px solid var(--neon-green);
                border-radius:6px;
                text-decoration:none;
                color:var(--neon-green);
                display:inline-block;
                transition:.25s;
            }
            .return-btn:hover {
                background:var(--neon-green);
                color:#0b0f14;
                box-shadow:0 0 14px rgba(71,255,156,.5);
            }
        </style>
    </head>
    <body>
        <div class="error-box">
            <div class="error-code">403</div>
            <div class="error-title">ACCESS DENIED</div>
            <p class="text-dim">Bu modüle erişim iznin bulunmuyor.</p>
            <a href="../index.php" class="return-btn">$ return_to_home</a>
        </div>
    </body>
    </html>';
    exit;
}

$tab = $_GET['tab'] ?? 'blogs';

function setActive($current, $name) {
    return $current === $name ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>VulnWeb || Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0b0f14;
            --grid: rgba(255,255,255,0.03);
            --text-main: #e6eaef;
            --text-dim: #9aa2ac;
            --border: #232931;
            --neon-blue: #5cd4ff;
            --neon-green: #47ffae;
        }

        body {
            margin: 0;
            height: 100vh;
            background-color: var(--bg-dark);
            background-image:
                linear-gradient(var(--grid) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid) 1px, transparent 1px),
                url("https://grainy-gradients.vercel.app/noise.svg");
            background-size: 40px 40px, 40px 40px, auto;
            background-blend-mode: soft-light;
            font-family: "Fira Code", monospace;
            color: var(--text-main);
        }

        .sidebar {
            width: 250px;
            background: #0f141b;
            border-right: 1px solid var(--border);
            min-height: 100vh;
            box-shadow: 4px 0 25px rgba(0,0,0,.3);
        }

        .nav-link {
            color: var(--text-dim);
            margin: 4px 0;
            border-radius: 6px;
            padding: 10px 12px;
            transition: .25s;
        }

        .nav-link:hover {
            background: rgba(80,255,200,0.12);
            color: var(--neon-green);
        }

        .nav-link.active {
            background: rgba(80,255,200,0.18);
            color: var(--neon-green);
            border-left: 3px solid var(--neon-green);
        }

        .page-header h1 {
            text-shadow: 0 0 12px rgba(85, 200, 255, .35);
            color: var(--neon-blue);
        }

        .card {
            background: #11161f;
            border: 1px solid var(--border);
            color: var(--text-main);
            box-shadow: 0 0 25px rgba(0,0,0,.35);
        }

        footer {
            color: var(--text-dim);
        }
    </style>
</head>

<body>
<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <h4 class="text-center mb-4 text-info">Admin Panel</h4>
        <hr class="border-secondary">

        <nav class="nav flex-column">
            <a class="nav-link <?= setActive($tab, 'blogs') ?>" href="?tab=blogs">
                <i class="bi bi-journals"></i> Blogs
            </a>

            <a class="nav-link <?= setActive($tab, 'users') ?>" href="?tab=users">
                <i class="bi bi-people"></i> Users
            </a>
        </nav>

        <div class="mt-auto pt-5">
            <hr class="border-secondary">
            <a href="../logout.php" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right"></i> Log out
            </a>
        </div>
    </div>

    <!-- MAIN AREA -->
    <div class="flex-grow-1 p-4">

        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3"><i class="bi bi-speedometer2"></i> Admin Panel</h1>
            <span class="text-dim small">Welcome, Admin!</span>
        </div>

        <div class="card p-4">

            <?php
            switch($tab) {
                case 'blogs':
                    echo '<h4 class="mb-4 text-info"><i class="bi bi-journals"></i> Blog Management</h4>';
                    include 'partials/blogs.php';
                    break;

                case 'users':
                    echo '<h4 class="mb-4 text-warning"><i class="bi bi-people"></i> User Management</h4>';
                    include 'partials/users.php';
                    break;

                default:
                    echo "<div class='alert alert-danger'>Geçersiz sekme!</div>";
            }
            ?>

        </div>

        <footer class="mt-4 text-center small border-top pt-3">
            © <?= date("Y") ?> Vulnweb Admin Panel
        </footer>

    </div>

</div>

</body>
</html>
