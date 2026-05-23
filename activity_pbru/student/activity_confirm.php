<?php
session_start();
require_once '../config/db.php';
if (!isset($_GET['id'])) header("Location: activity_list.php");

$stmt = $conn->prepare("SELECT * FROM activity WHERE activity_id = :id");
$stmt->execute([':id' => $_GET['id']]);
$act = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            
            <div class="card border-0 shadow-sm mx-auto mt-4" style="max-width: 700px;">
                <div class="card-header bg-white py-3 fw-bold text-theme">
                    <i class="bi bi-check-circle-fill me-2"></i> ตรวจสอบรายละเอียดก่อนยืนยัน
                </div>
                <div class="card-body p-5">
                    
                    <h3 class="fw-bold text-center mb-4 text-dark"><?php echo $act['activity_name']; ?></h3>
                    
                    <div class="alert alert-light border rounded-3 p-3 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">วันและเวลาจัดกิจกรรม</small>
                                <span class="fw-bold"><i class="bi bi-clock"></i> <?php echo date('d M Y, H:i', strtotime($act['start_datetime'])); ?> น.</span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">สถานที่</small>
                                <span class="fw-bold"><i class="bi bi-geo-alt"></i> <?php echo $act['location']; ?></span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">ประเภทกิจกรรม</small>
                                <span class="badge bg-secondary"><?php echo $act['category']; ?></span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">เครดิตที่จะได้รับ</small>
                                <span class="text-success fw-bold fs-5">+<?php echo $act['credit_hours']; ?> เครดิต</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <a href="register_process.php?id=<?php echo $act['activity_id']; ?>" class="btn btn-success fw-bold shadow-sm py-2">
                            <i class="bi bi-check-lg me-2"></i> ยืนยันการลงทะเบียน
                        </a>
                        
                        <a href="activity_list.php" class="btn btn-light text-muted py-2">
                            ยกเลิก / กลับไปหน้าเลือกกิจกรรม
                        </a>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>