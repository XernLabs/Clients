<?php
// Assume connection is successful, $pdo is available.
// If testing locally without DB, comment out the include and the try/catch block.
include 'includes/connection.php';

// --- 1. PREPARE VIDEOS ---

// A. Get Static Videos
$staticFiles = glob("media/*.{mp4,webm,mov}", GLOB_BRACE);
$playlist = [];

// Base URL for sharing
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'] . strtok($_SERVER["REQUEST_URI"], '?');

// Add Static Videos to Playlist
foreach ($staticFiles as $file) {
    $filename = basename($file);
    // CHANGE: Get filename without extension for cleaner ID
    $id = pathinfo($filename, PATHINFO_FILENAME);
    
    $playlist[] = [
        'type' => 'static',
        'id' => $id, // ID is now just the name (e.g., "reel_123") without .mp4
        'src' => $file, // Source remains the full path so video plays correctly
        'share_link' => $baseUrl . "?v=" . urlencode($id)
    ];
}

// B. Get Database Videos
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT id, file_path FROM videos WHERE type='uploaded' ORDER BY id DESC");
        $dbVideos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($dbVideos as $video) {
            $playlist[] = [
                'type' => 'db',
                'id' => $video['id'],
                'src' => $video['file_path'],
                'share_link' => $baseUrl . "?v=" . $video['id']
            ];
        }
    } catch (PDOException $e) {
        error_log("Database error fetching videos: " . $e->getMessage());
    }
}

