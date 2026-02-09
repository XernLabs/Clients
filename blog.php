<?php 
 
include 'includes/header.php'; 

 
include 'includes/connection.php';

$title = str_replace('_', ' ', $_GET['title'] ?? '');
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE title = ?");
$stmt->execute([$title]);
$blog = $stmt->fetch();

if (!$blog) {
    die("<h1 class='text-center text-9xl mt-40 text-white font-bold'>Not Found</h1>");
}

$images = json_decode($blog['images']);

// Record View (one per IP)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$check = $pdo->prepare("SELECT 1 FROM blog_views WHERE blog_id = ? AND ip = ?");
$check->execute([$blog['id'], $ip]);
if (!$check->fetch()) {
    $pdo->prepare("INSERT INTO blog_views (blog_id, ip) VALUES (?, ?)")->execute([$blog['id'], $ip]);
}

$views = $pdo->query("SELECT COUNT(*) FROM blog_views WHERE blog_id = {$blog['id']}")->fetchColumn();
$likes = $pdo->query("SELECT COUNT(*) FROM blog_likes WHERE blog_id = {$blog['id']}")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
      <link rel="icon" href="<?= $image ?>" type="image/x-icon">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($blog['title']) ?> - BFive Warriors</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@700&family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>
    <!-- Favicon -->


  
  <style>
    body {
      background: linear-gradient(135deg, #ff9a9e, #fad0c4, #ff9ff3, #a29bfe, #fd79a8, #feca57);
      background-size: 700% 700%;
      animation: wave 22s ease infinite;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      position: relative;
    }
    @keyframes wave {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255, 255, 255, 0.22);
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
      border-radius: 32px;
      border: 1.5px solid rgba(255, 255, 255, 0.4);
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    .text-glow {
      text-shadow: 0 0 30px rgba(255, 255, 255, 0.95), 0 0 60px rgba(255, 105, 180, 0.7);
      font-family: 'Dancing Script', cursive;
    }

    .featured-card {
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(15px);
      border-radius: 24px;
      overflow: hidden;
      transition: all 0.5s ease;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .featured-card:hover {
      transform: translateY(-15px) scale(1.05);
      box-shadow: 0 25px 50px rgba(0,0,0,0.4);
    }

    .like-btn, .view-count {
      background: rgba(255,255,255,0.25);
      backdrop-filter: blur(10px);
      padding: 12px 20px;
      border-radius: 50px;
      font-weight: bold;
    }

    .share-float {
      position: fixed;
      bottom: 150px;
      right: 30px;
      background: rgba(255,255,255,0.35);
      backdrop-filter: blur(15px);
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 34px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
      cursor: pointer;
      z-index: 999;
      animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }

    /* Falling Petals */
    .petal {
      position: absolute;
      width: 18px;
      height: 35px;
      background: radial-gradient(circle at 30% 30%, #ffb3d9, #ff69b4);
      border-radius: 100% 0 100% 0;
      opacity: 0.9;
      pointer-events: none;
      animation: fall linear infinite;
      z-index: 0;
    }
    @keyframes fall {
      0% { transform: translateY(-100vh) rotate(0deg); opacity: 0.9; }
      100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
    }
  </style>
</head>
<body class="text-white">

  <!-- Falling Flower Petals -->
  <script>
    setInterval(() => {
      const petal = document.createElement('div');
      petal.classList.add('petal');
      petal.style.left = Math.random() * 100 + 'vw';
      petal.style.animationDuration = Math.random() * 12 + 12 + 's';
      petal.style.transform = `rotate(${Math.random() * 360}deg)`;
      document.body.appendChild(petal);
      setTimeout(() => petal.remove(), 25000);
    }, 400);
  </script>

  <div class="container mx-auto max-w-6xl px-6 py-12">

    <!-- Main Blog -->
    <div class="glass p-10 md:p-20 mb-16 text-center">
      <img src="<?= $images[0] ?>" class="w-full max-h-screen object-cover rounded-3xl shadow-2xl mb-10"/>

      <h1 class="text-6xl md:text-9xl font-bold mb-8 text-glow leading-tight">
        <?= htmlspecialchars($blog['title']) ?>
      </h1>

      <p class="text-2xl md:text-4xl opacity-90 mb-12 font-medium">
        <?= htmlspecialchars($blog['subtitle']) ?>
      </p>

      <!-- Stats -->
      <div class="flex justify-center gap-10 text-xl md:text-2xl mb-12">
        <div class="like-btn">
          <i class="fas fa-heart text-pink-400"></i> <?= $likes ?> Loves
        </div>
        <div class="view-count">
          <i class="fas fa-eye"></i> <?= $views ?> Views
        </div>
      </div>

      <div class="prose prose-invert prose-xl md:prose-2xl max-w-none leading-relaxed text-left md:text-justify text-lg md:text-xl">
        <?= $blog['content'] ?>
      </div>

      <!-- Additional Images -->
      <?php foreach(array_slice($images, 1) as $img): ?>
        <img src="<?= $img ?>" class="w-full rounded-3xl my-16 shadow-2xl border-4 border-white/20"/>
      <?php endforeach; ?>

      <!-- Share Button -->
      <div class="text-center my-20">
        <button onclick="shareNow()" class="bg-white/30 backdrop-blur-xl px-16 py-8 rounded-full text-3xl md:text-4xl font-bold hover:scale-110 transition-all shadow-2xl">
          Share This Love Story
        </button>
      </div>
    </div>

    <!-- Featured Blogs Section -->
    <h2 class="text-5xl md:text-7xl font-bold text-center mb-16 text-glow">More Beautiful Stories</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8">
      <?php
      $featured = $pdo->query("SELECT * FROM blogs WHERE id != {$blog['id']} ORDER BY RAND() LIMIT 5")->fetchAll();
      foreach($featured as $f):
        $fimg = json_decode($f['images'])[0] ?? 'https://via.placeholder.com/600';
        $furl = str_replace(' ', '_', $f['title']);
      ?>
        <a href="blog.php?title=<?= $furl ?>" class="featured-card group">
          <img src="<?= $fimg ?>" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500"/>
          <div class="p-6 text-center">
            <h3 class="text-lg md:text-xl font-bold text-glow line-clamp-2">
              <?= htmlspecialchars($f['title']) ?>
            </h3>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

  </div>

  <!-- Floating Share Button -->
  <div class="share-float" onclick="shareNow()">
    <i class="fas fa-share-alt"></i>
  </div>

  <script>
    function shareNow() {
      if (navigator.share) {
        navigator.share({
          title: "<?= addslashes($blog['title']) ?>",
          text: "<?= addslashes($blog['subtitle']) ?>",
          url: location.href
        });
      } else {
        navigator.clipboard.writeText(location.href);
        alert("Link copied to clipboard!");
      }
    }
  </script>
<!-- =====================================================================
     COPY AND PASTE THIS BLOCK BEFORE THE CLOSING </body> TAG OF YOUR SITE
     ===================================================================== -->

<!-- 1. WIDGET CSS STYLES -->
<style>
    /* Hide Google's default top banner and elements */
    .goog-te-banner-frame.skiptranslate { display: none !important; } 
    body { top: 0px !important; }
    #google_translate_element { display: none !important; }

    /* Floating Button Styles */
    .floating-translator-btn {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 999999; /* High z-index to stay on top */
        background-color: #0f172a; /* Dark Blue/Black background */
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-family: sans-serif;
        font-weight: 600;
        font-size: 14px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.2s ease;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
    }

    /* Hover Effect */
    .floating-translator-btn:hover {
        background-color: #1e293b;
        transform: translateX(-50%) translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }
    
    /* Click/Active Effect */
    .floating-translator-btn:active {
        transform: translateX(-50%) scale(0.96);
    }
</style>

<!-- 2. WIDGET HTML STRUCTURE -->
<div class="floating-translator-btn" onclick="toggleLanguage()">
    <!-- Inline SVG Icon (Globe) so no external libraries are needed -->
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="2" y1="12" x2="22" y2="12"></line>
        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
    </svg>
    
    <span>EN / HI</span>

    <!-- Hidden container required by Google Translate -->
    <div id="google_translate_element"></div>
</div>

<!-- 3. WIDGET JAVASCRIPT LOGIC -->
<script type="text/javascript">
    // Initialize Google Translate (Hidden)
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,hi', 
            autoDisplay: false
        }, 'google_translate_element');
    }

    // Custom Toggle Function
    function toggleLanguage() {
        // Find the hidden Google dropdown
        var selectElement = document.querySelector('.goog-te-combo');
        
        if (selectElement) {
            // Logic: If currently Hindi, switch to English. Otherwise, switch to Hindi.
            if (selectElement.value === 'hi') {
                selectElement.value = 'en'; 
            } else {
                selectElement.value = 'hi'; 
            }
            
            // Trigger the change event to notify Google Translate
            selectElement.dispatchEvent(new Event('change'));
        }
    }
</script>

<!-- 4. GOOGLE TRANSLATE API SCRIPT -->
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>
<?php
include 'includes/footer.php'; 
?>