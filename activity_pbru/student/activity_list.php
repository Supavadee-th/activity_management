<?php
session_start();
require_once '../config/db.php';
$uid = $_SESSION['user_id'];

// Filter Logic
$where = "WHERE status = 'Approved'";
$params = [];
if (!empty($_GET['cat'])) { $where .= " AND category = ?"; $params[] = $_GET['cat']; }
if (!empty($_GET['search'])) { $where .= " AND activity_name LIKE ?"; $params[] = "%".$_GET['search']."%"; }

// Query
$sql = "SELECT *, 
        (SELECT COUNT(*) FROM registration r WHERE r.activity_id=a.activity_id AND r.status='Registered') as current_seat
        FROM activity a $where ORDER BY start_datetime DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$acts = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<div class="d-flex-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div id="page-content-wrapper">
        <div class="container-fluid px-4 py-4">
            <h4 class="fw-bold mb-3">รายการกิจกรรม</h4>
            
            <form class="card p-4 mb-4 shadow-sm border-0">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">ค้นหาชื่อกิจกรรม</label>
                        <input type="text" name="search" class="form-control" placeholder="พิมพ์ชื่อกิจกรรม..." value="<?php echo $_GET['search']??''; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-muted small">ประเภทกิจกรรม</label>
                        <select name="cat" class="form-select">
                            <option value="">ทั้งหมด</option>
                            <option value="University" <?php echo ($_GET['cat']??'')=='University'?'selected':'';?>>ส่วนกลาง (มหาวิทยาลัย)</option>
                            <option value="Faculty" <?php echo ($_GET['cat']??'')=='Faculty'?'selected':'';?>>ส่วนคณะ/สาขา</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-success w-100 fw-bold shadow-sm py-2">
                            <i class="bi bi-search me-1"></i> ค้นหา
                        </button>
                    </div>
                </div>
            </form>

            <div class="row g-3">
                <?php foreach($acts as $a): 
                    $isFull = $a['current_seat'] >= $a['max_participants'];
                ?>
                <div class="col-md-6">
                    <div class="card card-pbru h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-light text-dark border"><?php echo $a['category']; ?></span>
                                <?php if($isFull): ?>
                                    <span class="badge badge-waiting">ที่นั่งเต็ม (Waiting List)</span>
                                <?php else: ?>
                                    <span class="badge bg-success">ว่าง <?php echo $a['max_participants']-$a['current_seat']; ?> ที่นั่ง</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-bold"><?php echo $a['activity_name']; ?></h5>
                            <p class="text-muted small">
                                <i class="bi bi-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($a['start_datetime'])); ?><br>
                                <i class="bi bi-geo-alt"></i> <?php echo $a['location']; ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <span class="fw-bold text-success">+<?php echo $a['credit_hours']; ?> เครดิต</span>
                                
                                <a href="activity_confirm.php?id=<?php echo $a['activity_id']; ?>" 
                                   class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm text-white">
                                    <?php echo $isFull ? 'ลงชื่อสำรอง' : 'สมัครเข้าร่วม'; ?> <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>