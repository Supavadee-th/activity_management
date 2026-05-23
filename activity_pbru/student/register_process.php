<?php
session_start();
require_once '../config/db.php';
$aid = $_GET['id']; $uid = $_SESSION['user_id'];

// 1. เช็คสมัครซ้ำ
$chk = $conn->prepare("SELECT * FROM registration WHERE student_id=? AND activity_id=? AND status!='Cancelled'");
$chk->execute([$uid, $aid]);
if($chk->rowCount() > 0) { echo "<script>alert('สมัครไปแล้ว');window.location='activity_list.php';</script>"; exit(); }

// 2. เช็คที่นั่ง
$cnt = $conn->prepare("SELECT COUNT(*) FROM registration WHERE activity_id=? AND status='Registered'");
$cnt->execute([$aid]);
$curr = $cnt->fetchColumn();

$act = $conn->prepare("SELECT max_participants FROM activity WHERE activity_id=?");
$act->execute([$aid]);
$max = $act->fetchColumn();

if ($curr < $max) {
    $status = 'Registered'; $queue = NULL; $msg = 'ลงทะเบียนสำเร็จ';
} else {
    $status = 'Waiting';
    $qMax = $conn->prepare("SELECT MAX(queue_order) FROM registration WHERE activity_id=?");
    $qMax->execute([$aid]);
    $queue = $qMax->fetchColumn() + 1;
    $msg = "ที่นั่งเต็ม! คุณได้คิวสำรองที่ $queue";
}

$ins = $conn->prepare("INSERT INTO registration (student_id, activity_id, status, queue_order) VALUES (?,?,?,?)");
$ins->execute([$uid, $aid, $status, $queue]);
echo "<script>alert('$msg');window.location='history.php';</script>";
?>