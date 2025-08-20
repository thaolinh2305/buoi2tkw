<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form thông tin sách</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe4ec; /* nền hồng pastel */
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #d63384; /* hồng đậm */
            margin-bottom: 30px;
        }
        .form-wrapper {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .form-container {
            flex: 1;
            max-width: 400px;
            background: #fff0f6; /* hồng nhạt */
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(214, 51, 132, 0.2);
            border: 2px solid #f8a1c4; /* viền hồng pastel */
        }
        .form-container h3 {
            margin-bottom: 15px;
            color: #c2185b; /* hồng đậm */
            text-align: center;
        }
        label {
            display: block;
            margin: 8px 0 4px;
            font-weight: bold;
            color: #ad1457;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #f48fb1;
            border-radius: 8px;
            margin-bottom: 10px;
            background: #fff;
        }
        input[type="submit"] {
            background: #d63384; /* hồng đậm */
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #ad1457; /* hồng đậm hơn khi hover */
        }
    </style>
</head>
<body>
    <h2>Nhập thông tin sách</h2>
    <div class="form-wrapper">
        <!-- Form GET -->
        <div class="form-container">
            <form method="get" action="">
                <h3>Dùng phương thức GET</h3>
                <label>Tên sách:</label>
                <input type="text" name="ten">
                
                <label>Tác giả:</label>
                <input type="text" name="tacgia">
                
                <label>Nhà xuất bản:</label>
                <input type="text" name="nxb">
                
                <label>Năm xuất bản:</label>
                <input type="number" name="nam">
                
                <input type="submit" value="Gửi bằng GET">
            </form>
        </div>

        <!-- Form POST -->
        <div class="form-container">
            <form method="post" action="">
                <h3>Dùng phương thức POST</h3>
                <label>Tên sách:</label>
                <input type="text" name="ten">
                
                <label>Tác giả:</label>
                <input type="text" name="tacgia">
                
                <label>Nhà xuất bản:</label>
                <input type="text" name="nxb">
                
                <label>Năm xuất bản:</label>
                <input type="number" name="nam">
                
                <input type="submit" value="Gửi bằng POST">
            </form>
        </div>
    </div>

    <hr style="margin:30px 0; border:1px dashed #f48fb1;">

    <div class="form-container" style="margin: 0 auto; text-align:center;">
        <h3>Kết quả gửi dữ liệu</h3>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["ten"])) {
            echo "<p><b>GET - Tên sách:</b> " . htmlspecialchars($_GET["ten"]) . "</p>";
            echo "<p><b>Tác giả:</b> " . htmlspecialchars($_GET["tacgia"]) . "</p>";
            echo "<p><b>Nhà xuất bản:</b> " . htmlspecialchars($_GET["nxb"]) . "</p>";
            echo "<p><b>Năm xuất bản:</b> " . htmlspecialchars($_GET["nam"]) . "</p>";
        }
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ten"])) {
            echo "<p><b>POST - Tên sách:</b> " . htmlspecialchars($_POST["ten"]) . "</p>";
            echo "<p><b>Tác giả:</b> " . htmlspecialchars($_POST["tacgia"]) . "</p>";
            echo "<p><b>Nhà xuất bản:</b> " . htmlspecialchars($_POST["nxb"]) . "</p>";
            echo "<p><b>Năm xuất bản:</b> " . htmlspecialchars($_POST["nam"]) . "</p>";
        }
        ?>
    </div>
</body>
</html>
