<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) header("Location: ../login.php");

$uid = $_SESSION['user_id'];

// จัดการการถอนกิจกรรม (Withdraw) 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['withdraw_id'])) {
    $reg_id = $_POST['withdraw_id'];
    
    // ตรวจสอบว่าเป็นของนักศึกษาคนนี้จริงหรือไม่
    $chk = $conn->prepare("UPDATE registration SET status = 'Cancelled' WHERE registration_id = :rid AND student_id = :uid");
    if($chk->execute([':rid' => $reg_id, ':uid' => $uid])) {
        echo "<script>alert('ยกเลิกการลงทะเบียนเรียบร้อยแล้ว'); window.location='index.php';</script>";
    }
}

//ดึงข้อมูลส่วนตัว
$stmt = $conn->prepare("SELECT s.*, m.major_name, f.faculty_name
                        FROM student s 
                        JOIN major m ON s.major_id=m.major_id 
                        JOIN faculty f ON m.faculty_id=f.faculty_id
                        -- JOIN student_type st ON s.student_type_id=st.student_type_id (ถ้ามีตารางนี้ค่อยเปิด)
                        WHERE s.student_id = ?");
$stmt->execute([$uid]);
$me = $stmt->fetch();

$sqlProg = "SELECT at.activity_type_name, cc.required_credit,
            COALESCE(SUM(CASE WHEN p.is_passed=1 THEN a.credit_hours ELSE 0 END), 0) as collected
            FROM config_criteria cc
            JOIN activity_type at ON cc.activity_type_id = at.activity_type_id
            LEFT JOIN activity a ON a.activity_type_id = at.activity_type_id
            LEFT JOIN registration r ON r.activity_id = a.activity_id AND r.student_id = :uid
            LEFT JOIN participation p ON p.registration_id = r.registration_id
            WHERE cc.student_type_id = :stype
            GROUP BY at.activity_type_id";
$stmtProg = $conn->prepare($sqlProg);
$st_type = isset($me['student_type_id']) ? $me['student_type_id'] : 1;
$stmtProg->execute([':uid'=>$uid, ':stype'=>$st_type]);
$progress = $stmtProg->fetchAll();

$sqlUpcoming = "SELECT r.registration_id, r.status, a.activity_name, a.start_datetime, a.location, a.credit_hours
                FROM registration r
                JOIN activity a ON r.activity_id = a.activity_id
                WHERE r.student_id = :uid 
                AND r.status IN ('Registered', 'Waiting') 
                AND a.start_datetime > NOW() -- เฉพาะที่ยังไม่เริ่ม
                ORDER BY a.start_datetime ASC";
$stmtUp = $conn->prepare($sqlUpcoming);
$stmtUp->execute([':uid' => $uid]);
$upcomingActs = $stmtUp->fetchAll();
?>

<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <nav class="navbar navbar-light bg-white border-bottom px-4 py-3">
            <span class="fw-bold fs-5 text-success">ระบบกิจกรรมนักศึกษา</span>
            <span class="text-muted small">สวัสดี, <?php echo $me['first_name']; ?></span>
        </nav>
        <div class="container-fluid px-4 py-4">
            
            <div class="card card-pbru mb-4">
                <div class="card-body d-flex align-items-center">
                    <img src="../assets/img/<?php echo $me['profile_image']; ?>" class="rounded-circle border me-4" width="80" height="80">
                    <div>
                        <h4 class="fw-bold mb-0"><?php echo $me['prefix'].$me['first_name'].' '.$me['last_name']; ?></h4>
                        <p class="text-muted mb-0"><?php echo $me['student_id']; ?> | <?php echo $me['major_name']; ?></p>
                        <span class="badge bg-success"><?php echo $me['status']; ?></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom fw-bold text-theme py-3">
                            <i class="bi bi-calendar-event me-2"></i> กิจกรรมที่รอเข้าร่วม (Upcoming)
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th class="ps-4">วันที่จัด</th>
                                            <th>ชื่อกิจกรรม</th>
                                            <th>สถานที่</th>
                                            <th class="text-center">สถานะ</th>
                                            <th class="text-center">จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(count($upcomingActs) > 0): ?>
                                            <?php foreach($upcomingActs as $act): ?>
                                            <tr>
                                                <td class="ps-4 text-nowrap">
                                                    <div class="fw-bold text-dark"><?php echo date('d M', strtotime($act['start_datetime'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($act['start_datetime'])); ?> น.</small>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo $act['activity_name']; ?></div>
                                                    <small class="text-success">+<?php echo $act['credit_hours']; ?> เครดิต</small>
                                                </td>
                                                <td class="small text-muted"><i class="bi bi-geo-alt"></i> <?php echo $act['location']; ?></td>
                                                <td class="text-center">
                                                    <?php if($act['status'] == 'Registered'): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">ลงทะเบียนแล้ว</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Waiting List</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <form method="post" onsubmit="return confirm('ยืนยันที่จะถอนการสมัครกิจกรรมนี้?');">
                                                        <input type="hidden" name="withdraw_id" value="<?php echo $act['registration_id']; ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                            ถอน
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-50"></i>
                                                    ยังไม่มีกิจกรรมที่ลงทะเบียนไว้<br>
                                                    <a href="activity_list.php" class="btn btn-sm btn-outline-primary mt-2">ไปเลือกสมัครกิจกรรม</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom fw-bold text-theme py-3">
                            <i class="bi bi-bar-chart-fill me-2"></i> ความคืบหน้า (เครดิต)
                        </div>
                        <div class="card-body">
                            <?php foreach($progress as $row): 
                                // คำนวณเปอร์เซ็นต์
                                $pct = ($row['required_credit'] > 0) ? ($row['collected'] / $row['required_credit']) * 100 : 0;
                                
                                $display_collected = ($row['collected'] > $row['required_credit']) ? $row['required_credit'] : $row['collected'];
                                $display_pct = ($pct > 100) ? 100 : $pct;
                            ?>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-end mb-1">
                                    <h6 class="text-muted small mb-0"><?php echo $row['activity_type_name']; ?></h6>
                                    <small class="fw-bold text-success"><?php echo $display_collected; ?>/<?php echo $row['required_credit']; ?></small>
                                </div>
                                <div class="progress" style="height:8px;">
                                    <div class="progress-bar bg-warning" style="width: <?php echo $display_pct; ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>