// --- 2. HANDLE DEEP LINKING (Reorder Playlist) ---
// If ?v=ID is in the URL, move that video to the top of the list
if (isset($_GET['v']) && !empty($_GET['v'])) {
    $requestedId = $_GET['v'];
    $foundIndex = -1;

    // Search for the video
    foreach ($playlist as $index => $item) {
        // Loose comparison (==) allows matching string "5" with int 5
        // This will now match ?v=reel_123 with ID "reel_123" correctly
        if ($item['id'] == $requestedId) {
            $foundIndex = $index;
            break;
        }
    }

    // If found and not already at the top
    if ($foundIndex > 0) {
        $targetVideo = $playlist[$foundIndex];
        unset($playlist[$foundIndex]); // Remove from current spot
        array_unshift($playlist, $targetVideo); // Add to the beginning
        $playlist = array_values($playlist); // Re-index array
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- viewport-fit=cover ensures it uses the whole screen including notch areas on iPhone -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>BFiveWarriors Reels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/shorts_style.css?v=12"> 

    <meta name="description" content="Bfivewarriors offers premium hospitality and Events services. Event planning, travel coordination, and seamless experiences tailored to your needs.">
    <meta name="keywords" content="hospitality, Events, event planning, warriors, travel, events, Bfivewarriors">
    <meta name="author" content="Bfivewarriors">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://bfivewarriors.com/">
    <meta property="og:title" content="Bfivewarriors | Hospitality & Events Warriors">
    <meta property="og:description" content="Premium hospitality and Events services for seamless events and travel experiences.">
    <meta property="og:image" content="https://bfivewarriors.com/assets/images/logo.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://bfivewarriors.com/">
    <meta property="twitter:title" content="Bfivewarriors | Hospitality & Events Warriors">
    <meta property="twitter:description" content="Premium hospitality and Events services for seamless events and travel experiences.">
    <meta property="twitter:image" content="https://bfivewarriors.com/assets/images/logo.png">
    
    <!-- Favicon -->
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">

    
    <style>
        /* --- General Loader and Button Styles --- */
        .loader{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:90px;height:90px;z-index:10;opacity:0;transition:opacity .3s;}
        .loader.active{opacity:1;}
        .loader img{width:60px;height:60px;border-radius:50%;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);}
        .spinner{width:100%;height:100%;border:5px solid transparent;border-top:5px solid #ff006e;border-right:5px solid #8338ec;border-bottom:5px solid #3a86ff;border-left:5px solid #06ffa5;border-radius:50%;animation:spin 1.4s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg);}}

        .action-btn{width:56px;height:56px;border-radius:50%;backdrop-filter:blur(10px);border:none;color:white;font-size:24px;box-shadow:0 5px 20px rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center; cursor: pointer;}
        .share-btn{margin-top:-250px;background:linear-gradient(45deg,#8338ec,#ff006e);}
        
        /* Positioned for no overlap with bottom floating buttons */
        .like-btn{position:absolute;left:15px;bottom:140px;width:56px;height:56px;background:rgba(255,255,255,0.15);backdrop-filter:blur(10px);border:none;border-radius:50%;color:white;font-size:28px;z-index:100;display:flex;align-items:center;justify-content:center; cursor: pointer;}
        .play-pause-btn { position: absolute; right: 15px; bottom: 140px; width: 56px; height: 56px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border: none; border-radius: 50%; color: white; font-size: 24px; z-index: 100; display: flex; align-items: center; justify-content: center; opacity: 0.8; transition: opacity 0.3s; cursor: pointer; }
        
        .like-btn.liked{color:#ff006e;animation:heartBeat .6s;}
        @keyframes heartBeat{0%,100%{transform:scale(1)}50%{transform:scale(1.4)}}

        /* --- CRITICAL: REEL FIT & SWITCHING CSS --- */
        body { 
            margin: 0; 
            padding: 0; 
            overflow: hidden; 
            background-color: #000;
            width: 100vw;
            /* Use dvh (Dynamic Viewport Height) for mobile browsers to ignore address bars */
            height: 100dvh; 
        }
        
        #reels-container { 
            width: 100%; 
            height: 100%; 
            /* Ensure container takes exact height of viewport */
            height: 100dvh; 
            position: relative; 
            touch-action: pan-y; 
        }
        
        .reel { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            opacity: 0; 
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94), opacity 0.4s ease; 
            transform: translateY(100%); 
            overflow: hidden; 
            background: #000;
        }
        
        .reel.active { opacity: 1; transform: translateY(0); z-index: 10; }
        .reel.prev { transform: translateY(-100%); z-index: 9; opacity: 0; }
        .reel.next { transform: translateY(100%); z-index: 9; opacity: 0; }
        
        /* FIX: Ensure video covers the entire screen perfectly */
        .reel video { 
            width: 100%; 
            height: 100%; 
            /* 'cover' fills the screen. 'contain' would leave black bars. */
            object-fit: cover; 
            object-position: center;
            display: block;
        }

        /* Floating Logo */
        .floating-logo {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            width: 60px; /* Adjust size as needed */
            height: auto;
        }

        /* --- New Modal/Floating Button Styles --- */
        @keyframes pulse-attention {
            0%, 100% { transform: scale(1); box-shadow: 0 5px 15px rgba(0,0,0,0.4); }
            50% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(59, 130, 246, 0.4); }
        }

        #lead-modal, #thank-you-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1001;
            display: none; 
            align-items: center;
            justify-content: center;
            opacity: 0; 
            transition: opacity 0.3s ease;
        }

        #modal-content-card {
            position: relative;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            color: white;
            background-color: rgba(255, 255, 255, 0.1); 
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            max-height: 95vh;
            overflow-y: auto;
        }

        #lead-modal input, #lead-modal select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background-color: rgba(255, 255, 255, 0.9);
            color: #333;
            box-sizing: border-box;
            margin-top: 4px;
        }
        #lead-modal button[type="submit"] {
            width: 100%;
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
            padding: 12px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
        }
        #lead-modal button[type="submit"]:hover {
            background-color: #2563eb;
            transform: scale(1.02);
        }
    </style>
