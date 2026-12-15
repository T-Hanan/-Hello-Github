
<?php
// ประกาศตัวแปรข้อมูลสินค้า
$shop = "James Shop";
$product = "หูฟังไร้สาย Bluetooth";
$price = 590;
$quantity = 25;
$type = "อุปกรณ์อิเล็กทรอนิกส์";
$detail = "หูฟังไร้สายคุณภาพดี เสียงคมชัด ใช้งานสะดวก";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เว็บไซต์แนะนำสินค้า</title>

    <style>
        body {
            font-family: Tahoma, sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 40px;
        }

        .container {
            background-color: white;
            width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px #ccc;
        }

        h1 {
            text-align: center;
            color: #2874a6;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        p {
            font-size: 17px;
            color: #444;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .price {
            color: #e67e22;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: gray;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>เว็บไซต์แนะนำสินค้า</h1>

    <h2><?php echo $shop; ?></h2>

    <?php
    echo "<p><b>ชื่อสินค้า:</b> $product</p>";
    echo "<p><b>ราคาสินค้า:</b> <span class='price'>$price บาท</span></p>";
    echo "<p><b>จำนวนสินค้า:</b> $quantity ชิ้น</p>";
    echo "<p><b>ประเภทสินค้า:</b> $type</p>";
    echo "<p><b>รายละเอียดสินค้า:</b> $detail</p>";
    ?>

    <div class="footer">
        ยินดีต้อนรับสู่ <?php echo $shop; ?>
    </div>

</div>

</body>
</html>
