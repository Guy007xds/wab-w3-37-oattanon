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
            max-width: 1000px;
            margin: 40px auto 0;
            padding: 0 20px;
        }

        /* ----- ตารางเมนู ----- */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--kfc-white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            border: none !important;
        }

        thead th {
            background: var(--kfc-red);
            color: var(--kfc-white);
            padding: 16px 12px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            border: none !important;
        }

        tbody tr {
            border-bottom: 1px solid #f0e4e4;
            transition: background 0.2s ease;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background: #fff8f8;
        }

        tbody tr:hover {
            background: #ffecec;
        }

        td {
            padding: 14px 12px;
            text-align: center;
            font-size: 14px;
            border: none !important;
            vertical-align: middle;
        }

        td img {
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            border: 3px solid var(--kfc-red);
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
        <a href="index.php">หน้าแรก</a>
        <a href="manage_menu.php">จัดการเมนู</a>
        <a href="menu_type.php" class="active">ประเภทเมนู</a>
        <a href="add_menu.php">เพิ่มเมนู</a>
    </nav>
    <!-- ================== จบส่วนตกแต่ง Navbar ================== -->

    <main class="kfc-main">
    
    <div class="kfc-header">
        <div class="kfc-logo-circle"><span>AFE</span></div>
        <h1 class="kfc-title">เมนูสุดฟิน</h1>
        <p class="kfc-subtitle">Finger Lickin' Good</p>
    </div>
    <div class="kfc-container">
   

    <?php
        

error_reporting(E_ALL);

        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include "action/connect.php";

        $sql = "SELECT * FROM menu_types";
        $result = mysqli_query($con, $sql);
        
    ?>

    <table border=1>
        <thead>
            <th>รหัสเมนู</th>
            <th>ชื่อเมนู</th>
        
        </thead>

        <?php
            
                foreach($result as $menu) {
                    ?>
                    <tr>
                        <td><?= $menu["type_id"] ?></td>
                        <td><?= $menu["type_name"] ?></td>
                
            
                    </tr>
                    <?php
                }
        ?>
    </table>

    
    <div class="kfc-footer">© KFC Menu System</div>
    </div>

    </main>

    <!-- ============================================================ -->
    <!-- ================ ส่วนตกแต่ง: Footer รวม (HTML) ================ -->
    <footer class="kfc-global-footer">
        <span>© 2026 KFC Menu Management System — All rights reserved</span>
    </footer>
    <!-- ================== จบส่วนตกแต่ง Footer รวม ================== -->

</body>
</html>