</head>
<body>

    <a href="index.php"><img src="logo.png" class="floating-logo" alt="Logo"></a>

    <div class="action-buttons">
        <button class="action-btn share-btn" onclick="shareThisReel()">
            <i class="fas fa-share-alt"></i>
        </button>
    </div>

    <button class="like-btn" id="likeBtn" onclick="toggleLike()">
        <i class="fas fa-heart"></i> <span id="likeCount">0</span>
    </button>

    <button class="play-pause-btn" id="playPauseBtn" onclick="togglePlayPause()">
        <i class="fas fa-pause" id="playPauseIcon"></i>
    </button>

    <div id="reels-container">
        <?php
        // Loop through the consolidated playlist
        if (!empty($playlist)) {
            foreach($playlist as $item) {
                $videoUrl = htmlspecialchars($item['src']);
                $shareUrl = htmlspecialchars($item['share_link']);
                
                echo '<div class="reel">
                          <video src="'.$videoUrl.'" playsinline loop preload="auto" muted></video>
                          <div class="loader"><div class="spinner"></div><img src="logo.png"></div>
                          <div class="seek-bar"><div class="progress"></div></div>
                          <!-- data-url now contains the specific ID link -->
                          <div class="video-data" data-url="'.$shareUrl.'"></div>
                      </div>';
            }
        } else {
            // Fallback if no videos found
            echo '<div style="color:white; text-align:center; padding-top:50%;">No videos found.</div>';
        }
        ?>
    </div>
    
    <div id="whatsapp-btn" data-source="whatsapp" 
        style="position: fixed; bottom: 10px; left: 10px; z-index: 1000; cursor: pointer; width: 64px; height: 64px; 
               display: flex; align-items: center; justify-content: center; border-radius: 50%; 
               background: #25D366; box-shadow: 0 4px 6px rgba(147, 32, 32, 0.4), 0 0 10px rgba(37, 211, 102, 0.5); 
               transition: all 0.3s ease;" 
        title="Chat on WhatsApp">
        <i class="fab fa-whatsapp" style="font-size: 32px; color: white;"></i>
    </div>

    <div id="schedule-btn" data-source="schedule" 
        style="position: fixed; bottom: 10px; right: 10px; z-index: 1000; cursor: pointer; width: 64px; height: 64px; 
               display: flex; align-items: center; justify-content: center; border-radius: 50%; 
               background: #3b82f6; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4), 0 0 10px rgba(59, 130, 246, 0.5);
               transition: all 0.3s ease;" 
        title="Request a Consultation">
        <i class="fas fa-calendar-check" style="font-size: 32px; color: white;"></i>
    </div>

    <!-- Modal Form -->
    <div id="lead-modal" onclick="if (event.target === this) closeModal()">
        <div id="modal-content-card">
            
            <button onclick="closeModal()" style="position: absolute; top: 16px; right: 16px; color: white; border: none; background: transparent; cursor: pointer;">
                <i class="fas fa-times" style="font-size: 24px;"></i>
            </button>

            <h2 style="font-size: 28px; font-weight: bold; margin-bottom: 8px; color: white;">Event Scheduling Query</h2>
            <p style="margin-bottom: 24px; color: #ccc;">Tell us about your event and we'll get back to you immediately.</p>

            <form id="lead-form" method="POST" action="submit_query.php">
                <input type="hidden" id="form-source" name="source" value="schedule">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label for="name" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Your Name <span style="color: #f87171;">*</span></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div>
                        <label for="phone-number" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Phone Number <span style="color: #f87171;">*</span></label>
                        <input type="tel" id="phone-number" name="phoneNumber" pattern="[0-9]{10,15}" title="Phone number must be between 10 and 15 digits." required>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="event-type" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Type of Event <span style="color: #f87171;">*</span></label>
                    <select id="event-type" name="eventType" required>
                        <option value="" disabled selected>Select an Event Type</option>
                        <option value="Corporate">Corporate</option>
                        <option value="Wedding">Wedding</option>
                        <option value="Birthday">Birthday</option>
                        <option value="Events">Events/Supply Chain Event</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label for="event-date" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Date of Event <span style="color: #f87171;">*</span></label>
                        <input type="date" id="event-date" name="eventDate" required>
                    </div>
                    
                    <div>
                        <label for="location" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Event Location <span style="color: #f87171;">*</span></label>
                        <div style="display: flex; gap: 8px;">
                            <input type="text" id="location" name="location" placeholder="City/State or address" required>
                            <button type="button" id="fetch-location-btn" title="Fetch current GPS location"
                                    style="flex-shrink: 0; background-color: #f59e0b; color: #333; font-weight: bold; padding: 8px; border-radius: 8px; border: none; cursor: pointer;">
                                <i class="fas fa-location-dot" style="font-size: 18px;"></i>
                            </button>
                        </div>
                        <p id="location-status" style="font-size: 12px; margin-top: 4px; font-style: italic; color: #aaa; min-height: 18px;"></p>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label for="budget" style="display: block; font-size: 14px; font-weight: 600; color: white; margin-bottom: 4px;">Estimated Budget <span style="color: #f87171;">*</span></label>
                    <input type="text" id="budget" name="budget" placeholder="e.g., 5,00,000 INR" required>
                </div>

                <button type="submit" id="submit-btn">
                    Submit Query
                </button>
            </form>
        </div>
    </div>

    <div id="thank-you-popup">
        <div style="width: 90%; max-width: 400px; padding: 30px; text-align: center; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5); color: white; background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
            <i class="fas fa-check-circle" style="font-size: 64px; color: #4ade80; margin-bottom: 16px;"></i>
            <h2 style="font-size: 28px; font-weight: bold; margin-bottom: 8px; color: white;">Thank You!</h2>
            <p style="color: #ccc;">Your request has been successfully submitted. We will contact you shortly.</p>
            <button onclick="closeThankYou()" style="margin-top: 24px; background-color: #10b981; color: white; font-weight: 600; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; transition: background-color 0.3s;">
                Close
            </button>
        </div>
    </div>

    <script>
        // Selectors
        const whatsappBtn = document.getElementById('whatsapp-btn');
        const scheduleBtn = document.getElementById('schedule-btn');
        const modal = document.getElementById('lead-modal');
        const modalCard = document.getElementById('modal-content-card');
        const form = document.getElementById('lead-form');
        const formSourceInput = document.getElementById('form-source');
        const thankYouPopup = document.getElementById('thank-you-popup');
        const locationInput = document.getElementById('location');
        const fetchLocationBtn = document.getElementById('fetch-location-btn');
        const locationStatus = document.getElementById('location-status');

        let formSource = 'schedule'; 
        
        // --- Reel Viewer Variables ---
        const reels = document.querySelectorAll('.reel');
        let currentIndex = 0;
        let isPlaying = true;
        let isTransitioning = false; 
        const SWIPE_THRESHOLD = 50; 

        // --- Modal Control Functions ---
        function openModal(source) {
            formSource = source;
            formSourceInput.value = source;
            modal.style.display = 'flex';
            modal.style.opacity = '0';
            
            modalCard.style.transform = 'scale(0.95) translateY(-20px)';
            modalCard.style.opacity = '0';
            
            setTimeout(() => {
                modal.style.opacity = '1';
                modalCard.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                modalCard.style.transform = 'scale(1) translateY(0)';
                modalCard.style.opacity = '1';
            }, 10);
        }

        function closeModal() {
            modal.style.opacity = '0';
            modalCard.style.transform = 'scale(0.95) translateY(-20px)';
            modalCard.style.opacity = '0';
            
            setTimeout(() => {
                modal.style.display = 'none';
                form.reset();
            }, 300);
        }

        function showThankYou() {
            closeModal();
            thankYouPopup.style.display = 'flex';
            thankYouPopup.style.opacity = '0';
            setTimeout(() => {
                thankYouPopup.style.opacity = '1';
            }, 10);
        }

        function closeThankYou() {
            thankYouPopup.style.opacity = '0';
            setTimeout(() => {
                thankYouPopup.style.display = 'none';
            }, 300);
        }

        // --- Geolocation Logic ---
        fetchLocationBtn.addEventListener('click', () => {
            if ("geolocation" in navigator) {
                locationStatus.textContent = 'Fetching location...';
                fetchLocationBtn.disabled = true;

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        
                        locationInput.value = `Lat: ${lat.toFixed(4)}, Lon: ${lon.toFixed(4)}`;
                        locationStatus.textContent = 'Location set via GPS.';
                        fetchLocationBtn.disabled = false;
                    },
                    (error) => {
                        console.error("Geolocation error:", error);
                        let errorMessage = 'Unable to retrieve location.';
                        if (error.code === error.PERMISSION_DENIED) {
                            errorMessage = 'Location permission denied by user.';
                        } else if (error.code === error.POSITION_UNAVAILABLE) {
                            errorMessage = 'Location information is unavailable.';
                        }
                        locationStatus.textContent = errorMessage;
                        fetchLocationBtn.disabled = false;
                    },
                    { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
                );
            } else {
                locationStatus.textContent = 'Geolocation not supported by this browser.';
            }
        });

        // --- Icon/Button Click Listeners ---
        whatsappBtn.addEventListener('click', () => openModal('whatsapp'));
        scheduleBtn.addEventListener('click', () => openModal('schedule'));

        // --- Form Submission Logic ---
        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            const formData = new FormData(form);
            const name = formData.get('name');
            const phoneNumber = formData.get('phoneNumber');
            const eventType = formData.get('eventType');
            const eventDate = formData.get('eventDate');
            const location = formData.get('location');
            const budget = formData.get('budget');
            
            closeModal(); 

            if (formSource === 'whatsapp') {
                const message = `*New Event Query (From Web Form):*\n\nName: ${name}\nPhone: ${phoneNumber}\nEvent Type: ${eventType}\nDate: ${eventDate}\nLocation: ${location}\nBudget: ${budget}`;
                const encodedMessage = encodeURIComponent(message);
                
                showThankYou(); 
                
                setTimeout(() => {
                    // NOTE: This number is hardcoded from your original script
                    window.open(`https://wa.me/919414644988?text=${encodedMessage}`, '_blank');
                }, 500); 
                
            } else {
                try {
                    const submitBtn = document.getElementById('submit-btn');
                    submitBtn.textContent = 'Sending...';
                    
                    const response = await fetch('submit_query.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();
                    
                    submitBtn.textContent = 'Submit Query';

                    if (response.ok && result.success) {
                        showThankYou();
                    } else {
                        alert('Submission failed. Server responded: ' + (result.message || 'Unknown error.'));
                    }
                } catch (error) {
                    console.error('Submission Error:', error);
                    document.getElementById('submit-btn').textContent = 'Submit Query';
                    alert('A network error occurred. Please try again.');
                }
            }
        });

        // --- Icon Attention Animation ---
        function triggerAttention(element) {
            element.style.animation = 'pulse-attention 1s ease-in-out 3';
            setTimeout(() => {
                element.style.animation = 'none';
            }, 3000);
        }

        window.onload = () => {
            setTimeout(() => {
                triggerAttention(whatsappBtn);
                setTimeout(() => triggerAttention(scheduleBtn), 500);
            }, 3000);
            
            if (reels.length > 0) {
                showReel(currentIndex);
            }
        };

        // Allow closing the modal by pressing ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.style.opacity === '1') {
                closeModal();
            }
        });
        
        // --- Reel Viewer Functions ---

        function showReel(n) {
            if (n < 0 || n >= reels.length || isTransitioning) return;
            isTransitioning = true;

            reels.forEach((reel, i) => {
                reel.classList.remove('active', 'prev', 'next');
                const video = reel.querySelector('video');
                const loader = reel.querySelector('.loader');

                if (i === n) {
                    reel.classList.add('active');
                    loader.classList.add('active');
                    
                    if (video) {
                        video.play().then(() => {
                            video.muted = false;
                            isPlaying = true;
                            updatePlayPauseIcon();
                            setTimeout(() => loader.classList.remove('active'), 500); 
                        }).catch(e => {
                            console.log('Auto-play failed:', e);
                            loader.classList.remove('active');
                            isPlaying = false;
                            updatePlayPauseIcon();
                        });
                    }
                } else {
                    if (i < n) reel.classList.add('prev');
                    else reel.classList.add('next');
                    if (video) {
                        video.pause();
                        video.currentTime = 0;
                        video.muted = true;
                    }
                }
            });

            currentIndex = n;
            updateLikeButton();
            setTimeout(() => isTransitioning = false, 400); 
        }

        function togglePlayPause() {
            const currentReel = reels[currentIndex];
            if (!currentReel) return;
            const video = currentReel.querySelector('video');

            if (video) {
                if (video.paused) {
                    video.play();
                    isPlaying = true;
                } else {
                    video.pause();
                    isPlaying = false;
                }
                updatePlayPauseIcon();
            }
        }

        function updatePlayPauseIcon() {
            const icon = document.getElementById('playPauseIcon');
            if (icon) {
                icon.className = isPlaying ? 'fas fa-pause' : 'fas fa-play';
            }
        }

        let likes = JSON.parse(localStorage.getItem('bfive_likes') || '{}');

        function toggleLike() {
            const reelId = currentIndex;
            if (!likes[reelId]) {
                likes[reelId] = 0;
            }
            likes[reelId]++; 
            localStorage.setItem('bfive_likes', JSON.stringify(likes));

            const likeBtn = document.getElementById('likeBtn');
            likeBtn.classList.add('liked');
            updateLikeButton();
            setTimeout(() => likeBtn.classList.remove('liked'), 600);
        }

        function updateLikeButton() {
            const likeCount = document.getElementById('likeCount');
            likeCount.textContent = likes[currentIndex] || 0;
        }

        // --- UPDATED SHARE FUNCTION ---
        function shareThisReel() {
            const currentReel = reels[currentIndex];
            const videoData = currentReel.querySelector('.video-data');

            if (videoData) {
                // This URL now includes the ?v=ID parameter generated by PHP
                const url = videoData.dataset.url;

                if (navigator.share) {
                    navigator.share({
                        title: "BFiveWarriors Reel",
                        text: "Check out this amazing reel from BFiveWarriors! Follow us on https://instagram.com/bfivewarriors",
                        url: url
                    }).then(() => {
                        console.log('Share successful');
                    }).catch((error) => {
                        console.log('Share failed (user dismissed or error):', error);
                    });
                } else {
                    fallbackShare(url);
                }
            }
        }

        function fallbackShare(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert("Link copied to clipboard: " + url);
            }).catch(() => {
                const textArea = document.createElement("textarea");
                textArea.value = url;
                textArea.style.position = 'fixed'; 
                textArea.style.left = '-9999px';
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand("copy");
                    alert("Link copied: " + url);
                } catch (err) {
                    alert("Could not copy link. URL is: " + url);
                } finally {
                    document.body.removeChild(textArea);
                }
            });
        }

        // Video event listeners for loader
        reels.forEach((reel, index) => {
            const video = reel.querySelector('video');
            const loader = reel.querySelector('.loader');

            if (video && loader) {
                video.loop = true; 
                video.addEventListener('waiting', () => { if (reel.classList.contains('active')) loader.classList.add('active'); });
                video.addEventListener('loadstart', () => { if (reel.classList.contains('active')) loader.classList.add('active'); });
                video.addEventListener('canplay', () => { setTimeout(() => loader.classList.remove('active'), 500); });
                video.addEventListener('loadeddata', () => { setTimeout(() => loader.classList.remove('active'), 500); });
                video.addEventListener('error', () => { loader.classList.remove('active'); console.error('Video loading error'); });
            }
        });

        // Swipe support 
        let startY = 0;
        document.addEventListener('touchstart', e => startY = e.touches[0].clientY, {passive:true});
        document.addEventListener('touchend', e => {
            if (isTransitioning) return;
            const diff = startY - e.changedTouches[0].clientY;
            
            if (Math.abs(diff) > SWIPE_THRESHOLD) { 
                if (diff > 0 && currentIndex < reels.length-1) showReel(currentIndex + 1); 
                if (diff < 0 && currentIndex > 0) showReel(currentIndex - 1); 
            }
        });

        // Click to pause/play 
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.action-btn') &&
                !e.target.closest('.like-btn') &&
                !e.target.closest('.play-pause-btn') &&
                !e.target.closest('#lead-modal') && 
                !e.target.closest('#whatsapp-btn') &&
                !e.target.closest('#insta-float-button') &&
                !e.target.closest('#schedule-btn')) { 
                togglePlayPause();
            }
        });
    </script>

