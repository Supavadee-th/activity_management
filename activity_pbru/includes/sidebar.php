<?php 
if (isset($_SESSION['user_id']) && isset($conn)) {
    // ดึงรูปภาพล่าสุดและสถานะ
    $sb_stmt = $conn->prepare("SELECT first_name, last_name, profile_image, status FROM student WHERE student_id = ?");
    $sb_stmt->execute([$_SESSION['user_id']]);
    $sb_me = $sb_stmt->fetch();
    
    $sb_img = $sb_me['profile_image'] ?? 'default.png';
    $sb_name = $sb_me['first_name'] . ' ' . $sb_me['last_name'];
    $sb_status = $sb_me['status'];
} else {
    $sb_img = 'default.png';
    $sb_name = 'นักศึกษา';
    $sb_status = 'Active';
}

$cp = basename($_SERVER['PHP_SELF']); 
?>

<div id="sidebar-wrapper" class="bg-white border-end">
    <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
        <i class="bi bi-mortarboard-fill me-2 text-success"></i> PBRU Activity
    </div>

    <div class="sidebar-profile text-center py-4 border-bottom bg-light">
        <div class="position-relative d-inline-block">
            <img src="../assets/img/<?php echo $sb_img; ?>" 
                 alt="Profile" 
                 class="rounded-circle border border-3 border-white shadow-sm"
                 style="width: 80px; height: 80px; object-fit: cover;">
            
            <span class="position-absolute bottom-0 start-75 translate-middle p-2 bg-success border border-light rounded-circle">
                <span class="visually-hidden">Active</span>
            </span>
        </div>
        
        <h6 class="fw-bold mt-2 mb-0 text-dark"><?php echo $sb_name; ?></h6>
        <small class="text-muted"><?php echo $_SESSION['user_id']; ?></small>
        
        <div class="mt-2">
            <a href="profile.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 0.75rem;">
                <i class="bi bi-pencil-square"></i> แก้ไขประวัติ
            </a>
        </div>
    </div>

    <div class="list-group list-group-flush my-3">
        <a href="index.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='index.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-grid-fill me-2"></i> ภาพรวม (Dashboard)
        </a>
        
        <a href="profile.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='profile.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-person-badge-fill me-2"></i> ประวัติส่วนตัว
        </a>

        <a href="activity_list.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='activity_list.php'||$cp=='activity_confirm.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-calendar-check-fill me-2"></i> สมัครกิจกรรม
        </a>
        
        <a href="check_in.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='check_in.php'||$cp=='evaluation.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-qr-code-scan me-2"></i> เช็คอิน/ประเมิน
        </a>
        
        <a href="external_request.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='external_request.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-file-earmark-plus-fill me-2"></i> ยื่นคำร้องภายนอก
        </a>
        
        <a href="history.php" class="list-group-item list-group-item-action bg-transparent second-text fw-bold <?php echo ($cp=='history.php'||$cp=='transcript.php')?'active text-success border-start border-4 border-success':''; ?>">
            <i class="bi bi-clock-history me-2"></i> ประวัติ/ใบรับรอง
        </a>

        <a href="../logout.php" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold mt-3">
            <i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ
        </a>
    </div>
</div>