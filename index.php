<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --kfc-red: #e4002b;
            --kfc-red-dark: #b3001f;
            --kfc-white: #ffffff;
            --kfc-cream: #fff8f0;
            --kfc-text: #2b2b2b;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(180deg, var(--kfc-cream) 0%, #ffffff 30%);
            color: var(--kfc-text);
            padding-bottom: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ----- ตัวห่อเนื้อหาหลัก เพื่อดัน footer ไว้ล่างสุดจอ (เพิ่มใหม่) ----- */
        .kfc-main {
            flex: 1 0 auto;
        }

        /* ----- Navbar (เพิ่มใหม่) ----- */
        .kfc-navbar {
            flex-shrink: 0;
            background: var(--kfc-red-dark);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .kfc-navbar a {
            color: var(--kfc-white);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 999px;
            transition: background 0.2s ease;
        }

        .kfc-navbar a:hover {
            background: rgba(255,255,255,0.15);
        }

        .kfc-navbar a.active {
            background: var(--kfc-white);
            color: var(--kfc-red-dark);
        }

    
        .kfc-header {
            background: var(--kfc-red);
            padding: 28px 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: relative;
        }

        .kfc-header::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 10px;
            background: repeating-linear-gradient(
                45deg,
                var(--kfc-red-dark),
                var(--kfc-red-dark) 10px,
                var(--kfc-red) 10px,
                var(--kfc-red) 20px
            );
        }

        .kfc-logo-circle {
            width: 90px;
            height: 90px;
            background: var(--kfc-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            border: 4px solid var(--kfc-white);
            box-shadow: 0 2px 8px rgba(0,0,0,0.25);
        }

        .kfc-logo-circle span {
            font-weight: 700;
            font-size: 28px;
            color: var(--kfc-red);
            letter-spacing: 1px;
        }

        .kfc-title {
            color: var(--kfc-white);
            font-size: 30px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .kfc-subtitle {
            color: var(--kfc-white);
            font-size: 15px;
            font-weight: 400;
            opacity: 0.9;
            margin-top: 6px;
        }

        /* ----- Container ----- */
        .kfc-container {
            max-width: 1200px;
            margin: 40px auto 0;
            padding: 0 20px;
        }

        /* ----- ตารางเมนู: แปลงเป็นการ์ดสินค้าสไตล์เว็บช้อปปิ้ง (แก้เฉพาะ CSS) ----- */
        table {
            width: 100%;
            border-collapse: collapse;
            background: transparent;
            border-radius: 0;
            overflow: visible;
            box-shadow: none;
            border: none !important;
        }

        /* ซ่อนหัวตารางเดิม เพราะการ์ดสินค้าไม่จำเป็นต้องมีหัวคอลัมน์ */
        thead {
            display: none;
        }

        /* ทำให้แถวข้อมูล (tbody ที่เบราว์เซอร์แทรกให้อัตโนมัติ) เป็นกริดการ์ดสินค้า */
        tbody {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 28px;
        }

        tbody tr {
            display: flex;
            flex-direction: column;
            position: relative;
            background: var(--kfc-white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            border-bottom: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background: var(--kfc-white);
        }

        tbody tr:hover {
            background: var(--kfc-white);
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(228,0,43,0.2);
        }

        td {
            padding: 0;
            text-align: left;
            font-size: 14px;
            border: none !important;
            vertical-align: middle;
        }

        /* คอลัมน์ที่ 4 = ภาพ -> ให้ขึ้นก่อนเป็นอันดับแรกของการ์ด */
        td:nth-child(4) {
            order: 1;
            position: relative;
            background: #f3e9e9;
        }

        td img {
            display: block;
            width: 100% !important;
            height: 200px !important;
            object-fit: cover;
            border-radius: 0;
            border: none;
            box-shadow: none;
            transition: transform 0.35s ease;
        }

        tbody tr:hover td:nth-child(4) img {
            transform: scale(1.06);
        }

        /* คอลัมน์ที่ 1 = รหัสเมนู -> ป้ายเล็ก ๆ มุมภาพ */
        td:nth-child(1) {
            order: 1;
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: var(--kfc-red);
            color: var(--kfc-white);
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        }

        td:nth-child(1)::before {
            content: "รหัส ";
        }

        /* คอลัมน์ที่ 2 = ชื่อเมนู -> ชื่อสินค้า */
        td:nth-child(2) {
            order: 2;
            font-size: 16px;
            font-weight: 600;
            color: var(--kfc-text);
            padding: 14px 16px 2px;
        }

        /* คอลัมน์ที่ 5 = ประเภท -> ป้ายหมวดหมู่สินค้า */
        td:nth-child(5) {
            order: 3;
            display: inline-block;
            width: fit-content;
            font-size: 12px;
            font-weight: 600;
            color: var(--kfc-red);
            background: #fff1f1;
            padding: 4px 10px;
            border-radius: 999px;
            margin: 6px 16px 0;
        }

        td:nth-child(5)::before {
            content: "หมวดหมู่ #";
        }

        /* คอลัมน์ที่ 3 = ราคา -> ราคาสินค้า + ปุ่มหยิบใส่ตะกร้า (ตกแต่งด้วย CSS) */
        td:nth-child(3) {
            order: 4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 20px;
            font-weight: 700;
            color: var(--kfc-red);
            padding: 14px 16px 18px;
        }

        td:nth-child(3)::before {
            content: "฿";
            margin-right: 2px;
        }

        td:nth-child(3)::after {
            content: "🛒";
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--kfc-red);
            color: var(--kfc-white);
            font-size: 15px;
            box-shadow: 0 3px 8px rgba(228,0,43,0.35);
        }

       
        .kfc-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 13px;
            color: #999;
        }

        /* ----- Footer ทั้งหมด (เพิ่มใหม่) ----- */
        .kfc-global-footer {
            flex-shrink: 0;
            background: var(--kfc-red-dark);
            color: var(--kfc-white);
            text-align: center;
            padding: 22px 20px;
            font-size: 13px;
            letter-spacing: 0.3px;
            margin-top: 60px;
        }

        .kfc-global-footer span {
            opacity: 0.85;
        }
    </style>
    <!-- ================== จบส่วนตกแต่ง (END DESIGN) ================== -->
</head>
<body>

    <!-- ============================================================ -->
    <!-- ================ ส่วนตกแต่ง: Navbar (HTML) ================ -->
    <nav class="kfc-navbar">
        <a href="index.php" class="active">หน้าแรก</a>
        <a href="manage_menu.php">จัดการเมนู</a>
        <a href="menu_type.php">ประเภทเมนู</a>
        <a href="add_menu.php">เพิ่มเมนู</a>
    </nav>
    <!-- ================== จบส่วนตกแต่ง Navbar ================== -->

    <main class="kfc-main">
    
    <div class="kfc-header">
        <div class="kfc-logo-circle"><span>AFE</span></div>
        <h1 class="kfc-title">เมนูสุดฟิน</h1>
        <p class="kfc-subtitle">เลือกเมนูโปรด แล้วหยิบใส่ตะกร้าได้เลย</p>
    </div>
    <div class="kfc-container">
   

    <?php
        

error_reporting(E_ALL);

        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include "action/connect.php";

        $sql = "SELECT * FROM menus";
        $result = mysqli_query($con, $sql);
        
    ?>

    <table border>
        <thead>
            <th>รหัสเมนู</th>
            <th>ชื่อเมนู</th>
            <th>ราคา</th>
            <th>ภาพ</th>
            <th>ประเภท</th>
        </thead>

        <?php
            
                foreach($result as $menu) {
                    ?>
                    <tr>
                        <td><?= $menu["menu_id"] ?></td>
                        <td><?= $menu["menu_name"] ?></td>
                        <td><?= $menu["menu_price"] ?></td>
                        <td>
                            <img
                            src="<?= $menu["menu_image"]?>"
                            alt=""
                            style="width:200px"
                            >
                        <td><?= $menu["type_id"] ?></td>
                    </tr>
                    <?php
                }
        ?>
    </table>



    
    <div class="kfc-footer">© AFE Menu System</div>
    </div>

    </main>

    <!-- ============================================================ -->
    <!-- ================ ส่วนตกแต่ง: Footer รวม (HTML) ================ -->
    <footer class="kfc-global-footer">
        <span>© 2026 AFE Menu Management System — All rights fuck</span>
    </footer>
    <!-- ================== จบส่วนตกแต่ง Footer รวม ================== -->

</body>
</html>