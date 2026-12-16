
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Website học tập cá nhân</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5fa;
            color: #263445;
        }

        header {
            background: #163b67;
            color: white;
            text-align: center;
            padding: 35px 15px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }

        .sessions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .sessions a {
            display: block;
            background: white;
            padding: 22px;
            text-align: center;
            text-decoration: none;
            color: #163b67;
            font-weight: bold;
            border-radius: 10px;
            border: 1px solid #dce3ed;
        }

        .sessions a:hover {
            background: #dceafa;
        }

        .intro {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            color: #68778a;
            padding: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>LẬP TRÌNH WEB</h1>
    <p>TRANG HỌC TẬP CÁ NHÂN</p>
</header>

<div class="container">
    <div class="intro">
        <h2>Xin chào!</h2>
        <p>Chào mừng đến với website học tập môn Lập trình Web của tôi.</p>
        <p>Website lưu trữ các bài thực hành từ buổi 1 đến buổi 9.</p>
        <a href="about.php">Giới thiệu bản thân</a>
    </div>

    <h2>Danh sách bài thực hành</h2>

    <div class="sessions">
        <?php for ($i = 1; $i <= 9; $i++) { ?>
            <a href="Buoi_<?php echo $i; ?>/">
                Buổi <?php echo $i; ?>
            </a>
        <?php } ?>
    </div>
</div>

<footer>
    Website học tập cá nhân - Lập trình Web
</footer>

</body>
</html>
