<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | BfiveWarriors - Kings in Hospitality</title>
    
    <!-- External Resources -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Base Styles & Variables (From Design 1) --- */
        :root {
            --primary-orange: #ff7e5f;
            --primary-pink: #feb47b;
            --royal-purple: #8e24aa; /* Added for BfiveWarriors Identity */
            --royal-gold: #FFD700;   /* Added for BfiveWarriors Identity */
            --dark-bg: #ffc8e4;
            --text-light: #ffffff;
            --text-dark: #333333;
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.4);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: linear-gradient(135deg, var(--dark-bg) 0%, #ffc4ef 50%, #e1bee7 100%);
            overflow-x: hidden;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- Loading Animation --- */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #fcd3e1 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        .loading-overlay.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loading-spinner {
            width: 80px;
            height: 80px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--royal-purple);
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        .loading-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--royal-purple), var(--primary-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* --- Petal Animation --- */
        .petals-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .petal {
            position: absolute;
            top: -20px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, var(--primary-orange), var(--primary-pink));
            border-radius: 50% 0 50% 50%;
            opacity: 0.6;
            animation: fall linear infinite;
        }

        @keyframes fall {
            to { transform: translateY(105vh) rotate(360deg); }
        }

        /* --- Typography --- */
        .royal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #2d1b36; /* Dark purple/black for readability */
        }

        .highlight-text {
            background: linear-gradient(135deg, var(--royal-purple), var(--primary-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            display: inline-block;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: #555;
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }

        /* --- Glass Cards --- */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            border-radius: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.4);
        }

        /* --- Components --- */
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary-orange), var(--primary-pink));
            color: white;
            box-shadow: 0 4px 15px rgba(255, 126, 95, 0.4);
        }

        .team-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin: 0 auto 1.5rem auto;
            transition: transform 0.3s ease;
        }
        
        .glass:hover .team-img {
            transform: scale(1.05);
            border-color: var(--primary-pink);
        }

        /* --- Buttons --- */
        .btn-royal {
            background: linear-gradient(135deg, var(--royal-purple), #c06c84);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(142, 36, 170, 0.3);
        }

        .btn-royal:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(142, 36, 170, 0.5);
        }

        /* --- Animations --- */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }
        
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- Map Container --- */
        .map-container {
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 4px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>

    <!-- Loading Animation -->
 

    <!-- Petal Animation Container -->
    <div class="petals-container" id="petals-container"></div>

 

    <main class="pt-24 pb-12">

        <!-- Hero Section -->
        <section class="py-16 md:py-24 fade-in-up">
            <div class="container text-center">
                <div class="inline-block px-4 py-1 rounded-full bg-white/50 backdrop-blur-sm border border-white/60 text-purple-700 text-sm font-bold mb-4">
                    ✨ Kings in Hospitality
                </div>
                <h1 class="royal-title text-5xl md:text-7xl mb-6">
                    We Are <span class="highlight-text">BfiveWarriors</span>
                </h1>
                <p class="section-subtitle mb-10 leading-relaxed">
                    Kings in Hospitality for Events. We don't just plan events; we craft experiences that leave lasting impressions with innovation, precision, and passion.
                </p>
                <div class="flex justify-center gap-4">
                    <a href="#story" class="btn-royal">Discover Our Story</a>
                    <a href="#contact" class="px-8 py-3 rounded-full bg-white/40 border border-white hover:bg-white/60 transition-all font-semibold backdrop-blur-sm">Get in Touch</a>
                </div>
            </div>
        </section>

        <!-- Our Story & Philosophy Section -->
        <section id="story" class="py-16 fade-in-up">
            <div class="container">
                <div class="glass p-8 md:p-12">
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <h2 class="royal-title text-3xl md:text-4xl mb-6">Our <span class="highlight-text">Story</span></h2>
                            <p class="text-gray-700 mb-6 leading-relaxed">
                                It is unimaginable to consider coordinating your own personal events since there are so many emotions involved and time is precious. As wedding and event planners, <strong>BfiveWarriors</strong> helps manage and execute your dreams into reality.
                            </p>
                            <p class="text-gray-700 mb-6 leading-relaxed">
                                We established our roots with the sole purpose of concocting the essence of merriment. We introduced the concept of designer weddings and curated events, holding tie-ups with national and international floral and set designers of the highest repute.
                            </p>
                            <div class="p-6 bg-purple-50 rounded-xl border-l-4 border-purple-500">
                                <h3 class="font-bold text-purple-800 mb-2 font-serif text-xl">The Five Warrior Pillars</h3>
                                <p class="text-sm text-gray-600">
                                    Our philosophy is built on Precision, Creativity, Resilience, Innovation, and Execution. This ensures every celebration is handled with uncompromising care.
                                </p>
                            </div>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-tr from-purple-500 to-pink-500 rounded-2xl transform rotate-3 opacity-20"></div>
                            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Event Setup" class="relative rounded-2xl shadow-xl w-full object-cover h-[400px]">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Values Grid (Mission, Vision, History) -->
        <section class="py-16 fade-in-up">
            <div class="container">
                <div class="text-center mb-12">
                    <h2 class="royal-title text-3xl md:text-4xl">Our <span class="highlight-text">Core Values</span></h2>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <!-- History -->
                    <div class="glass p-8 text-center group">
                        <div class="feature-icon mx-auto group-hover:scale-110 transition-transform">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="royal-title text-xl mb-4">Our History</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            We established our roots to concoct the essence of merriment, curating designer weddings with tie-ups to world-class designers.
                        </p>
                    </div>

                    <!-- Mission -->
                    <div class="glass p-8 text-center group">
                        <div class="feature-icon mx-auto group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #8e24aa, #ba68c8);">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3 class="royal-title text-xl mb-4">Our Mission</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            To create a celebration that reflects your personality, style, and taste within budget. A one-stop-shop for all your requirements.
                        </p>
                    </div>

                    <!-- Vision -->
                    <div class="glass p-8 text-center group">
                        <div class="feature-icon mx-auto group-hover:scale-110 transition-transform">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3 class="royal-title text-xl mb-4">Our Vision</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            To make every event an everlasting dream! We lend the magic touch that transforms ordinary dates into historical memories.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="py-16 fade-in-up">
            <div class="container">
                <div class="text-center mb-12">
                    <h2 class="royal-title text-3xl md:text-4xl mb-4">Meet the <span class="highlight-text">Warriors</span></h2>
                    <p class="section-subtitle">The creative minds behind the magic.</p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Member 1 -->
                    <div class="glass p-8 text-center">
                        <img src="assets/images/vikas_sharma.png" alt="Vikas Sharma" class="team-img">
                        <h3 class="royal-title text-xl mb-1">Vikas Sharma</h3>
                        <p class="text-purple-600 font-bold text-sm mb-3">Founder & CEO</p>
                        <p class="text-gray-600 text-sm italic">"The true warrior spirit is found in flawless execution."</p>
                    </div>

                    <!-- Member 2 -->
                    <div class="glass p-8 text-center">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80" alt="Priya Sharma" class="team-img">
                        <h3 class="royal-title text-xl mb-1">Priya Sharma</h3>
                        <p class="text-purple-600 font-bold text-sm mb-3">Creative Director</p>
                        <p class="text-gray-600 text-sm italic">"Designing dreams, one detail at a time."</p>
                    </div>

                    <!-- Member 3 -->
                    <div class="glass p-8 text-center">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80" alt="Vikram Singh" class="team-img">
                        <h3 class="royal-title text-xl mb-1">Vikram Singh</h3>
                        <p class="text-purple-600 font-bold text-sm mb-3">Head of Logistics</p>
                        <p class="text-gray-600 text-sm italic">"Efficiency is the backbone of excellence."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location & Contact -->
        <section id="contact" class="py-16 fade-in-up">
            <div class="container">
                <div class="text-center mb-12">
                    <h2 class="royal-title text-3xl md:text-4xl">Find Us in <span class="highlight-text">Jaipur</span></h2>
                </div>
                
                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Map -->
                    <div class="map-container h-[400px] w-full">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3561.6180030173446!2d75.8054779!3d26.788444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396dca29eb2c7b4f%3A0x1aa38570d4b90475!2stoll%20tax%2C%20Sanganer%2C%20Pratap%20Nagar%2C%20Jaipur%2C%20Rajasthan%20302033!5e0!3m2!1sen!2sin!4v1764101797268!5m2!1sen!2sin" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Contact Form -->
                    <div class="glass p-8">
                        <h3 class="royal-title text-2xl mb-2 text-purple-900">Engage the Warriors</h3>
                        <p class="text-sm text-gray-600 mb-6">Let's start planning your event. We will connect via WhatsApp.</p>
                        
                        <form id="contactForm" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="name" placeholder="Name" class="w-full p-3 rounded-xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-purple-400" required>
                                <input type="text" id="phone" placeholder="Phone" class="w-full p-3 rounded-xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-purple-400" required>
                            </div>
                            <input type="email" id="email" placeholder="Email Address" class="w-full p-3 rounded-xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-purple-400">
                            <select id="event-type" class="w-full p-3 rounded-xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-purple-400">
                                <option value="Wedding">Royal Wedding</option>
                                <option value="Corporate">Corporate Gala</option>
                                <option value="Social">Social Soiree</option>
                                <option value="Other">Other</option>
                            </select>
                            <textarea id="message" rows="3" placeholder="Tell us about your vision..." class="w-full p-3 rounded-xl bg-white/60 border border-white focus:outline-none focus:ring-2 focus:ring-purple-400"></textarea>
                            
                            <button type="submit" class="w-full btn-royal text-lg shadow-lg">
                                Send Consultation Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="text-center py-6 text-gray-600 text-sm">
        <p>&copy; 2025 BfiveWarriors. All Rights Reserved.</p>
    </footer>

    <!-- Custom Alert Modal -->
    <div id="custom-alert" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white p-8 rounded-2xl shadow-2xl max-w-sm w-full text-center transform scale-90 transition-transform duration-300 border-t-8 border-purple-500">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fab fa-whatsapp text-3xl text-green-500"></i>
            </div>
            <h4 class="text-2xl font-bold royal-title mb-2 text-gray-800">Sent!</h4>
            <p id="alert-message" class="text-gray-600 mb-6">Your request is being processed...</p>
            <button onclick="closeCustomAlert()" class="btn-royal w-full">Awesome</button>
        </div>
    </div>

    <script>
        // --- Loading Animation ---
        window.addEventListener('load', function() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            setTimeout(() => {
                loadingOverlay.classList.add('hidden');
            }, 1000);
        });

        // --- Petals Animation ---
        function createPetals() {
            const container = document.getElementById('petals-container');
            const petalCount = 30; // Number of petals
            
            for (let i = 0; i < petalCount; i++) {
                const petal = document.createElement('div');
                petal.classList.add('petal');
                
                // Random properties for natural feel
                const size = Math.random() * 15 + 10;
                const left = Math.random() * 100;
                const animationDuration = Math.random() * 10 + 10;
                const animationDelay = Math.random() * 5;
                const opacity = Math.random() * 0.5 + 0.3;
                
                petal.style.width = `${size}px`;
                petal.style.height = `${size}px`;
                petal.style.left = `${left}%`;
                petal.style.animationDuration = `${animationDuration}s`;
                petal.style.animationDelay = `${animationDelay}s`;
                petal.style.opacity = opacity;
                
                // Randomize color slightly between pink/orange/purple
                const colors = ['#ff7e5f', '#feb47b', '#e040fb'];
                petal.style.background = `linear-gradient(135deg, ${colors[Math.floor(Math.random()*3)]}, #feb47b)`;

                container.appendChild(petal);
            }
        }

        // --- Intersection Observer for Fade-In ---
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

        // --- Contact Form Handler ---
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const type = document.getElementById('event-type').value;
            const message = document.getElementById('message').value;

            // WhatsApp Logic
            const whatsappNumber = '919414644988';
            const text = `*New Consultation Request*\n\n👤 Name: ${name}\n📞 Phone: ${phone}\n✨ Event: ${type}\n📝 Vision: ${message}`;
            const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(text)}`;

            window.open(url, '_blank');

            // Show Custom Alert
            const alertBox = document.getElementById('custom-alert');
            const alertMsg = document.getElementById('alert-message');
            alertMsg.textContent = `Thanks ${name}! We have opened WhatsApp to send your details to our team.`;
            
            alertBox.classList.remove('opacity-0', 'pointer-events-none');
            alertBox.querySelector('div').classList.remove('scale-90');
            alertBox.querySelector('div').classList.add('scale-100');
            
            this.reset();
        });

        function closeCustomAlert() {
            const alertBox = document.getElementById('custom-alert');
            alertBox.classList.add('opacity-0', 'pointer-events-none');
            alertBox.querySelector('div').classList.remove('scale-100');
            alertBox.querySelector('div').classList.add('scale-90');
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', createPetals);
    </script>
</body>
</html>

<?php include 'includes/footer.php'; ?>