<?php
include 'includes/connection.php';
if(!isset($_SESSION['admin'])) exit;
$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT file_path FROM videos WHERE id=? AND type='uploaded'");
$stmt->execute([$id]);
if($row = $stmt->fetch()){
    unlink($row['file_path']);
}
$pdo->prepare("DELETE FROM videos WHERE id=?")->execute([$id]);
header("Location: admin_shorts.php");