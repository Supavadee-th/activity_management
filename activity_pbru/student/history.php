<?php
session_start();
require_once '../config/db.php';
$uid = $_SESSION['user_id'];

$sql = "(SELECT a.activity_name, a.start_datetime, a.credit_hours, p.is_passed, p.certificate_code, 'Internal' as src, p.registration_id as ref_id
         FROM registration r JOIN activity a ON r.activity_id=a.activity_id 
         LEFT JOIN participation p ON r.registration_id=p.registration_id 
         WHERE r.student_id=?)
        UNION
        (SELECT activity_name, activity_date, 0, IF(status='Approved',1,0), '-', 'External', request_id
         FROM external_request WHERE student_id=?)
        ORDER BY start_datetime DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$uid, $uid]);
$hist = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container px-4 py-4">
            <div class="d-flex justify-content-between mb-3">
                <h4 class="fw-bold">ประวัติกิจกรรม</h4>
                <a href="transcript.php" target="_blank" class="btn btn-secondary"><i class="bi bi-printer"></i> พิมพ์ Transcript</a>
            </div>
            <table class="table table-hover bg-white shadow-sm">
                <thead class="table-light"><tr><th>วันที่</th><th>กิจกรรม</th><th>ประเภท</th><th>เครดิต</th><th>สถานะ</th><th>เอกสาร</th></tr></thead>
                <tbody>
                <?php foreach($hist as $r): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($r['start_datetime'])); ?></td>
                    <td><?php echo $r['activity_name']; ?></td>
                    <td><?php echo $r['src']=='Internal'?'<span class="badge bg-success">ภายใน</span>':'<span class="badge bg-info">ภายนอก</span>'; ?></td>
                    <td><?php echo $r['credit_hours']; ?></td>
                    <td><?php echo $r['is_passed']?'<span class="text-success fw-bold">ผ่าน</span>':'รอ'; ?></td>
                    <td>
                        <?php if($r['is_passed'] && $r['src']=='Internal'): ?>
                            <a href="certificate.php?id=<?php echo $r['ref_id']; ?>" target="_blank" class="btn btn-sm btn-outline-warning"><i class="bi bi-award"></i> Cert</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>