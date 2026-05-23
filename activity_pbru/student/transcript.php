<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) header("Location: ../login.php");
$uid = $_SESSION['user_id'];

// ดึงข้อมูลกิจกรรมทั้งหมด
$sql = "(SELECT a.activity_name, a.start_datetime, a.credit_hours, p.is_passed, 'Internal' as src, at.activity_type_name
         FROM registration r 
         JOIN activity a ON r.activity_id=a.activity_id 
         JOIN activity_type at ON a.activity_type_id = at.activity_type_id
         LEFT JOIN participation p ON r.registration_id=p.registration_id 
         WHERE r.student_id=:uid AND p.is_passed = 1)
        UNION
        (SELECT activity_name, activity_date, 0 as credit_hours, IF(status='Approved',1,0), 'External', 'กิจกรรมภายนอก'
         FROM external_request WHERE student_id=:uid AND status='Approved')
        ORDER BY start_datetime DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([':uid' => $uid]);
$history = $stmt->fetchAll();

// คำนวณเครดิตรวม
$total_credit = 0;
foreach($history as $h) { $total_credit += $h['credit_hours']; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Activity Transcript</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background: #fff; }
        .header-print { display: none; }
        @media print {
            .no-print { display: none !important; }
            .header-print { display: block; text-align: center; margin-bottom: 20px; }
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between mb-4 no-print">
            <a href="history.php" class="btn btn-secondary">← กลับ</a>
            <button onclick="window.print()" class="btn btn-success">🖨️ พิมพ์</button>
        </div>

        <div class="header-print">
            <img src="../assets/img/logo.png" width="80" style="filter: grayscale(100%);">
            <h3 class="fw-bold mt-2">มหาวิทยาลัยราชภัฏเพชรบุรี</h3>
            <h5>ใบรายงานผลการเข้าร่วมกิจกรรม (Activity Transcript)</h5>
        </div>

        <div class="card mb-4 border-0">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-6">
                        <strong>รหัส:</strong> <?php echo $_SESSION['user_id']; ?><br>
                        <strong>ชื่อ-สกุล:</strong> <?php echo $_SESSION['fullname']; ?>
                    </div>
                    <div class="col-6 text-end">
                        <strong>วันที่ออก:</strong> <?php echo date('d/m/Y'); ?><br>
                        <strong>เครดิตรวม:</strong> <?php echo $total_credit; ?> เครดิต
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-bordered border-dark">
            <thead class="table-light text-center">
                <tr>
                    <th width="15%">วันที่</th>
                    <th>ชื่อกิจกรรม</th>
                    <th width="20%">ประเภท</th>
                    <th width="10%">เครดิต</th>
                    <th width="15%">สถานะ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($history as $row): ?>
                <tr>
                    <td class="text-center"><?php echo date('d/m/Y', strtotime($row['start_datetime'])); ?></td>
                    <td><?php echo $row['activity_name']; ?></td>
                    <td class="text-center"><?php echo $row['activity_type_name']; ?></td>
                    <td class="text-center"><?php echo ($row['credit_hours'] > 0) ? $row['credit_hours'] : '-'; ?></td>
                    <td class="text-center small"><?php echo ($row['src']=='External') ? 'เทียบโอน' : 'ปกติ'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold table-light">
                    <td colspan="3" class="text-end">รวมเครดิตสะสม</td>
                    <td class="text-center"><?php echo $total_credit; ?></td>
                    <td>เครดิต</td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>