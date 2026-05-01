<?php
require 'includes/config.php';
session_start();

$flash_output='';
$err_message='';

if (isset($_SESSION['flash_message'])) {
    $msg=$_SESSION['flash_message'];
    $flash_output = '<div class="alert alert-' . $msg['type'] . '" role="alert">' . $msg['text'] . '</div>';
    unset($_SESSION['flash_message']);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sqlinj=$db->query("SELECT * FROM users WHERE email = '$email' AND password = '$password'");
    $user=$sqlinj->fetch();

    if ($user) {
        unset($user['password']);
        $_SESSION['user']=$user;
        // VULNERABLE: user_id cookie olarak yazılıyor
        setcookie("user_id", $user['id'], time() + 3600, "/");

        $role = strtolower($user['role']);

        $redirect_url='index.php';
        switch ($role) {
            case 'admin':
                $redirect_url='admin-dashboard/index.php';
                break;
            default:
                $redirect_url='index.php';
                break;
        }


        header('Location: '.$redirect_url,true,303);
        exit;
    }else {
        $err_message="Girdiğiniz e-posta veya şifre yanlış. Lütfen tekrar deneyin.";
    }
}




?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol</title>
    <script src="vulnWeb.js"></script>
    <style>
    /* Genel sayfa stili */
    body {
        font-family: 'Courier New', monospace;
        background-color: #0d0d25; /* daha koyu mavi-siyah */
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        /* Animasyon için 3D dönüşü mümkün kılmak için perspective eklendi */
        perspective: 1000px; 
        overflow: hidden;
    }

    /* Form kapsayıcı stili */
    .container {
        width: 360px;
        background-color: #1a1a3a; /* mavi tonlu siyah */
        padding: 30px;
        border-radius: 15px;
        position: relative; /* Sahte öğeyi konumlandırmak için */
        z-index: 1; /* İçeriği üste çıkarmak için */
        /* Animasyonlu kenarlık için hafif bir dış gölge bırakıldı */
        box-shadow: 0 0 15px rgba(0, 120, 255, 0.1); 
        overflow: hidden; /* Kenarlık dışarı taşmasın */
        transition: transform 0.3s ease;
    }

    /* Konteyner hover olduğunda hafifçe yukarı kalksın */
    .container:hover {
        transform: translateY(-5px);
    }
    
    /* Dönen animasyonlu kenarlık efekti için ::before sözde elementi */
    .container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%; /* Konteyneri tamamen kaplayacak kadar büyük */
        height: 200%;
        /* Koni gradyanı ile dönen çizgi efekti oluşturuldu */
        background: conic-gradient(
            transparent, 
            transparent 50%, 
            #4CAF50, /* Parlak mavi */
            #81C784, /* Orta mavi */
            #4CAF50, 
            transparent 75%
        ); 
        z-index: -1; /* Konteynerin arkasında kalması için */
        border-radius: 15px; /* Konteyner ile aynı yuvarlaklık */
        animation: rotate 5s linear infinite; /* 5 saniyede bir tam dönüş */
        transform-origin: 50% 50%; /* Merkezden dönsün */
    }

    /* İçerik için bir kesme maskesi görevi gören ::after sözde elementi */
    .container::after {
        content: '';
        position: absolute;
        top: 3px; /* Kenarlık kalınlığı */
        left: 3px;
        right: 3px;
        bottom: 3px;
        background-color: #1a1a3a; /* Konteynerin arka plan rengi */
        border-radius: 12px;
        z-index: 0; /* İçerikle animasyonlu katman arasında */
    }
    
    /* İçeriklerin üstte kalmasını sağlamak için tüm iç elementlere z-index ekleyelim */
    .container h2, 
    .container form, 
    .container .alert {
        position: relative;
        z-index: 10;
    }
    
    /* Dönme anahtar çerçeveleri */
    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
    
    /* Başlık stili */
    h2 {
        text-align: center;
        color: #02c302ff; /* MAVİ */
        margin-bottom: 25px;
    }

    /* Etiket stili */
    label {
        display: block;
        margin-top: 15px;
        color: #A5D6A7; /* açık mavi */
        font-size: 14px;
    }



    /* Input stili */
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin-top: 5px;
        border: none;
        border-radius: 10px;
        background-color: #242d24ff; /* koyu mavi */
        color: #A5D6A7; /* yazı mavisi */
        font-size: 15px;
        box-sizing: border-box;
        transition: 0.2s;
    }

    /* Input focus stili */
    input:focus {
        outline: 2px solid #4CAF50; /* mavi focus */
        background-color: #252C25;
    }

    /* Buton stili */
    button {
        width: 100%;
        padding: 14px;
        margin-top: 20px;
        border: none;
        border-radius: 12px;
        background-color: #02c302ff;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(76, 175, 80, 0.4);
    }

    /* Buton hover stili */
    button:hover {
        background-color: #43A047;
        box-shadow: 0 6px 15px rgba(67, 160, 71, 0.6);
    }

    /* Uyarı kutusu stili */
    .alert {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
        font-weight: bold;
    }

    /* Tehlike (Danger) mesajı stili */
    .alert-danger {
        background: #191938ff;
        box-shadow: 0 6px 15px rgba(0, 120, 255, 0.1);
        color: #fff;
    }

    /* Başarı (Success) mesajı stili */
    .alert-success {
        background: #02c302ff;
        box-shadow: 0px 6px 15px rgba(67, 160, 71, 0.6);
        color: #0d0d25;
    }
    .link{
        text-decoration: none;
        color: #02c302ff;
        display: flex;
        text-align: center;
        justify-content: center;
        gap:  15px;
    }


    
</style>
</head>
<body>

<div class="container">
    <h2>Sign In</h2>

    <?php
        echo $flash_output;
        if ($err_message) {
            echo '<div class="alert alert-danger" role="alert">'.$err_message.'</div>';
        }
     ?>

    <form method="post">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <input type="hidden" name="role" value="user">

        <button type="submit">Sign In</button>
         <p class="link">
            Hesabınız yok mu? <a href="register.php" class="link">Şimdi Kaydolun</a>
        </p>
    </form>


</div>


</body>
</html>