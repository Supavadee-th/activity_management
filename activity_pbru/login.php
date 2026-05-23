<?php
require 'config/db.php';
if (isset($_SESSION['user_id'])) { header("Location: student/index.php"); exit(); }

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = trim($_POST['student_id']);
    $pwd = trim($_POST['password']);
    
    // ตรวจสอบ Student
    $stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    if ($user && $user['password'] == $pwd) {
        $_SESSION['user_id'] = $user['student_id'];
        $_SESSION['fullname'] = $user['first_name'] . ' ' . $user['last_name'];
        header("Location: student/index.php");
        exit();
    } else {
        $error = "รหัสนักศึกษาหรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ - Activity PBRU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; background: #fff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <h3 class="fw-bold text-success mb-4">ระบบกิจกรรมนักศึกษา</h3>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <input type="text" name="student_id" class="form-control" placeholder="รหัสนักศึกษา" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-success w-100">เข้าสู่ระบบ</button>
        </form>
    </div>
</body>
</html>