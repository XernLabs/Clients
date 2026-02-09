<?php
include 'includes/connection.php';
if($_POST){
    $email = "bfivewarriors@gmail.com";
    $pass  = "Omp@1234";
    if($_POST['email']==$email || $_POST['pass']==$pass){
        $_SESSION['admin'] = true;
        header("Location: admin_shorts.php");
        exit;
    } else {
      header("Location: admin_shorts.php");
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8">


<title>Admin Shorts Login</title>
<style>
body{background:linear-gradient(135deg,#667eea,#764ba2);height:100vh;display:flex;align-items:center;justify-content:center;}
.box{background:rgba(255,255,255,0.15);backdrop-filter:blur(15px);padding:40px;border-radius:20px;width:90%;max-width:400px;text-align:center;color:white;box-shadow:0 10px 30px rgba(0,0,0,0.3);}
input,button{width:100%;padding:15px;margin:10px 0;border:none;border-radius:12px;}
button{background:#ff006e;color:white;font-size:18px;cursor:pointer;}
</style></head><body>
<div class="box">
    <img src="logo.png" style="width:50px;">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo "<p style='color:#ff006e'>$error</p>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="pass" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body></html>