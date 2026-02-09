<?php
include 'includes/connection.php';
session_start();

if (isset($_GET['logout'])) { unset($_SESSION['admin']); header('Location: admin_blogs.php'); exit; }

if (isset($_POST['login'])) {
    if ($_POST['email'] === 'bfivewarriors@gmail.com' && $_POST['password'] === 'Omp@1234') {
        $_SESSION['admin'] = true;
    } else {
        $error = "Wrong credentials!";
    }
}

// Handle Image Upload + Save Blog
if (isset($_POST['save_blog'])) {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $content = $_POST['content'];
    $images = [];

    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {
            if ($_FILES['images']['error'][$key] == 0) {
                $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                $name = "uploads/" . time() . "_$key.$ext";
                move_uploaded_file($tmp, $name);
                $images[] = $name;
            }
        }
    }
    $images_json = json_encode($images);
    $excerpt = substr(strip_tags($content), 0, 200) . '...';

    if ($_POST['id']) {
        $pdo->prepare("UPDATE blogs SET title=?, subtitle=?, content=?, images=?, excerpt=? WHERE id=?")
            ->execute([$title, $subtitle, $content, $images_json, $excerpt, $_POST['id']]);
    } else {
        $pdo->prepare("INSERT INTO blogs (title, subtitle, content, images, excerpt) VALUES (?,?,?,?,?)")
            ->execute([$title, $subtitle, $content, $images_json, $excerpt]);
    }
    header('Location: admin_blogs.php');
}

// Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("SELECT images FROM blogs WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $imgs = json_decode($stmt->fetch()['images'] ?? '[]');
    foreach($imgs as $img) if(file_exists($img)) unlink($img);

    $pdo->prepare("DELETE FROM blogs WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: admin_blogs.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - BFive Warriors</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet"/>
  <style>
    body { background: linear-gradient(135deg, #667eea, #764ba2, #f093fb, #f5576c); background-size: 400%; animation: g 15s ease infinite; min-height: 100vh; }
    @keyframes g { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
    .glass { background: rgba(255,255,255,0.12); backdrop-filter: blur(15px); border-radius: 25px; border: 1px solid rgba(255,255,255,0.2); }
  </style>
</head>
<body class="text-white">

<?php if (!isset($_SESSION['admin'])): ?>
  <div class="flex items-center justify-center min-h-screen">
    <div class="glass p-12 rounded-3xl shadow-2xl max-w-md w-full text-center">
      <img src="logo.png" class="w-40 mx-auto mb-8 rounded-full border-4 border-white/40"/>
      <h2 class="text-5xl font-bold mb-10">Admin Panel</h2>
      <form method="POST" class="space-y-6">
        <input type="email" name="email" value="bfivewarriors@gmail.com" class="w-full p-5 rounded-xl glass text-xl" required/>
        <input type="password" name="password" value="Omp@1234" class="w-full p-5 rounded-xl glass text-xl" required/>
        <button name="login" class="w-full bg-gradient-to-r from-pink-600 to-purple-600 py-5 rounded-xl text-2xl font-bold hover:scale-105 transition">LOGIN</button>
      </form>
    </div>
  </div>
<?php else: ?>
  <div class="container mx-auto p-8 max-w-7xl">
    <div class="flex justify-between items-center mb-10">
      <h1 class="text-6xl font-bold text-glow">Admin Dashboard</h1>
      <a href="?logout=1" class="bg-red-600 px-8 py-4 rounded-xl text-xl font-bold">Logout</a>
    </div>

    <div class="glass p-10 rounded-3xl mb-12">
      <h2 class="text-4xl font-bold mb-8">Create / Edit Blog</h2>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $_GET['edit'] ?? '' ?>"/>
        <input type="text" name="title" placeholder="Blog Title" required class="w-full p-5 rounded-xl glass mb-5 text-2xl"/>
        <input type="text" name="subtitle" placeholder="Subtitle" class="w-full p-5 rounded-xl glass mb-6 text-xl"/>
        <div id="editor" class="h-96 mb-6 bg-white text-black rounded-xl"></div>
        <input type="hidden" name="content" id="content"/>

        <div class="mb-8">
          <label class="block text-2xl font-bold mb-4">Upload Multiple Images</label>
          <input type="file" name="images[]" multiple accept="image/*" class="w-full p-5 rounded-xl glass text-lg"/>
        </div>

        <button name="save_blog" class="bg-gradient-to-r from-green-500 to-teal-600 px-12 py-6 rounded-xl text-3xl font-bold hover:scale-110 transition">
          PUBLISH BLOG
        </button>
      </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php
      $stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
      while ($b = $stmt->fetch()) {
          $img = json_decode($b['images'])[0] ?? 'https://via.placeholder.com/400';
          echo "<div class='glass p-8 rounded-3xl text-center'>
                  <img src='$img' class='w-full h-64 object-cover rounded-2xl mb-6'/>
                  <h3 class='text-2xl font-bold mb-4'>{$b['title']}</h3>
                  <div class='flex gap-4 justify-center'>
                    <a href='?edit={$b['id']}' class='bg-blue-600 px-8 py-4 rounded-xl font-bold'>Edit</a>
                    <a href='?delete={$b['id']}' onclick='return confirm(\"Delete?\")' class='bg-red-600 px-8 py-4 rounded-xl font-bold'>Delete</a>
                  </div>
                </div>";
      }
      ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
  <script>
    const quill = new Quill('#editor', { theme: 'snow' });
    document.querySelector('form').onsubmit = () => {
      document.getElementById('content').value = quill.root.innerHTML;
    };
  </script>
<?php endif; ?>
</body>
</html>