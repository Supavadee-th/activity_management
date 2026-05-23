<?php
session_start();
require_once '../config/db.php';
if (!isset($_GET['reg_id'])) header("Location: index.php");
$rid = $_GET['reg_id'];

// ดึงชื่อกิจกรรม
$act = $conn->prepare("SELECT a.activity_name FROM registration r JOIN activity a ON r.activity_id=a.activity_id WHERE r.registration_id=?");
$act->execute([$rid]);
$row = $act->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = $_POST['score'];
    $comment = $_POST['comment'];
    // Gen Code: CERT-ปี-เลขทะเบียน
    $cert = "CERT-" . date('Y') . "-" . str_pad($rid, 6, '0', STR_PAD_LEFT);
    
    // Update Participation
    $upd = $conn->prepare("UPDATE participation SET satisfaction_score=?, comment=?, is_passed=1, certificate_code=? WHERE registration_id=?");
    if($upd->execute([$score, $comment, $cert, $rid])) {
        echo "<script>alert('บันทึกผลสำเร็จ! คุณได้รับหน่วยกิตและใบเกียรติบัตรแล้ว'); window.location='history.php';</script>";
    }
}
?>
<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container px-4 py-5">
            <div class="card border-0 shadow-sm mx-auto" style="max-width: 600px;">
                <div class="card-header bg-theme text-white fw-bold py-3">
                    แบบประเมินความพึงพอใจ
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-success"><?php echo $row['activity_name']; ?></h5>
                    <p class="text-muted small mb-4">กรุณาประเมินกิจกรรมเพื่อบันทึกชั่วโมงและรับใบเกียรติบัตร</p>
                    
                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label fw-bold">ระดับความพึงพอใจ</label>
                            <div class="d-flex justify-content-between px-3">
                                <?php for($i=1; $i<=5; $i++): ?>
                                <div class="form-check text-center">
                                    <input class="form-check-input float-none" type="radio" name="score" value="<?php echo $i; ?>" required>
                                    <label class="form-check-label d-block"><?php echo $i; ?></label>
                                </div>
                                <?php endfor; ?>
                            </div>
                            <div class="d-flex justify-content-between px-3 small text-muted mt-1">
                                <span>น้อยที่สุด</span>
                                <span>มากที่สุด</span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">ข้อเสนอแนะเพิ่มเติม</label>
                            <textarea name="comment" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">ส่งแบบประเมิน & รับหน่วยกิต</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>