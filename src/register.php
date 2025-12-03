<?php
require 'includes/config.php';

session_start();



$role = isset($_POST['role']) ? $_POST['role'] : '';
$message ='';
$message_type='';
if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    $fullname = $_POST['fullname'];
    $email= $_POST['email'];
    $password = $_POST['password'];
    
    $check_stmt =  $db->prepare("SELECT * FROM users WHERE email = ?");
    $check_stmt->execute([$email]);

    if ($check_stmt->fetch()) {
        $message='Bu e-posta adresi zaten kullanılıyor';
        $message_type = 'danger';
    }
    else {
        $stmt=$db->prepare("INSERT INTO users (fullname, email, password,role) VALUES (?,?,?,?)");
        $stmt->execute([$fullname,$email,$password,$role]);

        $_SESSION['flash_message']=[
            'type' => 'success',
            'text' => 'Kayıt Başarılı Giriş Yapabilirsiniz.'
        ];
        header("Location: login.php");
        exit;
        
    }

    
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol</title>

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
            #0077ff, /* Parlak mavi */
            #3399ff, /* Orta mavi */
            #0077ff, 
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
        color: #3399ff; /* MAVİ */
        margin-bottom: 25px;
    }

    /* Etiket stili */
    label {
        display: block;
        margin-top: 15px;
        color: #99ccff; /* açık mavi */
        font-size: 14px;
    }

    /* Input stili */
    input[type="text"],input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin-top: 5px;
        border: none;
        border-radius: 10px;
        background-color: #252547; /* koyu mavi */
        color: #66b3ff; /* yazı mavisi */
        font-size: 15px;
        box-sizing: border-box;
        transition: 0.2s;
    }

    /* Input focus stili */
    input:focus {
        outline: 2px solid #3399ff; /* mavi focus */
        background-color: #1f1f40;
    }

    /* Buton stili */
    button {
        width: 100%;
        padding: 14px;
        margin-top: 20px;
        border: none;
        border-radius: 12px;
        background-color: #3399ff;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(51, 153, 255, 0.4);
    }

    /* Buton hover stili */
    button:hover {
        background-color: #0077ff;
        box-shadow: 0 6px 15px rgba(0, 119, 255, 0.6);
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
    .danger {
        background: #191938ff;
        box-shadow: 0 6px 15px rgba(0, 120, 255, 0.1);
        color: #fff;
    }

    /* Başarı (Success) mesajı stili */
    .alert-success {
        background: #33ccff;
        color: #0d0d25;
    }
    
</style>
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>

    <?php if(!empty($message)): ?>
        <div class="alert <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="fullName">Full Name:</label>
        <input type="text" name="fullname" id="fullName" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <input type="hidden" name="role" value="user">

        <button type="submit">Sign Up</button>
    </form>


</div>


</body>
</html>