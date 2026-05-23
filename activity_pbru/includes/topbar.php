<?php
if (!isset($conn)) {
    require_once '../config/db.php';
}

$topbar_img = 'default.png';

if (isset($_SESSION['user_id'])) {
    $stmt_top = $conn->prepare("SELECT profile_image FROM student WHERE student_id = ?");
    $stmt_top->execute([$_SESSION['user_id']]);
    $res_top = $stmt_top->fetch();
    
    if ($res_top && !empty($res_top['profile_image'])) {
        $topbar_img = $res_top['profile_image'];
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3 shadow-sm">
    <div class="d-flex align-items-center w-100">
        <div class="ms-auto d-flex align-items-center">
            <div class="text-end me-3 d-none d-sm-block">
                <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                    <?php 
                    echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'นักศึกษา'; 
                    ?>
                </div>
                <small class="text-muted" style="font-size: 0.8rem;">
                    <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>
                </small>
            </div>
            
            <img src="../assets/img/<?php echo $topbar_img; ?>" 
                 class="rounded-circle border object-fit-cover" 
                 width="40" height="40" 
                 alt="Profile"
                 style="object-fit: cover;">
        </div>
    </div>
</nav>