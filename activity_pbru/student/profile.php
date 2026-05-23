<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) header("Location: ../login.php");

$msg = "";

// 1. ส่วนบันทึกข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['user_id'];
    
    try {
        if (isset($_POST['save_personal'])) {
            // บันทึกข้อมูลส่วนตัว
            $sql = "UPDATE student SET id_card_number=?, nickname=?, birthdate=?, nationality=?, religion=? WHERE student_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$_POST['id_card'], $_POST['nickname'], $_POST['birthdate'], $_POST['nationality'], $_POST['religion'], $uid]);
            $active_tab = "personal"; 
        }
        elseif (isset($_POST['save_family'])) {
            // บันทึกข้อมูลครอบครัว
            $sql = "UPDATE student SET father_name=?, father_phone=?, mother_name=?, mother_phone=? WHERE student_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$_POST['father_name'], $_POST['father_phone'], $_POST['mother_name'], $_POST['mother_phone'], $uid]);
            $active_tab = "family";
        }
        elseif (isset($_POST['save_address'])) {
            // บันทึกที่อยู่/ติดต่อ
            $sql = "UPDATE student SET phone=?, email=?, address=? WHERE student_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$_POST['phone'], $_POST['email'], $_POST['address'], $uid]);
            $active_tab = "address";
        }
        elseif (isset($_POST['save_edu'])) {
            // บันทึกการศึกษา (โรงเรียนเดิม)
            $sql = "UPDATE student SET prev_school=?, prev_gpa=? WHERE student_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$_POST['prev_school'], $_POST['prev_gpa'], $uid]);
            $active_tab = "education";
        }

        $msg = "<div class='alert alert-success alert-dismissible fade show shadow-sm'>
                    <i class='bi bi-check-circle-fill me-2'></i> บันทึกข้อมูลเรียบร้อยแล้ว
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>"; 

    } catch(PDOException $e) {
        $msg = "<div class='alert alert-danger'>เกิดข้อผิดพลาด: ".$e->getMessage()."</div>";
    }
}

$current_tab = isset($active_tab) ? $active_tab : 'personal';

// 2. ดึงข้อมูลนักศึกษา
$sql = "SELECT s.*, m.major_name, f.faculty_name
        FROM student s 
        JOIN major m ON s.major_id = m.major_id 
        JOIN faculty f ON m.faculty_id = f.faculty_id
        WHERE s.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();
?>

