<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) header("Location: ../login.php");

$msg = "";
// จัดการบันทึกข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['act_name'];
    $date = $_POST['act_date'];
    
    // อัปโหลดไฟล์หลักฐาน
    if ($_FILES['evidence']['name']) {
        $ext = pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION);
        $new_name = "ext_" . $_SESSION['user_id'] . "_" . time() . "." . $ext;
        
        if(move_uploaded_file($_FILES['evidence']['tmp_name'], "../assets/uploads/" . $new_name)) {
            $sql = "INSERT INTO external_request (student_id, activity_name, activity_date, evidence_file, status) VALUES (?, ?, ?, ?, 'Pending')";
            $stmt = $conn->prepare($sql);
            if($stmt->execute([$_SESSION['user_id'], $name, $date, $new_name])) {
                $msg = "<div class='alert alert-success'>ส่งคำร้องสำเร็จ! รอเจ้าหน้าที่ตรวจสอบ</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger'>อัปโหลดไฟล์ไม่สำเร็จ (ตรวจสอบโฟลเดอร์ uploads)</div>";
        }
    }
}

// ดึงประวัติการยื่น
$hist = $conn->prepare("SELECT * FROM external_request WHERE student_id=? ORDER BY request_id DESC");
$hist->execute([$_SESSION['user_id']]);
?>

<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            <h4 class="fw-bold mb-3 text-theme">ยื่นคำร้องกิจกรรมภายนอก</h4>
            
            <div class="row">
                <div class="col-md-5">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">แบบฟอร์มบันทึกข้อมูล</div>
                        <div class="card-body">
                            <?php echo $msg; ?>
                            <form method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อกิจกรรม/โครงการ</label>
                                    <input type="text" name="act_name" class="form-control" required placeholder="เช่น จิตอาสาพัฒนาวัด...">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">วันที่ทำกิจกรรม</label>
                                    <input type="date" name="act_date" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">หลักฐาน (รูปถ่าย/PDF)</label>
                                    <input type="file" name="evidence" class="form-control" accept=".jpg,.png,.pdf" required>
                                </div>
                                <button class="btn btn-success w-100"><i class="bi bi-send-fill"></i> ส่งคำร้อง</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white fw-bold">ประวัติการยื่นคำร้อง</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>วันที่</th><th>กิจกรรม</th><th>หลักฐาน</th><th>สถานะ</th></tr></thead>
                                <tbody>
                                <?php while($row = $hist->fetch()): ?>
                                <tr>
                                    <td><?php echo date('d/m/y', strtotime($row['activity_date'])); ?></td>
                                    <td><?php echo $row['activity_name']; ?></td>
                                    <td><a href="../assets/uploads/<?php echo $row['evidence_file']; ?>" target="_blank" class="btn btn-sm btn-outline-info">ดูไฟล์</a></td>
                                    <td>
                                        <?php 
                                        if($row['status']=='Approved') echo '<span class="badge bg-success">อนุมัติ</span>';
                                        elseif($row['status']=='Rejected') echo '<span class="badge bg-danger">ไม่อนุมัติ</span>';
                                        else echo '<span class="badge bg-warning text-dark">รอตรวจสอบ</span>';
                                        ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>