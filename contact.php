 


<?php include 'includes/header.php'; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | BfiveWarriors - Kings in Hospitality</title>
    
    <!-- External Resources -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Base Styles & Variables (Consistent with About Us) --- */
        :root {
            --primary-orange: #ff7e5f;
            --primary-pink: #feb47b;
            --royal-purple: #8e24aa;
            --royal-gold: #FFD700;
            --dark-bg: #ffc8e4;
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.4);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #ffc4ef 50%, #e1bee7 100%);
            overflow-x: hidden;
            min-height: 100vh;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* --- Loading Animation --- */
        .loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #fcd3e1 100%);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        .loading-overlay.hidden { opacity: 0; visibility: hidden; }
        .loading-spinner {
            width: 80px; height: 80px;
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
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* --- Petal Animation --- */
        .petals-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: -1; overflow: hidden;
        }
        .petal {
            position: absolute; top: -20px; width: 20px; height: 20px;
            background: linear-gradient(135deg, var(--primary-orange), var(--primary-pink));
            border-radius: 50% 0 50% 50%; opacity: 0.6;
            animation: fall linear infinite;
        }
        @keyframes fall { to { transform: translateY(105vh) rotate(360deg); } }

        /* --- Typography --- */
        .royal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            color: #2d1b36;
        }
        .highlight-text {
            background: linear-gradient(135deg, var(--royal-purple), var(--primary-pink));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }

        /* --- Glass Cards & Inputs --- */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            border-radius: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .form-input {
            width: 100%;
            padding: 1rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        .form-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.8);
            border-color: var(--royal-purple);
            box-shadow: 0 0 0 3px rgba(142, 36, 170, 0.1);
        }

        /* --- Buttons --- */
        .btn-royal {
            background: linear-gradient(135deg, var(--royal-purple), #c06c84);
            color: white;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(142, 36, 170, 0.3);
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        .btn-royal:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(142, 36, 170, 0.5);
        }

        /* --- Social Buttons --- */
        .social-btn {
            width: 50px; height: 50px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            color: white;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .social-btn:hover { transform: scale(1.1) rotate(10deg); }
        .bg-whatsapp { background: #25D366; }
        .bg-instagram { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
        .bg-facebook { background: #1877F2; }
        .bg-phone { background: #00bcd4; }
        .bg-maps { background: #ea4335; }

        /* --- FAQ Accordion --- */
        details {
            margin-bottom: 1rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        details[open] { background: rgba(255, 255, 255, 0.6); }
        summary {
            padding: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            list-style: none;
            position: relative;
            color: #4a2c55;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        summary::-webkit-details-marker { display: none; }
        summary::after {
            content: '+';
            font-size: 1.5rem;
            font-weight: 300;
            transition: transform 0.3s ease;
        }
        details[open] summary::after { transform: rotate(45deg); }
        .faq-content {
            padding: 0 1.2rem 1.2rem 1.2rem;
            color: #555;
            font-size: 0.95rem;
        }

        /* --- Animations --- */
        .fade-in-up {
            opacity: 0; transform: translateY(30px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }
        .fade-in-up.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

    <!-- Loading Animation -->
 
    <!-- Petal Animation Container -->
    <div class="petals-container" id="petals-container"></div>

    <!-- Navigation Placeholder -->


    <main class="pt-24 pb-12">

        <!-- Hero Section -->
        <section class="py-12 md:py-20 fade-in-up text-center">
            <div class="container">
                <div class="inline-block px-4 py-1 rounded-full bg-white/50 backdrop-blur-sm border border-white/60 text-purple-700 text-sm font-bold mb-4">
                    ✨ 24/7 Availability
                </div>
                <h1 class="royal-title text-4xl md:text-6xl mb-6">
                    Contact <span class="highlight-text">BfiveWarriors</span>
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
                    Your dream celebration starts with a single message. Reach out to our warriors today and let us craft an unforgettable experience for you.
                </p>
            </div>
        </section>

        <!-- Main Content Grid -->
        <section class="fade-in-up">
            <div class="container">
                <div class="grid lg:grid-cols-2 gap-8 md:gap-12">
                    
                    <!-- Contact Form -->
                    <div class="glass p-8 md:p-10">
                        <h2 class="royal-title text-2xl mb-6 text-purple-900 flex items-center gap-3">
                            <i class="far fa-envelope text-purple-500"></i> Start Your Journey
                        </h2>
                        
                        <form id="contactForm" class="space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" placeholder="John Doe" class="form-input" required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Email <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" placeholder="john@example.com" class="form-input" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Phone</label>
                                    <input type="tel" id="phone" placeholder="+91 98765 43210" class="form-input">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Event Type</label>
                                <select id="event-type" class="form-input cursor-pointer">
                                    <option value="" disabled selected>Choose an option</option>
                                    <option value="Wedding">Royal Wedding</option>
                                    <option value="Destination">Destination Wedding</option>
                                    <option value="Corporate">Corporate Event</option>
                                    <option value="Birthday">Birthday / Anniversary</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 ml-1">Your Vision <span class="text-red-500">*</span></label>
                                <textarea id="message" rows="4" placeholder="Tell us about your dream event, budget, and date..." class="form-input" required></textarea>
                            </div>

                            <button type="submit" class="btn-royal w-full flex items-center justify-center gap-2">
                                <span>Send Message</span>
                                <i class="fas fa-paper-plane text-sm"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info & Map -->
                    <div class="space-y-8">
                        
                        <!-- Info Card -->
                        <div class="glass p-8 md:p-10">
                            <h2 class="royal-title text-2xl mb-8 text-purple-900 flex items-center gap-3">
                                <i class="fas fa-fort-awesome text-purple-500"></i> Visit Our Citadel
                            </h2>
                            
                            <div class="space-y-6">
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0 text-orange-500">
                                        <i class="fas fa-map-marker-alt text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">BFiveWarriors Hospitality</h4>
                                        <p class="text-gray-600 text-sm">Toll Tax Pratap Nagar, Jaipur, Rajasthan 302033</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0 text-purple-500">
                                        <i class="fas fa-phone-alt text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Call Us</h4>
                                        <a href="tel:+919414644988" class="text-purple-600 font-bold hover:underline">+91 94146 44988</a>
                                        <p class="text-xs text-gray-500">Available 24x7</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center flex-shrink-0 text-pink-500">
                                        <i class="fas fa-globe text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Online</h4>
                                        <a href="#" class="text-pink-600 hover:underline text-sm">www.bfivewarriors.com</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Icons -->
                            <div class="flex gap-3 mt-8 flex-wrap">
                                <a href="https://wa.me/919414644988" target="_blank" class="social-btn bg-whatsapp" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://instagram.com" target="_blank" class="social-btn bg-instagram" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://facebook.com" target="_blank" class="social-btn bg-facebook" title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="tel:+919414644988" class="social-btn bg-phone" title="Call">
                                    <i class="fas fa-phone"></i>
                                </a>
                                <a href="https://maps.google.com/?q=Toll+Tax+Pratap+Nagar+Jaipur" target="_blank" class="social-btn bg-maps" title="Location">
                                    <i class="fas fa-map-marker-alt"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Map -->
                        <div class="glass p-2 h-[300px] overflow-hidden relative">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.086951484528!2d75.797889615374!3d26.923939283122!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db4139348786b%3A0x8c2d5f2f3b2e4d8e!2sToll%20Tax%20Pratap%20Nagar%2C%20Jaipur!5e0!3m2!1sen!2sin!4v1732653000000"
                                width="100%" 
                                height="100%" 
                                style="border:0; border-radius: 1rem;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-16 fade-in-up">
            <div class="container max-w-4xl">
                <h2 class="royal-title text-3xl md:text-4xl text-center mb-10">Frequently Asked <span class="highlight-text">Questions</span></h2>
                
                <details>
                    <summary>How far in advance should I book?</summary>
                    <div class="faq-content">We recommend 6–12 months for weddings to ensure date availability and meticulous planning, but we are experts at creating magic even on short notice!</div>
                </details>

                <details>
                    <summary>Do you plan destination weddings?</summary>
                    <div class="faq-content">Yes! From Udaipur palaces to Bali beaches — we have executed events in 15+ countries and have a vast network of global logistics partners.</div>
                </details>

                <details>
                    <summary>Can you work within my budget?</summary>
                    <div class="faq-content">Absolutely. We pride ourselves on transparent pricing and crafting extraordinary experiences that maximize value at every budget level.</div>
                </details>

                <details>
                    <summary>Are you available for corporate events?</summary>
                    <div class="faq-content">Yes — galas, product launches, conferences — we bring the same royal touch and logistical precision to professional gatherings.</div>
                </details>

                <details>
                    <summary>What makes BFiveWarriors different?</summary>
                    <div class="faq-content">Our Five Warrior Virtues: Precision, Creativity, Resilience, Innovation, and Execution. We treat every event as a personal mission.</div>
                </details>
            </div>
        </section>

    </main>

    <footer class="text-center py-6 text-gray-600 text-sm">
        <p>&copy; 2025 BfiveWarriors. All Rights Reserved.</p>
    </footer>

    <!-- Custom Alert Modal -->
    <div id="custom-alert" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white p-8 rounded-2xl shadow-2xl max-w-sm w-full text-center transform scale-90 transition-transform duration-300 border-t-8 border-green-500">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fab fa-whatsapp text-3xl text-green-500"></i>
            </div>
            <h4 class="text-2xl font-bold royal-title mb-2 text-gray-800">Message Sent!</h4>
            <p id="alert-message" class="text-gray-600 mb-6">Redirecting to WhatsApp...</p>
            <button onclick="closeCustomAlert()" class="btn-royal w-full">Okay</button>
        </div>
    </div>

    <script>
        // --- Loading Animation ---
        window.addEventListener('load', function() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            setTimeout(() => {
                loadingOverlay.classList.add('hidden');
            }, 800);
        });

        // --- Petals Animation ---
        function createPetals() {
            const container = document.getElementById('petals-container');
            const petalCount = 25; 
            
            for (let i = 0; i < petalCount; i++) {
                const petal = document.createElement('div');
                petal.classList.add('petal');
                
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
                
                const colors = ['#ff7e5f', '#feb47b', '#e040fb'];
                petal.style.background = `linear-gradient(135deg, ${colors[Math.floor(Math.random()*3)]}, #feb47b)`;

                container.appendChild(petal);
            }
        }

        // --- Intersection Observer ---
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

        // --- Form Handler ---
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const type = document.getElementById('event-type').value;
            const message = document.getElementById('message').value;

            // Simulate server response and open WhatsApp
            const whatsappNumber = '919414644988';
            const text = `*New Inquiry from Website*\n\n👤 Name: ${name}\n📧 Email: ${email}\n📞 Phone: ${phone}\n✨ Event: ${type}\n📝 Vision: ${message}`;
            const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(text)}`;

            const alertBox = document.getElementById('custom-alert');
            const alertMsg = document.getElementById('alert-message');
            
            alertMsg.textContent = `Thank you ${name}! We are redirecting you to WhatsApp to connect with a warrior instantly.`;
            
            alertBox.classList.remove('opacity-0', 'pointer-events-none');
            alertBox.querySelector('div').classList.remove('scale-90');
            alertBox.querySelector('div').classList.add('scale-100');
            
            // Short delay before opening WhatsApp to allow user to see the modal
            setTimeout(() => {
                window.open(url, '_blank');
            }, 1500);

            this.reset();
        });

        function closeCustomAlert() {
            const alertBox = document.getElementById('custom-alert');
            alertBox.classList.add('opacity-0', 'pointer-events-none');
            alertBox.querySelector('div').classList.remove('scale-100');
            alertBox.querySelector('div').classList.add('scale-90');
        }

        document.addEventListener('DOMContentLoaded', createPetals);
    </script>
</body>
</html>

<?php include 'includes/footer.php'; ?>