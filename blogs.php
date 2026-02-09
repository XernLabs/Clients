<?php include 'includes/header.php'; ?>
 <?php include 'includes/connection.php'; ?>

<?php
// Auto-create missing tables (run once automatically)
try {
    $pdo->query("SELECT 1 FROM blog_views LIMIT 1");
} catch (Exception $e) {
    $pdo->exec("CREATE TABLE blog_views (
        id INT AUTO_INCREMENT PRIMARY KEY,
        blog_id INT,
        ip VARCHAR(45),
        viewed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_view (blog_id, ip)
    )");
}

try {
    $pdo->query("SELECT 1 FROM blog_likes LIMIT 1");
} catch (Exception $e) {
    $pdo->exec("CREATE TABLE blog_likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        blog_id INT,
        ip VARCHAR(45),
        liked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_like (blog_id, ip)
    )");
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
 
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
  <style>
    body {
      background: linear-gradient(135deg, #ff9a9e, #fad0c4, #ff9ff3, #a29bfe, #fd79a8);
      background-size: 600% 600%;
      animation: wave 20s ease infinite;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      position: relative;
    }
    @keyframes wave { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
    .glass-card {
      background: rgba(255,255,255,0.18);
      backdrop-filter: blur(20px);
      border-radius: 28px;
      border: 1px solid rgba(255,255,255,0.3);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      transition: all 0.5s cubic-bezier(0.25,0.8,0.25,1);
      overflow: hidden;
    }
    .glass-card:hover { transform: translateY(-20px) scale(1.03); box-shadow: 0 30px 60px rgba(0,0,0,0.3); }
    .blog-img { height: 300px; object-fit: cover; border-radius: 24px; transition: 0.6s; }
    .text-glow { text-shadow: 0 0 20px rgba(255,255,255,0.9); font-family: 'Playfair Display', serif; }
    .heart-btn, .view-btn {
      background: rgba(255,255,255,0.25);
      backdrop-filter: blur(10px);
      width: 50px; height: 50px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px; cursor: pointer; transition: all 0.3s;
    }
    .heart-btn.liked { color: #ff006e; animation: heartbeat 0.6s; }
    @keyframes heartbeat { 0%,100%{transform:scale(1)} 50%{transform:scale(1.5)} }
    .petal {
      position: absolute; width: 20px; height: 40px;
      background: radial-gradient(circle, #ff69b4, #ff1493);
      border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
      opacity: 0.8; animation: fall linear infinite; pointer-events: none; z-index: 0;
    }
    @keyframes fall {
      0% { transform: translateY(-100vh) rotate(0deg); opacity: 0.8; }
      100% { transform: translateY(120vh) rotate(360deg); opacity: 0; }
    }
  </style>
</head>
<body class="text-white relative">

  <!-- Falling Petals -->
  <script>
    setInterval(() => {
      const p = document.createElement('div');
      p.className = 'petal';
      p.style.left = Math.random() * 100 + 'vw';
      p.style.animationDuration = Math.random() * 10 + 10 + 's';
      document.body.appendChild(p);
      setTimeout(() => p.remove(), 20000);
    }, 300);
  </script>

  <header class="text-center py-16">
    <h1 class="text-6xl md:text-9xl font-bold text-glow" style="font-family: 'Dancing Script', cursive;">
      BFive Warriors
    </h1>
    <p class="text-2xl mt-4 opacity-90">Where Every Moment Becomes a Memory</p>
  </header>

  <div class="container mx-auto px-6 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-20">
      <?php
      $stmt = $pdo->query("SELECT b.*, 
        COALESCE(v.views, 0) as views,
        COALESCE(l.likes, 0) as likes
        FROM blogs b
        LEFT JOIN (SELECT blog_id, COUNT(*) as views FROM blog_views GROUP BY blog_id) v ON b.id = v.blog_id
        LEFT JOIN (SELECT blog_id, COUNT(*) as likes FROM blog_likes GROUP BY blog_id) l ON b.id = l.blog_id
        ORDER BY b.created_at DESC");

      while ($b = $stmt->fetch()) {
          $title_url = str_replace(' ', '_', $b['title']);
          $img = json_decode($b['images'])[0] ?? 'https://via.placeholder.com/800x600/FF69B4/ffffff?text=Love';
          $views = $b['views'] ?? 0;
          $likes = $b['likes'] ?? 0;

          echo "<div class='glass-card group'>
                 <a href='blog.php?title=$title_url' class='text-pink-300 font-bold text-xl'> <img src='$img' class='w-full blog-img group-hover:scale-110'/></a>
                  <div class='p-8'>
                    <h3 class='text-3xl font-bold mb-3 text-glow'>{$b['title']}</h3>
                    <p class='text-lg opacity-90 mb-4'>{$b['subtitle']}</p>
                    <p class='line-clamp-3 opacity-80 mb-6'>{$b['excerpt']}</p>
                    
                    <div class='flex justify-between items-center'>
                      <div class='flex gap-4'>
                        <div class='heart-btn' onclick='likeBlog({$b['id']}, this)'>
                          <i class='fas fa-heart'></i> <span class='text-sm ml-1'>$likes</span>
                        </div>
                        <div class='view-btn'>
                          <i class='fas fa-eye'></i> <span class='text-sm ml-1'>$views</span>
                        </div>
                      </div>
                      <a href='blog.php?title=$title_url' class='text-pink-300 font-bold text-xl'>Read More →</a>
                    </div>
                  </div>
                </div>";
      }
      ?>
    </div>

    <!-- Featured Blogs -->
    <h2 class="text-6xl font-bold text-center mb-12 text-glow">Featured Stories</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
      <?php
      $featured = $pdo->query("SELECT * FROM blogs ORDER BY RAND() LIMIT 3")->fetchAll();
      foreach($featured as $f) {
          $img = json_decode($f['images'])[0];
          $title_url = str_replace(' ', '_', $f['title']);
          echo "<a href='blog.php?title=$title_url' class='glass-card overflow-hidden'>
                  <img src='$img' class='w-full h-64 object-cover'/>
                  <div class='p-6 text-center'>
                    <h4 class='text-2xl font-bold text-glow'>{$f['title']}</h4>
                  </div>
                </a>";
      }
      ?>
    </div>
  </div>

  <div class="fixed bottom-8 right-8 bg-white/30 backdrop-blur-xl w-16 h-16 rounded-full flex items-center justify-center text-3xl shadow-2xl cursor-pointer z-50" onclick="navigator.share?.({url:location.href})">
    <i class="fas fa-share-alt"></i>
  </div>

  <script>
    function likeBlog(id, el) {
      fetch('like.php?id=' + id);
      const span = el.querySelector('span');
      let count = parseInt(span.textContent);
      span.textContent = count + 1;
      el.classList.add('liked');
    }
  </script>
</body>
</html>
<?php include 'includes/footer.php'; ?>