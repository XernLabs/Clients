<?php include 'includes/header.php'; ?>

<?php
$gallery_categories = [
    'all' => 'All Events',
    'weddings' => 'Destination Weddings',
    'corporate' => 'Corporate Events',
    'galas' => 'Luxury Galas',
    'birthdays' => 'Celebrations'
];
  ?>
 

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spectrum Wave Media Gallery</title>
    
    <!-- Bootstrap 5 CSS -->

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        /* --- SCOPED CSS to #sg-wrapper to prevent global conflicts --- */
        
        #sg-wrapper {
            /* Local Variables for this component only */
            --glass-bg: rgba(251, 197, 255, 1);
            --glass-border: rgba(255, 190, 253, 0.8);
            --glass-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            --primary-accent: #00d2ff;
            
            /* Reset fonts & layout within this container */
            font-family: 'Poppins', sans-serif;
            color: black;
            background-color: #ffd1f9ff;
            position: relative; /* Contain absolute children */
            overflow: hidden; /* Keep background inside */
            min-height: 100vh; /* Occupy full height of its section */
            width: 100%;
        }

        /* --- 2. SPECTRUM WAVE BACKGROUND (Scoped) --- */
        /* Changed to absolute to stay inside the gallery container */
        #sg-wrapper .wave-bg {
            position: absolute; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0; /* Behind content */
            background: linear-gradient(300deg, #ff00c8,#ffffff,#ffffff);
            background-size: 240% 240%;
            animation: gradientAnimation 18s ease infinite;
        }

        /* Overlay to darken slightly */
        #sg-wrapper .wave-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(251, 197, 234, 1);
            backdrop-filter: blur(2px);
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Wave SVG at bottom */
        #sg-wrapper .wave-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 0;
            opacity: 0.4;
        }

        #sg-wrapper .wave-bottom svg {
            position: relative;
            display: block;
            width: calc(150% + 1.3px);
            height: 150px;
            animation: moveWave 20s linear infinite;
        }

        @keyframes moveWave {
            0% { transform: translateX(0); }
            50% { transform: translateX(-25%); }
            100% { transform: translateX(0); }
        }

        #sg-wrapper .wave-bottom .shape-fill {
            fill: #FFFFFF;
        }

        /* --- 3. UI COMPONENTS (Scoped) --- */
        
        #sg-wrapper .gallery-content {
            position: relative;
            z-index: 1; /* Above background */
        }

        /* Header */
        #sg-wrapper .gallery-header {
            padding: 4rem 1rem 2rem;
            text-align: center;
        }
        
        #sg-wrapper .gallery-title {
            font-weight: 800;
            font-size: 3.5rem;
            background: -webkit-linear-gradient(45deg, #fff, #00d2ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0px 0px 20px rgba(0, 210, 255, 0.5);
            margin-bottom: 0.5rem;
        }

        /* Filter Buttons */
        #sg-wrapper .btn-glass {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            color: black;
            padding: 10px 25px;
            border-radius: 50px;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
            margin: 0 5px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        #sg-wrapper .btn-glass:hover, 
        #sg-wrapper .btn-glass.active {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 0 15px var(--primary-accent);
            border-color: var(--primary-accent);
            color: black;
        }

        /* --- 4. GALLERY GRID (Scoped) --- */
        #sg-wrapper .gallery-container {
            padding-bottom: 5rem;
        }

        #sg-wrapper .gallery-item {
            opacity: 0;
            animation: fadeIn 0.6s ease-out forwards;
        }

        #sg-wrapper .card-custom {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            aspect-ratio: 1 / 1; /* Perfect squares */
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        #sg-wrapper .card-custom:hover {
            transform: scale(1.03) rotate(1deg);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(255, 255, 255, 0.4);
            z-index: 10;
        }

        #sg-wrapper .media-content {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        #sg-wrapper .card-custom:hover .media-content {
            transform: scale(1.1);
        }

        /* Type Badge */
        #sg-wrapper .media-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            color: black;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            z-index: 2;
        }

        /* Play Icon Overlay */
        #sg-wrapper .play-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.3);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 3;
        }

        #sg-wrapper .card-custom:hover .play-overlay {
            opacity: 1;
        }

        #sg-wrapper .play-icon {
            font-size: 3rem;
            color: black;
            filter: drop-shadow(0 2px 10px rgba(0,0,0,0.5));
        }

        /* --- 5. LIGHTBOX (Scoped) --- */
        /* Lightbox needs to be fixed to viewport, so it overlays everything */
        #sg-wrapper #lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(15px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease; /* Fade transition for bg */
        }

        #sg-wrapper #lightbox.active {
            opacity: 1;
            pointer-events: all;
        }

        /* ZOOM EFFECT LOGIC */
        #sg-wrapper .lightbox-content-wrapper {
            position: relative;
            max-width: 90vw;
            max-height: 85vh;
            width: auto;
            height: auto;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 50px rgba(0, 210, 255, 0.2);
            
            /* Start state: Small and transparent */
            transform: scale(0.5); 
            opacity: 0;
            /* Smooth spring-like transition */
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* End State: Normal size and opaque */
        #sg-wrapper #lightbox.active .lightbox-content-wrapper {
            transform: scale(1);
            opacity: 1;
        }

        #sg-wrapper .lightbox-media {
            max-width: 100%;
            max-height: 85vh;
            display: block;
        }

        /* Lightbox Controls */
        #sg-wrapper .lb-btn {
            position: absolute;
            background: rgba(255,255,255,0.1);
            color: black;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 10000;
        }

        #sg-wrapper .lb-btn:hover {
            background: black;
            color: black;
            transform: scale(1.1);
        }

        #sg-wrapper .lb-close { top: 20px; right: 20px; background: rgba(200, 0, 0, 0.6); }
        #sg-wrapper .lb-prev { left: 20px; top: 50%; transform: translateY(-50%); }
        #sg-wrapper .lb-next { right: 20px; top: 50%; transform: translateY(-50%); }

        #sg-wrapper .lb-title {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255,255,255,0.8);
            font-size: 1rem;
            text-align: center;
            background: rgba(0,0,0,0.5);
            padding: 5px 15px;
            border-radius: 20px;
        }

        /* --- 6. UTILS --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        #sg-wrapper .loader {
            border: 3px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            border-top: 3px solid var(--primary-accent);
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 50px auto;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    </style>
</head>
<body style="margin-top:-100px;">
        <!-- Petal Animation Container -->
    <div class="petals-container" id="petals-container"></div>
    <br>
    <!-- 
        WRAPPER ID: sg-wrapper
        This ensures all styles are contained within this div and won't break your site.
    -->
    <div id="sg-wrapper" style="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        
        <!-- Background Animation (Scoped to wrapper) -->
        <div class="wave-bg"></div>
        <div class="wave-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>

        <div class="container-fluid gallery-content">
            <!-- Header Section -->
            <header class="gallery-header">
                <h1 class="gallery-title">Gallery</h1>
                <p class="text-light opacity-75 mb-4">An immersive collection of moments</p>
                
                <!-- Filters -->
                <div class="d-flex justify-content-center flex-wrap gap-2" id="filter-container">
                    <button class="btn btn-glass active" onclick="filterGallery('all')">All Media</button>
                    <button class="btn btn-glass" onclick="filterGallery('video')"><i class="fas fa-video me-2"></i>Videos</button>
                    <button class="btn btn-glass" onclick="filterGallery('image')"><i class="fas fa-image me-2"></i>Images</button>
                </div>
            </header>

            <!-- Gallery Grid -->
            <div class="container gallery-container">
                <div class="row g-4" id="gallery-grid">
                    <!-- Content injected via JS -->
                    <div class="col-12 text-center">
                        <div class="loader"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div id="lightbox">
            <button class="lb-btn lb-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
            <button class="lb-btn lb-prev" onclick="changeMedia(-1)"><i class="fas fa-chevron-left"></i></button>
            <button class="lb-btn lb-next" onclick="changeMedia(1)"><i class="fas fa-chevron-right"></i></button>
            
            <div class="lightbox-content-wrapper">
                <!-- Media injected here -->
                <img id="lb-img" class="lightbox-media" style="display:none;" src="" alt="">
                <video id="lb-vid" class="lightbox-media" style="display:none;" controls autoplay>
                    <source src="" type="video/mp4">
                </video>
            </div>
            <div class="lb-title" id="lb-caption">Filename</div>
        </div>

    </div> <!-- End sg-wrapper -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // --- 1. DATA CONFIGURATION ---
        // Manually constructing array based on user provided list
        const rawAssets = [
            // Videos
            { type: 'video', src: 'assets/videos/video1.mp4' },
            { type: 'video', src: 'assets/videos/video2.mp4' },
            { type: 'video', src: 'assets/videos/video3.mp4' },
            { type: 'video', src: 'assets/videos/video4.mp4' },
            { type: 'video', src: 'assets/videos/video5.mp4' },
            { type: 'video', src: 'assets/videos/video6.mp4' },
            { type: 'video', src: 'assets/videos/video7.mp4' },
            { type: 'video', src: 'assets/videos/video8.mp4' },
            { type: 'image', src: 'assets/images/gallery/decoration1.jpg' },
            { type: 'image', src: 'assets/images/gallery/decoration2.png' },
            { type: 'image', src: 'assets/images/gallery/decoration3.png' },
            { type: 'image', src: 'assets/images/gallery/image1.png' },
            { type: 'image', src: 'assets/images/gallery/image2.png' },
           
            { type: 'image', src: 'assets/images/gallery/image6.png' },
            { type: 'image', src: 'assets/images/gallery/image7.png' },
            { type: 'image', src: 'assets/images/gallery/image8.png' },
            { type: 'video', src: 'assets/videos/video9.mp4' },
       
            { type: 'video', src: 'assets/videos/video11.mp4' },
            { type: 'video', src: 'assets/videos/video12.mp4' },
            { type: 'image', src: 'assets/images/gallery/image14.png' },
            { type: 'image', src: 'assets/images/gallery/image15.png' },
            { type: 'image', src: 'assets/images/gallery/image16.png' },
            { type: 'image', src: 'assets/images/gallery/image18.png' },
            { type: 'image', src: 'assets/images/gallery/image19.png' },
            { type: 'image', src: 'assets/images/gallery/image20.png' },
            { type: 'image', src: 'assets/images/gallery/image21.png' },
            { type: 'image', src: 'assets/images/gallery/wedding1.png' },
            { type: 'image', src: 'assets/images/gallery/wedding2.jpg' },
            { type: 'video', src: 'assets/videos/video13.mp4' },
            { type: 'video', src: 'assets/videos/video21.mp4' },
            { type: 'video', src: 'assets/videos/video22.mp4' },
            { type: 'video', src: 'assets/videos/video24.mp4' },
            { type: 'video', src: 'assets/videos/video25.mp4' },
            { type: 'video', src: 'assets/videos/video26.mp4' },
            // Images

            { type: 'image', src: 'assets/images/gallery/image9.jpg' },
            { type: 'image', src: 'assets/images/gallery/image10.png' },
            { type: 'image', src: 'assets/images/gallery/image11.png' },
            { type: 'image', src: 'assets/images/gallery/image12.png' },

            { type: 'image', src: 'assets/images/gallery/wedding3.jpeg' },
            { type: 'image', src: 'assets/images/gallery/wedding4.jpeg' }
        ];

        // Process assets to add ID and clean names
        const galleryData = rawAssets.map((item, index) => {
            const filename = item.src.split('/').pop();
            return {
                id: index,
                ...item,
                name: filename
            };
        });

        // Current view state
        let currentFilter = 'all';
        let filteredData = [];
        let currentLightboxIndex = 0;

        // DOM Elements
        const galleryGrid = document.getElementById('gallery-grid');
        const filterBtns = document.querySelectorAll('.btn-glass');

        // --- 2. RENDER FUNCTIONS ---
        
        // Helper: Create Fallback Image URL if local file is missing
        function getFallbackUrl(type, text) {
            const color = type === 'video' ? 'ef4444' : '10b981';
            return `https://placehold.co/600x600/${color}/ffffff?text=${encodeURIComponent(text)}`;
        }

        function renderGallery() {
            galleryGrid.innerHTML = '';
            
            filteredData = galleryData.filter(item => {
                return currentFilter === 'all' ? true : item.type === currentFilter;
            });

            if (filteredData.length === 0) {
                galleryGrid.innerHTML = '<div class="col-12 text-center text-black-50 py-5">No media found for this category.</div>';
                return;
            }

            filteredData.forEach((item, displayIndex) => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3 gallery-item';
                col.style.animationDelay = `${displayIndex * 0.05}s`;

                // Logic to display thumbnail. 
                // For video, we try to use the video file as source (some browsers load first frame) 
                // or just a placeholder if it fails.
                
                const isVideo = item.type === 'video';
                const badgeIcon = isVideo ? '<i class="fas fa-video"></i>' : '<i class="fas fa-image"></i>';
                const badgeClass = isVideo ? 'bg-danger' : 'bg-primary';
                
                // HTML Structure for Card
                col.innerHTML = `
                    <div class="card-custom" onclick="openLightbox(${item.id})">
                        <div class="media-badge">
                            ${badgeIcon}
                        </div>
                        ${isVideo ? `
                            <div class="play-overlay">
                                <i class="fas fa-play-circle play-icon"></i>
                            </div>
                            <video class="media-content" muted loop onmouseover="this.play()" onmouseout="this.pause();this.currentTime=0;">
                                <source src="${item.src}" type="video/mp4">
                            </video>
                        ` : `
                            <img src="${item.src}" class="media-content" alt="${item.name}" loading="lazy">
                        `}
                    </div>
                `;

                // Add error handling to replace broken local links with placeholders
                const mediaEl = col.querySelector(isVideo ? 'video' : 'img');
                mediaEl.onerror = function() {
                    // Switch to fallback image
                    const fallback = document.createElement('img');
                    fallback.src = getFallbackUrl(item.type, item.name + ' (Missing)');
                    fallback.className = 'media-content';
                    this.parentNode.replaceChild(fallback, this);
                };
                
                // For video tags, onerror on the source tag is tricky, listen to error on video el
                if(isVideo) {
                    const source = mediaEl.querySelector('source');
                    source.onerror = function() {
                         const fallback = document.createElement('img');
                        fallback.src = getFallbackUrl(item.type, item.name + ' (Missing)');
                        fallback.className = 'media-content';
                        mediaEl.parentNode.replaceChild(fallback, mediaEl);
                    }
                }

                galleryGrid.appendChild(col);
            });
        }

        // --- 3. FILTER LOGIC ---
        function filterGallery(type) {
            currentFilter = type;
            
            // Update buttons UI
            filterBtns.forEach(btn => btn.classList.remove('active'));
            event.target.closest('button').classList.add('active'); // Robust selection
            
            renderGallery();
        }

        // --- 4. LIGHTBOX LOGIC ---
        const lightbox = document.getElementById('lightbox');
        const lbImg = document.getElementById('lb-img');
        const lbVid = document.getElementById('lb-vid');
        const lbCaption = document.getElementById('lb-caption');

        function openLightbox(originalId) {
            // Find index in current filtered set that matches the global ID
            const indexInFiltered = filteredData.findIndex(item => item.id === originalId);
            if (indexInFiltered === -1) return; // Should not happen
            
            currentLightboxIndex = indexInFiltered;
            updateLightboxContent();
            
            // Allow display:flex to take effect before adding 'active' for transition
            // But since it's fixed with opacity transition, we just add class
            requestAnimationFrame(() => {
                lightbox.classList.add('active');
            });
            
            document.body.style.overflow = 'hidden'; // Stop background scroll
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            lbVid.pause();
            document.body.style.overflow = '';
        }

        function changeMedia(direction) {
            currentLightboxIndex += direction;
            
            // Loop functionality
            if (currentLightboxIndex < 0) currentLightboxIndex = filteredData.length - 1;
            if (currentLightboxIndex >= filteredData.length) currentLightboxIndex = 0;
            
            updateLightboxContent();
        }

        function updateLightboxContent() {
            const item = filteredData[currentLightboxIndex];
            
            // Reset
            lbImg.style.display = 'none';
            lbVid.style.display = 'none';
            lbVid.pause();

            lbCaption.textContent = item.name;

            if (item.type === 'video') {
                lbVid.style.display = 'block';
                lbVid.src = item.src;
                // Try to play
                const playPromise = lbVid.play();
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.log("Auto-play prevented");
                    });
                }
                
                // Error handling for lightbox video
                lbVid.onerror = function() {
                    lbVid.style.display = 'none';
                    lbImg.style.display = 'block';
                    lbImg.src = getFallbackUrl('video', 'Video File Not Found');
                };

            } else {
                lbImg.style.display = 'block';
                lbImg.src = item.src;
                
                // Error handling for lightbox image
                lbImg.onerror = function() {
                    this.src = getFallbackUrl('image', 'Image File Not Found');
                };
            }
        }

        // --- 5. EVENT LISTENERS ---
        
        // Close on clicking background
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        // Keyboard Navigation
        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('active')) return;
            
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') changeMedia(-1);
            if (e.key === 'ArrowRight') changeMedia(1);
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            // Simulate slight delay for loading effect
            setTimeout(renderGallery, 500);
        });

    </script>


 <script>
        // This script scopes Bootstrap CSS to only #sg-wrapper
        document.addEventListener('DOMContentLoaded', function() {
            // Get all style elements
            const styles = document.querySelectorAll('style, link[rel="stylesheet"]');
            
            // Process each style element
            styles.forEach(style => {
                if (style.sheet && style.href && style.href.includes('bootstrap')) {
                    try {
                        const rules = style.sheet.cssRules || style.sheet.rules;
                        const newStyle = document.createElement('style');
                        
                        // Add all Bootstrap rules scoped to #sg-wrapper
                        for (let i = 0; i < rules.length; i++) {
                            let ruleText = rules[i].cssText;
                            
                            // Skip @font-face and @keyframes rules
                            if (ruleText.includes('@font-face') || ruleText.includes('@keyframes')) {
                                newStyle.textContent += ruleText + '\n';
                                continue;
                            }
                            
                            // Scope regular rules to #sg-wrapper
                            if (ruleText.includes('{')) {
                                ruleText = ruleText.replace(/([^{]+\{)/g, '#sg-wrapper $1');
                            }
                            
                            newStyle.textContent += ruleText + '\n';
                        }
                        
                        document.head.appendChild(newStyle);
                        
                        // Remove original Bootstrap stylesheet
                        style.remove();
                        
                    } catch (e) {
                        console.log('Using alternative method...');
                        // Fallback: Load Bootstrap and scope it
                        fetch('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css')
                            .then(response => response.text())
                            .then(css => {
                                const scopedCSS = css.replace(/([^{]+\{)/g, '#sg-wrapper $1');
                                const styleEl = document.createElement('style');
                                styleEl.textContent = scopedCSS;
                                document.head.appendChild(styleEl);
                                
                                // Remove original Bootstrap
                                style.remove();
                            });
                    }
                }
            });
        });
    </script>
</body>
</html>

<?php include 'includes/footer.php'; ?>