<!-- insta -->
<div id="insta-float-button" style="
    position: fixed;
    left: -60px; 
    top: 50%;
    transform: translateY(-50%); 
    z-index: 9999; 
    width: 60px;
    height: 60px;
    background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
    border-radius: 50%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
    opacity: 0; 
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    display: flex;
    align-items: center;
    justify-content: center;
">
  <a id="insta-link" href="https://instagram.com/bfivewarriors" target="_blank" style="
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    text-decoration: none;
  ">
    <img src="assets/images/instagram.png" alt="Follow bfivewarriors on Instagram" style="
        width: 32px;
        height: 32px;
        filter: brightness(0) invert(1);
    "/>
  </a>
</div>

<script>
(function() {
    var button = document.getElementById('insta-float-button');
    var link = document.getElementById('insta-link');
    var initialLeft = '15px'; 

    function injectPulseStyles() {
        var style = document.createElement('style');
        style.type = 'text/css';
        var keyframes = `
            @keyframes subtle-pulse {
                0% { box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4); transform: translateY(-50%) scale(1.0); }
                50% { box-shadow: 0 0 12px 2px rgba(225, 48, 108, 0.6); transform: translateY(-50%) scale(1.02); }
                100% { box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4); transform: translateY(-50%) scale(1.0); }
            }
            .pulsing-button {
                animation: subtle-pulse 3s infinite ease-in-out;
            }
        `;
        style.innerHTML = keyframes;
        document.head.appendChild(style);
    }

    button.onmouseover = function() {
        button.classList.remove('pulsing-button');
        button.style.transform = 'translateY(-50%) scale(1.15)';
        button.style.boxShadow = '0 8px 16px rgba(0, 0, 0, 0.6), 0 0 30px 10px rgba(255, 100, 150, 0.8)';
    };

    button.onmouseout = function() {
        button.style.transform = 'translateY(-50%) scale(1.0)';
        button.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.4)';
        button.classList.add('pulsing-button');
    };

    injectPulseStyles();

    setTimeout(function() {
        button.style.opacity = '1';
        button.style.left = initialLeft; 
        button.classList.add('pulsing-button');
    }, 2500);

    setTimeout(function() {
        button.classList.remove('pulsing-button');
        button.style.transition = 'all 0.2s ease-in-out';
        button.style.transform = 'translateY(-50%) rotate(360deg) scale(1.2)';
        button.style.boxShadow = '0 0 30px 12px rgba(225, 48, 108, 0.9), 0 0 10px 4px rgba(225, 48, 108, 0.9)'; 

        setTimeout(function() {
            button.style.transition = 'all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            button.style.transform = 'translateY(-50%) rotate(0deg) scale(1.0)';
            button.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.4)';
            button.classList.add('pulsing-button');
        }, 1000);

    }, 4000);
})();
</script>

</body>
</html>