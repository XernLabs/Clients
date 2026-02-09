<?php include 'includes/header.php';?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Events - Professional Event Planning Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Color Palette & Base Styles */
        :root {
            --pink-1: #ff4d94;
            --pink-2: #ff80ab;
            --pink-3: #f8bbd9;
            --purple-1: #8e24aa;
            --purple-2: #ba68c8;
            --blue-1: #4fc3f7;
            --blue-2: #81d4fa;
            --yellow-1: #ffd54f;
            --yellow-2: #ffecb3;
            --green-1: #81c784;
            --green-2: #c8e6c9;
            --orange-1: #ff9800;
            --orange-2: #ffb74d;
            --dark-text: #333333;
            --light-text: #ffffff08;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            overflow-x: hidden;
            background: linear-gradient(135deg, #ffcce6 0%, #e6ccff 100%);
            min-height: 100vh;
            color: var(--dark-text);
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }
        
        /* Utility Classes for Text Color based on Section Background */
        .text-dark-theme {
            color: var(--dark-text) !important;
        }
        .text-light-theme {
            color: var(--light-text) !important;
        }
        
        /* Services Grid Section */
        #services-grid {
            padding: 4rem 2rem;
            min-height: 100vh;
        }
        
        .services-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .section-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 3rem;
            text-align: center;
            text-shadow: 3px 3px 0 rgba(0,0,0,0.1);
            background: linear-gradient(135deg, var(--pink-1) 0%, var(--purple-1) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: titleFloat 6s ease-in-out infinite;
        }
        
        @keyframes titleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2.5rem;
        }
        
        .service-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            transition: all 0.5s ease;
            cursor: pointer;
            transform-style: preserve-3d;
            position: relative;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .service-card:hover {
            transform: translateY(-20px) rotateX(10deg) scale(1.05);
            box-shadow: 0 30px 60px rgba(0,0,0,0.25);
        }
        
        .service-card-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.7s ease;
            filter: brightness(0.9);
        }
        
        .service-card:hover .service-card-image {
            transform: scale(1.15);
            filter: brightness(1);
        }
        
        .service-card-content {
            padding: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .service-card-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--purple-1);
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .service-card-description {
            color: #555;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .service-card-button {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, var(--pink-1) 0%, var(--purple-1) 100%);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 8px 20px rgba(106, 17, 203, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .service-card-button:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: all 0.6s ease;
        }
        
        .service-card-button:hover:before {
            left: 100%;
        }
        
        .service-card-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(106, 17, 203, 0.6);
        }
        
        /* Service Detail Sections */
        .service-detail {
            min-height: 100vh;
            padding: 6rem 2rem;
            position: relative;
            overflow: hidden;
            display: none;
            animation: fadeIn 1s ease;
        }
        
        .service-detail.text-dark-theme .service-text h3, 
        .service-detail.text-dark-theme .service-text p, 
        .service-detail.text-dark-theme .service-title,
        .service-detail.text-dark-theme .highlights-title,
        .service-detail.text-dark-theme .other-services-title {
             
            color:#000000;
        }
        
        .service-detail.text-dark-theme .highlight-item i,
        .service-detail.text-dark-theme .other-service-item i {
             color: var(--purple-1); /* Keep icon color vibrant */
             
        }
        h5{
            color:#000000;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .service-container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }
        
        .service-title {
            font-size: 4.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            text-align: center;
            text-shadow: 3px 3px 0 rgba(0,0,0,0.1);
            animation: titleFloat 6s ease-in-out infinite;
            color: var(--light-text); /* Default for dark backgrounds */
        }
        
        .service-content {
            display: flex;
            flex-wrap: wrap;
            gap: 4rem;
            align-items: center;
            justify-content: center;
        }
        
        .service-images {
            flex: 1.2;
            min-width: 350px;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            transform: translateY(20px);
            animation: slideUp 1s ease forwards;
        }
        
        @keyframes slideUp {
            to { transform: translateY(0); }
        }
        
        .image-card {
            width: 280px;
            height: 280px;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            transition: all 0.5s ease;
            position: relative;
            transform-style: preserve-3d;
        }
        
        .image-card:hover {
            transform: translateY(-15px) rotateY(10deg) scale(1.05);
            box-shadow: 0 30px 50px rgba(0,0,0,0.3);
        }
        
        .image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }
        
        .image-card:hover img {
            transform: scale(1.2);
        }
        
        .image-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
            z-index: 2;
        }
        
        .service-text {
            flex: 1;
            color:#000000;
            min-width: 350px;
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.4);
            background: rgba(255, 255, 255, 0.8);
            transform: translateY(20px);
            animation: slideUp 1s ease 0.2s forwards;
        }
        
        .service-text h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: inherit;
        }
        
        .service-text p {
            margin-bottom: 1.5rem;
            line-height: 1.7;
            font-size: 1.1rem;
        }
        
        /* Service Highlights */
        .service-highlights {
            margin: 2.5rem 0;
            padding: 2rem;
            border-radius: 20px;
            background: rgba(255,255,255,0.6);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .highlights-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: inherit;
            text-align: center;
        }
        
        .highlights-list {
            list-style-type: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .highlight-item {
            padding: 1rem;
            background: rgba(255,255,255,0.8);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .highlight-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .highlight-item i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--pink-1);
        }
        
        /* Other Services Section */
        .other-services {
            margin-top: 4rem;
            padding: 2rem;
            border-radius: 25px;
            background: rgba(255,255,255,0.7);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .other-services-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            color: black;
        }
        
        .other-services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }
        
        .other-service-item {
            padding: 1.5rem;
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .other-service-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        
        .other-service-item i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--purple-1);
        }
        
        /* Wave Background (For Visual separation) */
        .wave-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 1;
        }
        
        .wave {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 150px;
        }
        
        /* Petals Animation (Styling kept as is) */
        .petals {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .petal {
            position: absolute;
            width: 30px;
            height: 30px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ff4d94"><path d="M12,2C13.1,2 14,2.9 14,4C14,5.1 13.1,6 12,6C10.9,6 10,5.1 10,4C10,2.9 10.9,2 12,2Z M12,20C13.1,20 14,20.9 14,22C14,23.1 13.1,24 12,24C10.9,24 10,23.1 10,22C10,20.9 10.9,20 12,20Z M4,10C2.9,10 2,10.9 2,12C2,13.1 2.9,14 4,14C5.1,14 6,13.1 6,12C6,10.9 5.1,10 4,10Z M20,10C18.9,10 18,10.9 18,12C18,13.1 18.9,14 20,14C21.1,14 22,13.1 22,12C22,10.9 21.1,10 20,10Z M15.5,7.5C14.9,6.9 14,6.9 13.4,7.5C12.8,8.1 12.8,9 13.4,9.6C14,10.2 14.9,10.2 15.5,9.6C16.1,9 16.1,8.1 15.5,7.5Z M8.5,16.5C7.9,15.9 7,15.9 6.4,16.5C5.8,17.1 5.8,18 6.4,18.6C7,19.2 7.9,19.2 8.5,18.6C9.1,18 9.1,17.1 8.5,16.5Z M15.5,16.5C14.9,15.9 14,15.9 13.4,16.5C12.8,17.1 12.8,18 13.4,18.6C14,19.2 14.9,19.2 15.5,18.6C16.1,18 16.1,17.1 15.5,16.5Z M8.5,7.5C7.9,6.9 7,6.9 6.4,7.5C5.8,8.1 5.8,9 6.4,9.6C7,10.2 7.9,10.2 8.5,9.6C9.1,9 9.1,8.1 8.5,7.5Z"/></svg>');
            opacity: 0.7;
            animation: fall linear forwards;
        }
        
        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
            }
        }
        
        /* Colorful Backgrounds for Sections */
        /* Dark Text Sections (use text-dark-theme class) */
        #birthday_party {
            background: linear-gradient(135deg, var(--yellow-1) 0%, var(--pink-2) 100%);
        }
        #wedding_planning {
            background: linear-gradient(135deg, var(--pink-3) 0%, var(--blue-2) 100%);
        }
        #hospitality {
            background: linear-gradient(135deg, var(--green-1) 0%, var(--blue-1) 100%);
        }
        #logistics {
            background: linear-gradient(135deg, var(--orange-1) 0%, var(--orange-2) 100%);
        }

        /* Light Text Sections (use default service-detail styles) */
        #events_planning {
            background: linear-gradient(135deg, var(--pink-1) 0%, var(--purple-1) 100%);
        }
        #decoration {
            background: linear-gradient(135deg, var(--blue-1) 0%, var(--green-1) 100%);
        }
        #corporate_event {
            background: linear-gradient(135deg, #78909c 0%, #546e7a 100%);
        }
        #destination_wedding {
            background: linear-gradient(135deg, var(--purple-2) 0%, var(--pink-1) 100%);
        }
        
        /* Floating Buttons (Kept as is) */
        .back-button {
            position: fixed;
            top: 30px;
            left: 30px;
            z-index: 100;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
        }
        
        .back-button.visible {
            opacity: 1;
            visibility: visible;
            animation: bounceIn 0.6s ease;
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .back-button:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        
        .back-button i {
            font-size: 1.5rem;
            color: var(--pink-1);
        }
        
        .booking-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 100;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pink-1) 0%, var(--purple-1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            animation: pulse 2s infinite, float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .booking-button:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
            animation: none;
        }
        
        .booking-button i {
            font-size: 1.8rem;
            color: white;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 77, 148, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(255, 77, 148, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 77, 148, 0);
            }
        }
        
        /* Booking Modal - Glass Effect & Smaller Size */
        .booking-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6); /* Slightly lighter overlay */
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(8px); /* Increased blur */
        }
        
        .booking-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            /* Smaller max-width */
            max-width: 450px; 
            /* Glass Effect */
            background: rgba(255, 255, 255, 0.2); 
            border-radius: 25px;
            padding: 3rem;
            width: 90%;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5); /* Light border */
            transform: scale(0.9);
            transition: transform 0.3s ease;
            color: var(--dark-text); /* Ensure form text is readable */
        }
        
        .booking-modal.active .modal-content {
            transform: scale(1);
        }
        
        /* Form Styling within Modal - IMPROVED VISIBILITY */
        .modal-title {
            color: var(--purple-1); 
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 700;
            color: #1a1a1a; /* Darker color for high visibility */
            font-size: 1.1rem;
            text-shadow: 0 1px 1px rgba(255,255,255,0.8); /* Slight shadow for lift */
        }
        
        .form-input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1px solid rgba(0,0,0,0.2); /* Slightly darker border */
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95); /* Near opaque white for better reading */
            font-weight: 500;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .form-input:focus {
            border-color: var(--pink-1);
            box-shadow: 0 0 0 4px rgba(255, 77, 148, 0.3), inset 0 1px 3px rgba(0,0,0,0.15); /* Brighter focus shadow */
            outline: none;
            background: white;
        }
        
        /* Responsive Adjustments (Kept as is) */
        @media (max-width: 1100px) {
            .service-content {
                flex-direction: column;
            }
            
            .service-images, .service-text {
                min-width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .section-title, .service-title {
                font-size: 2.8rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .image-card {
                width: 200px;
                height: 200px;
            }
        }
    </style>
</head>
<body>
    <!-- Petals Animation -->
    <div class="petals"></div>
    
    <!-- Background Color Transitions -->
    <div class="color-transition" id="colorTransition"></div>
    
    <!-- Floating Back Button -->
    <div class="back-button" id="backButton">
        <i class="fas fa-arrow-left"></i>
    </div>
    
    <!-- Floating Booking Button -->
    <div class="booking-button" id="bookingButton">
        <i class="fas fa-calendar-alt"></i>
    </div>
    
    <!-- Booking Modal (Now smaller and glass-effected) -->
    <div class="booking-modal" id="bookingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Book Our Services</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <!-- NOTE: The action URL is now handled via JavaScript for WhatsApp/Mailto sharing -->
            <form id="bookingForm" action="#" method="POST"> 
                
                <div class="form-group">
                    <label class="form-label" for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-input" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" required placeholder="john.doe@example.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="serviceType">Service Type</label>
                    <select id="serviceType" name="serviceType" class="form-input" required>
                        <option value="">Select a Service</option>
                        <option value="Events Planning">Events Planning</option>
                        <option value="Decoration">Decoration</option>
                        <option value="Birthday Party">Birthday Party</option>
                        <option value="Corporate Event">Corporate Event</option>
                        <option value="Destination Wedding">Destination Wedding</option>
                        <option value="Wedding Planning">Wedding Planning</option>
                        <option value="Hospitality">Hospitality</option>
                        <option value="Logistics">Logistics</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="eventDate">Event Date</label>
                    <input type="date" id="eventDate" name="eventDate" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="message">Additional Details</label>
                    <textarea id="message" name="message" class="form-input" rows="3" placeholder="Tell us about your event..."></textarea>
                </div>
                
                <button type="submit" style="background-color: orange;color:white;width:200px;height:50px;border-radius:10px" class="submit-button">Submit Booking Request</button>
            </form>
        </div>
    </div>
    
    <!-- Services Grid Section -->
    <section id="services-grid">
        <div class="services-container">
            <h2 class="section-title">Our Hospitality & Event Services</h2>
            <div class="services-grid">
                <!-- All 8 cards linking to their respective detail sections -->

                <div class="service-card" data-target="hospitality">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/81c784/333333?text=Hospitality';" alt="Hospitality" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Hospitality</h3>
                        <p class="service-card-description">Premium hospitality services to ensure your guests have an exceptional and memorable experience.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>

                <div class="service-card" data-target="events_planning">
                    <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/ff4d94/ffffff?text=Events+Planning';" alt="Event Planning" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Events Planning</h3>
                        <p class="service-card-description">Comprehensive event planning with Hospitality services for all occasions, ensuring every detail is perfect from concept to execution.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                
                <div class="service-card" data-target="decoration">
                    <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/4fc3f7/ffffff?text=Decoration';" alt="Decoration" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title"> Hospitality in Decoration</h3>
                        <p class="service-card-description">Transform any space with our creative and stunning decoration services that bring your vision to life.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                
                <div class="service-card" data-target="birthday_party">
                    <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/ffd54f/333333?text=Birthday+Party';" alt="Birthday Party" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Hospitality in Party Orginizing</h3>
                        <p class="service-card-description">Make birthdays extra special with our themed party planning and execution for all ages.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                
                <div class="service-card" data-target="corporate_event">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/546e7a/ffffff?text=Corporate+Event';" alt="Corporate Event" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Hospitality in Corporate Event</h3>
                        <p class="service-card-description">Professional event management for corporate functions, conferences, and business meetings.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                
                <div class="service-card" data-target="destination_wedding">
                    <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/ba68c8/ffffff?text=Destination+Wedding';" alt="Destination Wedding" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Destination Wedding</h3>
                        <p class="service-card-description">Create your dream wedding in exotic locations with our comprehensive destination wedding services.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                
                <div class="service-card" data-target="wedding_planning">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/f8bbd9/333333?text=Wedding+Planning';" alt="Wedding Planning" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Wedding Planning</h3>
                        <p class="service-card-description">Complete wedding planning services to make your special day absolutely perfect and stress-free.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
                

                
                <div class="service-card" data-target="logistics">
                    <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80" onerror="this.onerror=null; this.src='https://placehold.co/800x240/ff9800/333333?text=Logistics';" alt="Logistics" class="service-card-image">
                    <div class="service-card-content">
                        <h3 class="service-card-title">Logistics</h3>
                        <p class="service-card-description">Seamless event logistics management to ensure everything runs smoothly from setup to breakdown.</p>
                        <a class="service-card-button">Explore Service</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Service Detail Sections - All 8 -->
    
    <!-- 1. Events Planning Section (Light text on dark background) -->
    <section id="events_planning" class="service-detail text-light-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title">Events Planning</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" alt="Concept Design"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80" alt="Event Setup"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=800&q=80" alt="Coordination"></div>
                </div>
                <div class="service-text">
                    <h3>From Vision to Flawless Hospitality Execution</h3>
                    <p>Our event planning & Hospitality services transform your vision into reality. From corporate gatherings to personal celebrations, we handle every detail with precision and creativity.</p>
                    <p>We specialize in creating seamless, memorable events that exceed expectations. Our team coordinates all aspects of your event to ensure a flawless experience, giving you peace of mind.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title">Core Planning Expertise:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-lightbulb"></i><span>Concept development and theme creation</span></li>
                            <li class="highlight-item"><i class="fas fa-map-marker-alt"></i><span>Venue selection and booking</span></li>
                            <li class="highlight-item"><i class="fas fa-handshake"></i><span>Vendor management and coordination</span></li>
                            <li class="highlight-item"><i class="fas fa-chart-line"></i><span>Budget planning and management</span></li>
                            <li class="highlight-item"><i class="fas fa-clock"></i><span>Timeline creation and day-of coordination</span></li>
                            <li class="highlight-item"><i class="fas fa-users"></i><span>Guest list management and RSVP tracking</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Plan Your Event</a>
                </div>
            </div>
            
            <div class="other-services">
                <h4 class="other-services-title">Other Services You Might Like</h4>
                <div class="other-services-grid">
                    <div class="other-service-item" data-target="decoration"><i class="fas fa-palette"></i><h5>Decoration</h5></div>
                    <div class="other-service-item" data-target="hospitality"><i class="fas fa-concierge-bell"></i><h5>Hospitality</h5></div>
                    <div class="other-service-item" data-target="logistics"><i class="fas fa-truck-loading"></i><h5>Logistics</h5></div>
                    <div class="other-service-item" data-target="wedding_planning"><i class="fas fa-ring"></i><h5>Wedding Planning</h5></div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 2. Decoration Section (Light text on dark background) -->
    <section id="decoration" class="service-detail text-light-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title">Decoration</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80" alt="Event Decoration"></div>
                    <div class="image-card"><img src="assets/images/image17.jpg" alt="Floral Arrangements"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" alt="Table Settings"></div>
                </div>
                <div class="service-text">
                    <h3>Transform Your Space with Style</h3>
                    <p>Our decoration services create magical environments that captivate your guests. From luxurious floral arrangements to thematic designs, we bring your vision to life.</p>
                    <p>We specialize in creating visually stunning settings that reflect your personality and event theme. Every detail is carefully curated to ensure a cohesive and beautiful atmosphere.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title">Decoration Specialties:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-paint-brush"></i><span>Custom theme development & mood boards</span></li>
                            <li class="highlight-item"><i class="fas fa-leaf"></i><span>Premium floral arrangements and centerpieces</span></li>
                            <li class="highlight-item"><i class="fas fa-lightbulb"></i><span>Ambient lighting design and installation</span></li>
                            <li class="highlight-item"><i class="fas fa-theater-masks"></i><span>Backdrop and stage design</span></li>
                            <li class="highlight-item"><i class="fas fa-utensils"></i><span>Exquisite table settings and decor</span></li>
                            <li class="highlight-item"><i class="fas fa-sign"></i><span>Custom signage and branding</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Decorate Your Event</a>
                </div>
            </div>
            
            <div class="other-services">
                <h4 class="other-services-title">Other Services You Might Like</h4>
                <div class="other-services-grid">
                    <div class="other-service-item" data-target="events_planning"><i class="fas fa-calendar-alt"></i><h5>Events Planning</h5></div>
                    <div class="other-service-item" data-target="wedding_planning"><i class="fas fa-ring"></i><h5>Wedding Planning</h5></div>
                    <div class="other-service-item" data-target="birthday_party"><i class="fas fa-birthday-cake"></i><h5>Birthday Party</h5></div>
                    <div class="other-service-item" data-target="logistics"><i class="fas fa-truck-loading"></i><h5>Logistics</h5></div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 3. Birthday Party Section (Dark text on light background) -->
    <section id="birthday_party" class="service-detail text-dark-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title text-dark-theme">Birthday Party</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=80" alt="Birthday Decor"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80" alt="Birthday Balloons"></div>
                    <div class="image-card"><img src="assets/images/image1.jpg" alt="Birthday Cake"></div>
                </div>
                <div class="service-text">
                    <h3>The Ultimate Celebration Package</h3>
                    <p>Whether it's a sweet sixteen, a milestone 50th, or a fun kid's party, we create spectacular birthday events tailored to the honoree's wishes.</p>
                    <p>We handle everything from choosing the perfect theme and venue to securing entertainment and customizing the cake. All you need to do is show up and enjoy the celebration!</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title text-dark-theme">Birthday Highlights:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-birthday-cake"></i><span>Custom cake and dessert table design</span></li>
                            <li class="highlight-item"><i class="fas fa-magic"></i><span>Themed party decor and setup</span></li>
                            <li class="highlight-item"><i class="fas fa-gamepad"></i><span>Interactive entertainment and activities</span></li>
                            <li class="highlight-item"><i class="fas fa-gift"></i><span>Favors and guest parting gifts</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Plan Your Birthday</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 4. Corporate Event Section (Light text on dark background) -->
    <section id="corporate_event" class="service-detail text-light-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title">Corporate Event</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80" alt="Conference"></div>
                    <div class="image-card"><img src="assets/images/image4.jpg" alt="Team Building"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Gala Dinner"></div>
                </div>
                <div class="service-text">
                    <h3>Professional and Impactful Business Events</h3>
                    <p>We manage all aspects of your corporate functions, ensuring a professional atmosphere that aligns with your brand objectives. Perfect for conferences, product launches, and gala dinners.</p>
                    <p>Our focus is on seamless execution, advanced AV support, and creating environments conducive to networking and productivity. We handle the logistics so you can focus on your business goals.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title">Corporate Event & Hospitality Features:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-building"></i><span>Venue sourcing and contract negotiation</span></li>
                            <li class="highlight-item"><i class="fas fa-microphone"></i><span>Technical production and AV setup</span></li>
                            <li class="highlight-item"><i class="fas fa-cocktail"></i><span>Catering and formal dining coordination</span></li>
                            <li class="highlight-item"><i class="fas fa-users-cog"></i><span>Speaker and talent management</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Organize Corporate Event</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 5. Destination Wedding Section (Light text on dark background) -->
    <section id="destination_wedding" class="service-detail text-light-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title">Destination Wedding</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80" alt="Beach Wedding"></div>
                    <div class="image-card"><img src="assets/images/image6.jpg" alt="Exotic Reception"></div>
                    <div class="image-card"><img src="assets/images/image7.jpg" alt="Guest Travel"></div>
                </div>
                <div class="service-text">
                    <h3>Your Dream Wedding, Anywhere in the World</h3>
                    <p>Escape the ordinary with a stunning destination wedding. We specialize in coordinating weddings in exotic and romantic locations worldwide, handling all international complexities.</p>
                    <p>From legal paperwork and vendor selection abroad to personalized guest travel itineraries and local culture integration, we ensure a magical, stress-free celebration far from home.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title">Destination Services:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-globe"></i><span>International vendor and venue sourcing</span></li>
                            <li class="highlight-item"><i class="fas fa-passport"></i><span>Guest travel and accommodation management</span></li>
                            <li class="highlight-item"><i class="fas fa-plane-departure"></i><span>Hospitality for Pre-wedding event itinerary planning</span></li>
                            <li class="highlight-item"><i class="fas fa-gavel"></i><span>Local legal and license coordination</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Plan Destination Wedding</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 6. Wedding Planning Section (Dark text on light background) -->
    <section id="wedding_planning" class="service-detail text-dark-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title text-dark-theme">Wedding Planning</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80" alt="Wedding Reception"></div>
                    <div class="image-card"><img src="assets/images/image12.jpg" alt="Bridal Details"></div>
                    <div class="image-card"><img src="assets/images/image13.jpg" alt="Ceremony Arch"></div>
                </div>
                <div class="service-text">
                    <h3>The Beginning of Forever, Perfectly Planned</h3>
                    <p>We offer full-service wedding planning, ensuring your engagement season is enjoyable and your wedding day is flawless. We manage every single detail, from stationery to the last dance.</p>
                    <p>Our packages include vendor vetting, timeline management, design consultation, rehearsal dinner coordination, and full on-site management, allowing you to relax and cherish every moment.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title text-dark-theme">Comprehensive Wedding Support:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-clipboard-list"></i><span>Full planning and design consultation</span></li>
                            <li class="highlight-item"><i class="fas fa-camera"></i><span>Coordination of photography and cinematography</span></li>
                            <li class="highlight-item"><i class="fas fa-music"></i><span>Entertainment and DJ/band booking</span></li>
                            <li class="highlight-item"><i class="fas fa-truck-loading"></i><span>Setup and strike coordination</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Start Wedding Planning</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 7. Hospitality Section (Dark text on light background) -->
    <section id="hospitality" class="service-detail text-dark-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title text-dark-theme">Hospitality</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" alt="Hotel Lobby"></div>
                    <div class="image-card"><img src="assets/images/image3.jpg" alt="Guest Check-in"></div>
                    <div class="image-card"><img src="assets/images/image4.jpg" alt="Concierge"></div>
                </div>
                <div class="service-text">
                    <h3>First-Class Guest Experience Management</h3>
                    <p>Our hospitality services ensure your guests receive a warm welcome and impeccable service throughout the event. We manage accommodations, transfers, and special requests.</p>
                    <p>We provide dedicated concierge support, handle room blocks and check-in/out procedures, and organize local tours or activities to enhance the overall guest experience.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title text-dark-theme">Hospitality Services:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-bed"></i><span>Accommodation and room block management</span></li>
                            <li class="highlight-item"><i class="fas fa-shuttle-van"></i><span>Airport and inter-venue transfers</span></li>
                            <li class="highlight-item"><i class="fas fa-concierge-bell"></i><span>Dedicated guest concierge services</span></li>
                            <li class="highlight-item"><i class="fas fa-box"></i><span>Welcome gift assembly and delivery</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Enhance Guest Hospitality</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 8. Logistics Section (Dark text on light background) -->
    <section id="logistics" class="service-detail text-dark-theme">
        <div class="wave-container">
            <svg class="wave" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="rgba(255,255,255,0.2)"></path></svg>
        </div>
        
        <div class="service-container">
            <h2 class="service-title text-dark-theme">Logistics</h2>
            <div class="service-content">
                <div class="service-images">
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80" alt="Event Transport"></div>
                    <div class="image-card"><img src="assets/images/image4.jpg" alt="Security"></div>
                    <div class="image-card"><img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80" alt="Floorplan"></div>
                </div>
                <div class="service-text">
                    <h3>Seamless Operations, Invisible Planning</h3>
                    <p>Logistics is the backbone of any successful event. We meticulously manage transportation, flow, staffing, and regulatory compliance to ensure zero hiccups on the day.</p>
                    <p>Our services cover everything from setting up detailed floor plans and managing complex equipment deliveries to coordinating security staff and ensuring smooth guest ingress/egress.</p>
                    
                    <div class="service-highlights">
                        <h4 class="highlights-title text-dark-theme">Logistics Management:</h4>
                        <ul class="highlights-list">
                            <li class="highlight-item"><i class="fas fa-route"></i><span>Detailed event flow and Hospitality planning</span></li>
                            <li class="highlight-item"><i class="fas fa-shield-alt"></i><span>Security and emergency management</span></li>
                            <li class="highlight-item"><i class="fas fa-hands-helping"></i><span>Staffing and volunteer management</span></li>
                            <li class="highlight-item"><i class="fas fa-sign-in-alt"></i><span>Registration and ticketing system setup</span></li>
                        </ul>
                    </div>
                    
                    <a href="#" class="service-card-button">Manage Event Logistics Hospitality</a>
                </div>
            </div>
        </div>
    </section>
    
    <script>
        // Create falling petals
        function createPetals() {
            const petalsContainer = document.querySelector('.petals');
            const petalCount = 40;
            
            for (let i = 0; i < petalCount; i++) {
                const petal = document.createElement('div');
                petal.classList.add('petal');
                
                // Random position and size
                const size = Math.random() * 25 + 15;
                const left = Math.random() * 100;
                const delay = Math.random() * 20;
                const duration = Math.random() * 15 + 10;
                
                petal.style.width = `${size}px`;
                petal.style.height = `${size}px`;
                petal.style.left = `${left}vw`;
                petal.style.animationDelay = `${delay}s`;
                petal.style.animationDuration = `${duration}s`;
                
                petalsContainer.appendChild(petal);
            }
        }
        
        // Service navigation functionality
        function setupServiceNavigation() {
            const serviceCards = document.querySelectorAll('.service-card');
            const detailNavItems = document.querySelectorAll('.other-service-item, .service-card-button');
            const serviceDetails = document.querySelectorAll('.service-detail');
            const servicesGrid = document.getElementById('services-grid');
            const backButton = document.getElementById('backButton');
            const colorTransition = document.getElementById('colorTransition');
            
            // Map service ID to a friendly name for the form dropdown
            const serviceIdToName = {
                'events_planning': 'Events Planning',
                'decoration': 'Decoration',
                'birthday_party': 'Birthday Party',
                'corporate_event': 'Corporate Event',
                'destination_wedding': 'Destination Wedding',
                'wedding_planning': 'Wedding Planning',
                'hospitality': 'Hospitality',
                'logistics': 'Logistics'
            };

            // Get the element ID from the target attribute or parent card's data-target
            function getTargetId(element) {
                // If it's an 'a' or 'button' element, check its parent card
                if (element.tagName === 'A' || element.tagName === 'BUTTON') {
                    let parent = element.closest('.service-card');
                    if (parent) return parent.getAttribute('data-target');
                    
                    // Check if it's an "Explore Service" button inside a card
                    if (element.classList.contains('service-card-button')) {
                         parent = element.closest('.service-card');
                         return parent ? parent.getAttribute('data-target') : null;
                    }
                    
                    // Check if it's an "Other Service Item"
                    if (element.closest('.other-service-item')) {
                        return element.closest('.other-service-item').getAttribute('data-target');
                    }

                }
                // If it's a card itself
                if (element.classList.contains('service-card')) {
                    return element.getAttribute('data-target');
                }
                
                // If it's an "Other Service Item" directly
                if (element.classList.contains('other-service-item')) {
                    return element.getAttribute('data-target');
                }
                
                return null;
            }
            
            // Show service detail when card is clicked
            function showServiceDetail(targetId) {
                servicesGrid.style.display = 'none';
                serviceDetails.forEach(detail => {
                    detail.style.display = 'none';
                });
                
                const targetDetail = document.getElementById(targetId);
                if (targetDetail) {
                    targetDetail.style.display = 'block';
                    backButton.classList.add('visible');
                    
                    // Update URL hash (Crucial for deep linking)
                    window.history.pushState(null, '', `#${targetId}`);
                    
                    // Update service type in booking form
                    const serviceName = serviceIdToName[targetId];
                    if (serviceName) {
                        document.getElementById('serviceType').value = serviceName;
                    }

                    // Update background color transition
                    updateBackgroundColor(targetId);
                    window.scrollTo(0, 0); // Scroll to top of the new section
                }
            }
            
            // Update background color based on service
            function updateBackgroundColor(serviceId) {
                const serviceElement = document.getElementById(serviceId);
                if (serviceElement) {
                    // Use a slightly smoother transition by checking the CSS background property
                    const computedStyle = window.getComputedStyle(serviceElement);
                    colorTransition.style.background = computedStyle.backgroundImage || computedStyle.backgroundColor;
                    colorTransition.classList.add('active');
                }
            }
            
            // Central click handler for all service navigation elements
            function handleServiceClick(e) {
                e.preventDefault();
                let targetElement = e.target.closest('.service-card') || e.target.closest('.other-service-item');
                if (!targetElement) {
                     // Handle click on the button element inside the card
                    if (e.target.classList.contains('service-card-button')) {
                        targetElement = e.target.closest('.service-card');
                    } else if (e.target.tagName === 'H3' || e.target.tagName === 'P') {
                        // Handle click on text elements inside card
                        targetElement = e.target.closest('.service-card');
                    }
                }
                
                const targetId = getTargetId(targetElement);
                if (targetId) {
                    showServiceDetail(targetId);
                }
            }

            // Attach listeners to cards (including nested elements)
            serviceCards.forEach(card => card.addEventListener('click', handleServiceClick));

            // Attach listeners to other-service-items
            detailNavItems.forEach(item => {
                 // Check if the item is outside the main grid (like the ones in the detail pages)
                 if (item.closest('.other-services')) {
                     item.addEventListener('click', handleServiceClick);
                 } else if (item.classList.contains('service-card-button')) {
                     // Also handle the internal button clicks
                     item.addEventListener('click', handleServiceClick);
                 }
            });


            // Back button functionality
            backButton.addEventListener('click', () => {
                // Hide all service details and show services grid
                serviceDetails.forEach(detail => {
                    detail.style.display = 'none';
                });
                servicesGrid.style.display = 'block';
                backButton.classList.remove('visible');
                colorTransition.classList.remove('active');
                
                // Update URL hash to root
                window.history.pushState(null, '', window.location.pathname + window.location.search);
                window.scrollTo(0, 0);
            });
            
            // Handle URL hash on page load (for deep linking)
            function checkHash() {
                if (window.location.hash) {
                    const targetId = window.location.hash.substring(1);
                    const targetDetail = document.getElementById(targetId);
                    
                    if (targetDetail && serviceIdToName[targetId]) {
                        servicesGrid.style.display = 'none';
                        targetDetail.style.display = 'block';
                        backButton.classList.add('visible');
                        updateBackgroundColor(targetId);
                        // Update form on load
                        document.getElementById('serviceType').value = serviceIdToName[targetId];
                        window.scrollTo(0, 0); 
                    }
                }
            }

            // Check hash on load
            checkHash();

            // Handle browser back/forward buttons
            window.addEventListener('popstate', function(event) {
                // If hash is cleared (back to grid)
                if (window.location.hash === '') {
                    serviceDetails.forEach(detail => { detail.style.display = 'none'; });
                    servicesGrid.style.display = 'block';
                    backButton.classList.remove('visible');
                    colorTransition.classList.remove('active');
                } else {
                    // If going to another service detail
                    checkHash();
                }
            });
        }
        
        // Booking modal functionality
        function setupBookingModal() {
            const bookingButton = document.getElementById('bookingButton');
            const bookingModal = document.getElementById('bookingModal');
            const closeModal = document.getElementById('closeModal');
            const bookingForm = document.getElementById('bookingForm');
            
            // Open modal when booking button is clicked
            bookingButton.addEventListener('click', () => {
                bookingModal.classList.add('active');
            });
            
            // Close modal when close button is clicked
            closeModal.addEventListener('click', () => {
                bookingModal.classList.remove('active');
            });
            
            // Close modal when clicking outside the modal content
            bookingModal.addEventListener('click', (e) => {
                if (e.target === bookingModal) {
                    bookingModal.classList.remove('active');
                }
            });
            
            // Handle form submission and lead sharing (WhatsApp/Gmail)
            bookingForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // 1. Gather Data
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const serviceType = document.getElementById('serviceType').value;
                const eventDate = document.getElementById('eventDate').value;
                const message = document.getElementById('message').value;

                // 2. Construct Lead Message
                const leadMessage = `
*New B5Warriors Events Booking*

👤 *Client Name*: ${name}
📧 *Client Email*: ${email}
📅 *Event Date*: ${eventDate}
✨ *Requested Service*: ${serviceType}
📝 *Details*: ${message}
`;

                // 3. Prepare for Sharing (URL encode all message bodies)
                const encodedMessage = encodeURIComponent(leadMessage.trim());
                
                // WhatsApp Link
                const whatsappNumber = '919414644988';
                const whatsappLink = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
                
                // Email Link
                const targetEmail = 'akashverma1071999@gmail.com';
                const emailSubject = encodeURIComponent(`New Booking Request: ${serviceType} by ${name}`);
                const mailtoLink = `mailto:${targetEmail}?subject=${emailSubject}&body=${encodedMessage}`;

                // 4. Open WhatsApp and Email in new tabs
                // Note: These open attempts rely on browser pop-up permissions.
                window.open(whatsappLink, '_blank');
                window.open(mailtoLink, '_blank');

                // 5. Show Custom Success Message in Modal (replacing the form)
                const modalContent = document.querySelector('.modal-content');
                
                const successBox = document.createElement('div');
                successBox.className = 'p-6 bg-green-600 text-white rounded-xl shadow-2xl text-center font-bold transition-all duration-500 transform scale-100';
                successBox.innerHTML = `
                    <i class="fas fa-check-circle text-5xl mb-3"></i>
                    <p class="text-xl">Success!</p>
                    <p class="text-lg mt-2">The booking request for *${serviceType}* has been submitted and shared via WhatsApp/Email. Thank you!</p>
                `;
                
                modalContent.innerHTML = '';
                modalContent.appendChild(successBox);
                
                // Close modal and reload content after a delay
                setTimeout(() => {
                    bookingModal.classList.remove('active');
                    // Simple reload to reset the form for the next time
                    window.location.reload(); 
                }, 4000);

                bookingForm.reset();
            });
        }
        
        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createPetals();
            setupServiceNavigation();
            setupBookingModal();
        });
    </script>
</body>
</html> 


<?php include 'includes/footer.php';?>