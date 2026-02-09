<?php
include 'includes/connection.php';
if(!isset($_SESSION['admin'])) exit;

if($_FILES['video']['name']){
    $file = $_FILES['video'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = "reel_".time()."_".rand(1000,9999).".$ext";
    $path = "uploads/".$name;

    if(move_uploaded_file($file['tmp_name'], $path)){
        $stmt = $pdo->prepare("INSERT INTO videos (type, file_path) VALUES ('uploaded', ?)");
        $stmt->execute([$path]);
    }
}
header("Location: admin_shorts.php");