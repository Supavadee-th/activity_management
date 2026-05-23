<?php
session_start();
require_once '../config/db.php';
$id = $_GET['id']; // รับ registration_id

$sql = "SELECT s.first_name, s.last_name, a.activity_name, a.end_datetime, p.certificate_code 
        FROM registration r 
        JOIN student s ON r.student_id = s.student_id
        JOIN activity a ON r.activity_id = a.activity_id
        JOIN participation p ON r.registration_id = p.registration_id
        WHERE r.registration_id = ? AND p.is_passed = 1";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) die("ไม่พบข้อมูลใบเกียรติบัตร หรือยังไม่ผ่านการประเมิน");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Pinyon+Script&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; background: #555; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Sarabun', sans-serif; }
        .cert-container {
            width: 297mm; height: 190mm; /* A4 Landscape */
            background: #fff;
            position: relative;
            padding: 20px;
            box-sizing: border-box;
            border: 10px solid #006039; /* สีเขียว PBRU */
            text-align: center;
        }
        .inner-border {
            border: 2px solid #FDB913; /* สีทอง */
            height: 100%;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
        }
        h1 { font-family: 'Sarabun'; color: #006039; font-size: 36pt; margin: 0; }
        h2 { font-size: 18pt; font-weight: normal; margin: 20px 0; }
        .student-name { font-family: 'Pinyon Script', cursive; font-size: 48pt; color: #333; margin: 10px 0; }
        .activity-name { font-size: 24pt; font-weight: bold; color: #006039; margin: 10px 0; }
        .footer { position: absolute; bottom: 30px; width: 100%; font-size: 10pt; color: #777; }
        @media print { body { background: none; } .cert-container { margin: 0; border: 5px solid #006039; } }
    </style>
</head>
<body onload="window.print()">
    <div class="cert-container">
        <div class="inner-border">
            <img src="../assets/img/logo.png" width="100" style="margin-bottom: 20px;">
            <h1>มหาวิทยาลัยราชภัฏเพชรบุรี</h1>
            <h2>ขอมอบเกียรติบัตรฉบับนี้ให้ไว้เพื่อแสดงว่า</h2>
            
            <div class="student-name"><?php echo $data['first_name'] . " " . $data['last_name']; ?></div>
            
            <h2>ได้เข้าร่วมกิจกรรม</h2>
            <div class="activity-name">"<?php echo $data['activity_name']; ?>"</div>
            
            <p>เมื่อวันที่ <?php echo date('d/m/Y', strtotime($data['end_datetime'])); ?></p>
            
            <div style="margin-top: 50px;">
                <p>......................................................</p>
                <p>ผู้อำนวยการกองพัฒนานักศึกษา</p>
            </div>
            
            
        </div>
    </div>
</body>
</html>