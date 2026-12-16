
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #2563a6;
        }

        h2 {
            color: #2563a6;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1>GIỚI THIỆU BẢN THÂN</h1>

        <?php
            $hoTen = "Nguyễn Đăng Lâm";
            $lop = "CNTT2025A";
            $nganh = "Công nghệ thông tin";
        ?>

        <h2>Thông tin cá nhân</h2>

        <p><b>Họ và tên:</b> <?php echo $hoTen; ?></p>
        <p><b>Lớp:</b> <?php echo $lop; ?></p>
        <p><b>Ngành học:</b> <?php echo $nganh; ?></p>

        <h2>Giới thiệu</h2>

        <p>
            Tôi là sinh viên ngành Công nghệ thông tin.
            Hiện tại tôi đang học lập trình web và tìm hiểu
            về HTML, CSS, PHP và MySQL.
        </p>

        <h2>Các dự án đã thực hiện</h2>

        <ul>
            <li>Phần mềm quản lý thuê xe bằng Java Swing.</li>
            <li>Các bài tập lập trình C/C++.</li>
            <li>Các bài thực hành cơ sở dữ liệu SQL Server.</li>
        </ul>

    </div>

</body>
</html>