<?php include '../includes/header.php'; ?>
<style>
    .header-bar { background-color: #FDB913; color: #333; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; }
    .profile-card-left { background: #fff; border-radius: 8px; padding: 30px 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .profile-img-circle { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 15px; }
    .form-section { background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); min-height: 500px; }
    .nav-tabs .nav-link { color: #666; font-weight: 600; border: none; padding: 12px 20px; cursor: pointer; }
    .nav-tabs .nav-link.active { color: #006039; border-bottom: 3px solid #006039; background: none; }
    .info-label { font-weight: bold; color: #555; font-size: 0.9rem; margin-bottom: 5px; }
</style>

<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper" style="background-color: #f8f9fa;">
        <?php include '../includes/topbar.php'; ?>
        
        <div class="container-fluid px-4 py-4">
            <div class="header-bar shadow-sm">
                <div class="bg-white rounded p-2 me-3 text-warning"><i class="bi bi-person-lines-fill fs-4"></i></div>
                <div><h5 class="fw-bold mb-0">ประวัตินักศึกษา</h5><small>กรุณากรอกข้อมูลให้ครบถ้วนเพื่อสิทธิประโยชน์ของท่าน</small></div>
            </div>

            <?php echo $msg; ?>

            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="profile-card-left h-100">
                        <img src="../assets/img/<?php echo $me['profile_image']; ?>" class="profile-img-circle">
                        <h5 class="fw-bold mt-2"><?php echo $me['first_name']; ?></h5>
                        <p class="text-muted mb-2"><?php echo $me['first_name'] . " " . $me['last_name']; ?></p>
                        <span class="badge bg-success px-3 py-2 rounded-pill mb-4"><?php echo $me['status']; ?></span>
                        <div class="text-start px-2">
                            <div class="mb-3"><label class="text-muted small d-block">รหัสนักศึกษา</label><span class="fw-bold text-dark"><?php echo $me['student_id']; ?></span></div>
                            <div class="mb-3"><label class="text-muted small d-block">สาขาวิชา</label><span class="fw-bold text-dark"><?php echo $me['major_name']; ?></span></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-9 mb-4">
                    <div class="form-section">
                        <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
                            <li class="nav-item"><a class="nav-link <?php echo ($current_tab=='personal')?'active':''; ?>" id="personal-tab" data-bs-toggle="tab" href="#personal" role="tab"><i class="bi bi-person me-2"></i>ส่วนตัว</a></li>
                            <li class="nav-item"><a class="nav-link <?php echo ($current_tab=='family')?'active':''; ?>" id="family-tab" data-bs-toggle="tab" href="#family" role="tab"><i class="bi bi-people me-2"></i>ครอบครัว</a></li>
                            <li class="nav-item"><a class="nav-link <?php echo ($current_tab=='address')?'active':''; ?>" id="address-tab" data-bs-toggle="tab" href="#address" role="tab"><i class="bi bi-geo-alt me-2"></i>ที่อยู่/ติดต่อ</a></li>
                            <li class="nav-item"><a class="nav-link <?php echo ($current_tab=='education')?'active':''; ?>" id="education-tab" data-bs-toggle="tab" href="#education" role="tab"><i class="bi bi-mortarboard me-2"></i>การศึกษา</a></li>
                        </ul>

                        <div class="tab-content" id="profileTabsContent">
                            
                            <div class="tab-pane fade <?php echo ($current_tab=='personal')?'show active':''; ?>" id="personal" role="tabpanel">
                                <form method="post">
                                    <h5 class="fw-bold text-success mb-3">ข้อมูลส่วนตัว</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="info-label">เลขบัตรประชาชน</label>
                                            <input type="text" name="id_card" class="form-control" value="<?php echo $me['id_card_number']; ?>" maxlength="13">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="info-label">ชื่อเล่น</label>
                                            <input type="text" name="nickname" class="form-control" value="<?php echo $me['nickname']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="info-label">วันเกิด</label>
                                            <input type="date" name="birthdate" class="form-control" value="<?php echo $me['birthdate']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="info-label">สัญชาติ</label>
                                            <input type="text" name="nationality" class="form-control" value="<?php echo $me['nationality']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="info-label">ศาสนา</label>
                                            <select name="religion" class="form-select">
                                                <option value="พุทธ" <?php echo ($me['religion']=='พุทธ')?'selected':''; ?>>พุทธ</option>
                                                <option value="คริสต์" <?php echo ($me['religion']=='คริสต์')?'selected':''; ?>>คริสต์</option>
                                                <option value="อิสลาม" <?php echo ($me['religion']=='อิสลาม')?'selected':''; ?>>อิสลาม</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="text-end"><button type="submit" name="save_personal" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> บันทึกข้อมูลส่วนตัว</button></div>
                                </form>
                            </div>

                            <div class="tab-pane fade <?php echo ($current_tab=='family')?'show active':''; ?>" id="family" role="tabpanel">
                                <form method="post">
                                    <h5 class="fw-bold text-success mb-3">ข้อมูลบิดา-มารดา</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="info-label">ชื่อ-สกุล บิดา</label>
                                            <input type="text" name="father_name" class="form-control" value="<?php echo $me['father_name']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="info-label">เบอร์โทรศัพท์ บิดา</label>
                                            <input type="text" name="father_phone" class="form-control" value="<?php echo $me['father_phone']; ?>">
                                        </div>
                                        <div class="col-12"><hr class="text-muted"></div>
                                        <div class="col-md-6">
                                            <label class="info-label">ชื่อ-สกุล มารดา</label>
                                            <input type="text" name="mother_name" class="form-control" value="<?php echo $me['mother_name']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="info-label">เบอร์โทรศัพท์ มารดา</label>
                                            <input type="text" name="mother_phone" class="form-control" value="<?php echo $me['mother_phone']; ?>">
                                        </div>
                                    </div>
                                    <div class="text-end"><button type="submit" name="save_family" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> บันทึกข้อมูลครอบครัว</button></div>
                                </form>
                            </div>

                            <div class="tab-pane fade <?php echo ($current_tab=='address')?'show active':''; ?>" id="address" role="tabpanel">
                                <form method="post">
                                    <h5 class="fw-bold text-success mb-3">ช่องทางการติดต่อ</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="info-label">เบอร์โทรศัพท์ส่วนตัว</label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo $me['phone']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="info-label">อีเมล</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo $me['email']; ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="info-label">ที่อยู่ตามทะเบียนบ้าน</label>
                                            <textarea name="address" class="form-control" rows="3"><?php echo $me['address']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="text-end"><button type="submit" name="save_address" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> บันทึกข้อมูลที่อยู่</button></div>
                                </form>
                            </div>

                            <div class="tab-pane fade <?php echo ($current_tab=='education')?'show active':''; ?>" id="education" role="tabpanel">
                                <form method="post">
                                    <h5 class="fw-bold text-success mb-3">ประวัติการศึกษา</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="info-label text-muted">คณะ (แก้ไขไม่ได้)</label>
                                            <input type="text" class="form-control bg-light" value="<?php echo $me['faculty_name']; ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="info-label text-muted">สาขาวิชา (แก้ไขไม่ได้)</label>
                                            <input type="text" class="form-control bg-light" value="<?php echo $me['major_name']; ?>" disabled>
                                        </div>
                                        <div class="col-12"><hr></div>
                                        <div class="col-md-8">
                                            <label class="info-label">จบจากโรงเรียน (มัธยมปลาย/ปวช.)</label>
                                            <input type="text" name="prev_school" class="form-control" value="<?php echo $me['prev_school']; ?>" placeholder="ชื่อโรงเรียนเดิม">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="info-label">เกรดเฉลี่ยสะสม (GPA)</label>
                                            <input type="text" name="prev_gpa" class="form-control" value="<?php echo $me['prev_gpa']; ?>" placeholder="เช่น 3.50">
                                        </div>
                                    </div>
                                    <div class="text-end"><button type="submit" name="save_edu" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> บันทึกข้อมูลการศึกษา</button></div>
                                </form>
                            </div>

                        </div> </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>