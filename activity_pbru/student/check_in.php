<?php
session_start();
require_once '../config/db.php';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aid = $_POST['activity_id'];
    $uid = $_SESSION['user_id'];
    
    // ตรวจสอบว่าลงทะเบียนไว้หรือไม่ และสถานะเป็น Registered
    $chk = $conn->prepare("SELECT registration_id, activity_id FROM registration WHERE student_id=? AND activity_id=? AND status='Registered'");
    $chk->execute([$uid, $aid]);
    $reg = $chk->fetch();
    
    if ($reg) {
        // บันทึกเวลา Check-in (ถ้าซ้ำให้ Update เวลาล่าสุด)
        $sql = "INSERT INTO participation (registration_id, check_in_time) VALUES (?, NOW()) 
                ON DUPLICATE KEY UPDATE check_in_time = NOW()";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$reg['registration_id']]);
        
        // Redirect ไปหน้าประเมิน
        header("Location: evaluation.php?reg_id=" . $reg['registration_id']);
        exit();
    } else {
        $msg = "<div class='alert alert-danger'>ไม่พบข้อมูลการลงทะเบียน หรือคุณไม่ได้ลงทะเบียนกิจกรรมนี้</div>";
    }
}
?>
<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container px-4 py-5">
            <div class="card border-0 shadow-lg mx-auto" style="max-width: 400px; border-top: 5px solid var(--primary-color) !important;">
                <div class="card-body text-center p-5">
                    <i class="bi bi-qr-code-scan text-success" style="font-size: 4rem;"></i>
                    <h4 class="fw-bold mt-3">Check-in กิจกรรม</h4>
                    <p class="text-muted mb-4">กรุณาระบุรหัสกิจกรรมจาก QR Code หน้างาน</p>
                    
                    <?php echo $msg; ?>
                    
                    <form method="post">
                        <div class="form-floating mb-3">
                            <input type="number" name="activity_id" class="form-control" id="actId" placeholder="Activity ID" required>
                            <label for="actId">รหัสกิจกรรม (เช่น 201)</label>
                        </div>
                        <button type="submit" class="btn btn-success w-100">ยืนยันตัวตน</button>
                    </form>
                    
                    <div class="mt-3 small text-muted">
                        * ระบบจะพาไปหน้าแบบประเมินทันทีหลังจากเช็คอินสำเร็จ
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>