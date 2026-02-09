<?php
session_start();
include 'includes/connection.php'; // your DB connection

// ==================== ADMIN LOGIN CREDENTIALS ====================
$ADMIN_USER = "bfivewarriors@gmail.com"; 
$PASS = "Omp@1234"; 

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_shorts.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // FIX: Use the correct variable $ADMIN_USER for login check
    if ($_POST['user'] === $ADMIN_USER && $_POST['pwd'] === $PASS) {
        $_SESSION['admin'] = true;
    } else {
        $login_error = "Wrong credentials!";
    }
}

if (empty($_SESSION['admin'])) {
    // ------------------ LOGIN FORM ------------------
    ?>
    <!DOCTYPE html>
    <html><head><meta charset="utf-8"><title>Admin Login</title>
    <style>
        body{background:linear-gradient(135deg,#8338ec,#ff006e);height:100vh;display:flex;align-items:center;justify-content:center;margin:0;font-family:Arial;}
        .box{background:rgba(255,255,255,0.15);backdrop-filter:blur(15px);padding:40px;border-radius:20px;width:90%;max-width:400px;text-align:center;color:#fff;}
        input,button{width:100%;padding:15px;margin:10px 0;border:none;border-radius:12px;font-size:16px;}
        input{background:rgba(255,255,255,0.2);color:#fff;}
        button{background:#25D366;cursor:pointer;}
        .err{color:#ff6b6b;margin:15px 0;font-weight:bold;}
    </style>
    </head>
    <body>
    <div class="box">
            <a href="index.php"><img src="logo.png" class="floating-logo" alt="Logo" style="width:100px;"></a>
        <h2>BFiveWarriors – Admin</h2>
        <?php if(isset($login_error)) echo "<div class='err'>$login_error</div>"; ?>
        <form method="post">
            <input type="text" name="user" placeholder="Username" required autocomplete="off">
            <input type="password" name="pwd" placeholder="Password" required>
            <input type="hidden" name="login" value="1">
            <button type="submit">LOGIN</button>
        </form>
    </div>
    </body></html>
    <?php
    exit;
}
// ======================================================

// ------------------ DELETE VIDEO ------------------
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $stmt = $pdo->prepare("SELECT file_path FROM videos WHERE id=? AND type='uploaded'");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && file_exists($row['file_path'])) {
        // Correct path assumption: unlink path is correct if move_uploaded_file uses 'media/'
        unlink($row['file_path']); 
    }
    $pdo->prepare("DELETE FROM videos WHERE id=?")->execute([$id]);
    header("Location: admin_shorts.php");
    exit;
}

// ------------------ UPLOAD VIDEO (Multi-File and Link) ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $upload_success = false;

    // --- 1. Handle Multiple Local Uploads (if vid[] is set) ---
    if (isset($_FILES['vid']) && is_array($_FILES['vid']['name'])) {
        $file_count = count($_FILES['vid']['name']);
        
        for ($i = 0; $i < $file_count; $i++) {
            // Check for valid upload, no error, and file name exists
            if ($_FILES['vid']['error'][$i] === 0 && !empty($_FILES['vid']['name'][$i])) {
                $tmp_name = $_FILES['vid']['tmp_name'][$i];
                $original_name = $_FILES['vid']['name'][$i];
                
                $ext  = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                $name = uniqid('reel_') . '.' . $ext;
                $dest = 'media/' . $name;
                
                if (move_uploaded_file($tmp_name, $dest)) {
                    $pdo->prepare("INSERT INTO videos (type, file_path) VALUES ('uploaded', ?)")->execute([$dest]);
                    $upload_success = true;
                }
            }
        }
    }
    
    // --- 2. Handle External Link (if link is submitted) ---
    elseif (!empty($_POST['link'])) {
        $link = trim($_POST['link']);
        $type = '';
        if (strpos($link, 'youtube.com') !== false || strpos($link, 'youtu.be') !== false) $type = 'youtube';
        elseif (strpos($link, 'instagram.com') !== false) $type = 'instagram';
        
        if ($type) {
            $pdo->prepare("INSERT INTO videos (type, embed_url) VALUES (?, ?)")->execute([$type, $link]);
            $upload_success = true;
        }
    }

    // Redirect after any successful upload or link submission to prevent resubmission
    if ($upload_success) {
        header("Location: admin_shorts.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BFiveWarriors – Admin Panel</title>
    <style>
        body{font-family:Arial;background:#f0f0f0;padding:20px;}
        .container{max-width:1100px;margin:auto;background:#fff;padding:30px;border-radius:15px;box-shadow:0 5px 25px rgba(0,0,0,0.1);}
        .logout{float:right;background:#e74c3c;color:#fff;padding:10px 20px;text-decoration:none;border-radius:8px;}
        input,button{width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ddd;}
        button{background:#3498db;color:#fff;border:none;padding:14px;cursor:pointer;font-weight:bold;}
        table{width:100%;border-collapse:collapse;margin-top:30px;}
        th,td{border:1px solid #ddd;padding:12px;text-align:left;word-wrap:break-word;}
        th{background:#f8f9fa;}
        .del{background:#e74c3c;color:#fff;padding:8px 15px;text-decoration:none;border-radius:6px;display:inline-block;}
        .preview{max-width:180px;height:auto;border-radius:8px;}
    </style>
</head>
<body>
<div class="container">
    <a href="?logout=1" class="logout">Logout</a>
    <h1>BFiveWarriors – Admin Panel</h1>
    <p>Total videos: <?=$pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn() ?></p>

    <h2>Upload Video(s)</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="vid[]" accept="video/*" multiple>
        <p style="text-align:center; margin: 5px 0; font-weight:bold;">OR</p>
        <input type="url" name="link" placeholder="Enter a single YouTube / Instagram link here">
        <button type="submit">ADD VIDEO(S)</button>
    </form>

    <hr style="margin:40px 0">

    <h2>All Videos</h2>
    <table>
        <tr><th>ID</th><th>Type</th><th>Preview</th><th>File / Link</th><th>Action</th></tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM videos ORDER BY id DESC");
        while ($v = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>{$v['id']}</td>";
            echo "<td>" . ucfirst($v['type']) . "</td>";
            echo "<td>";
            
            // Note: The parent directory is assumed to be where shorts.php is, so we use '../'
            $file_link = $v['file_path'] ?? $v['embed_url'];
            
            if ($v['type'] === 'uploaded') {
                $file = basename($file_link);
                echo "<video class='preview' controls muted><source src='../media/{$file}'></video>";
            } else {
                echo "External";
            }
            echo "</td>";
            
            echo "<td>";
            if ($v['type'] === 'uploaded') {
                echo "<code>{$file}</code><br>Link: <a href='shorts.php?v={$v['id']}' target='_blank'>Open</a>";
            } else {
                echo "<a href='{$file_link}' target='_blank'>Open Link</a>";
            }
            echo "</td>";
            
            echo "<td><a href='?del={$v['id']}' class='del' onclick=\"return confirm('Delete this video (ID: {$v['id']})?')\">DELETE</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>
</body>
</html>