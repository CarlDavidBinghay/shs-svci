<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SVCI Senior High School Supreme Student Government</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: url('img/background.jpg') center center / cover fixed;
            min-height: 100vh;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 41, 79, 0.85) 0%, rgba(15, 41, 79, 0.7) 100%);
            z-index: -1;
        }
        
        .heading-font {
            font-family: 'Montserrat', sans-serif;
        }
        
        /* Glass morphism effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        
        .glass-nav {
            background: rgba(15, 41, 79, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Animation for content */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        .animate-fade-up {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Active tab styling */
        .tab-btn.active {
            background: rgba(59, 130, 246, 0.3);
            color: #93c5fd;
            border-left: 4px solid #3b82f6;
        }
        
        /* Single Officer Card Slideshow */
        .slideshow-container {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
            height: 650px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .officer-card {
            position: absolute;
            width: 100%;
            max-width: 450px;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }
        
        .officer-card.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: all;
            z-index: 2;
        }
        
        .officer-card.prev {
            opacity: 0;
            transform: translateX(-100%) scale(0.8);
        }
        
        .officer-card.next {
            opacity: 0;
            transform: translateX(100%) scale(0.8);
        }
        
        /* Card Design */
        .card-inner {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(96, 165, 250, 0.15));
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .card-inner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .officer-photo-frame {
            width: 280px;
            height: 350px;
            margin: 0 auto 30px;
            border-radius: 25px;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            position: relative;
            z-index: 1;
        }
        
        .officer-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .social-icons {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 2;
        }
        
        .social-icon {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: scale(1.1);
            background: #3b82f6;
            color: white;
        }
        
        .officer-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            color: white;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }
        
        .officer-position {
            text-align: center;
            font-size: 1.1rem;
            color: #93c5fd;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #bfdbfe;
            font-size: 0.9rem;
        }
        
        .contact-item i {
            color: #60a5fa;
        }
        
        /* Navigation Buttons */
        .nav-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            background: rgba(59, 130, 246, 0.3);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .nav-button:hover {
            background: rgba(59, 130, 246, 0.6);
            transform: translateY(-50%) scale(1.1);
        }
        
        .prev-btn {
            left: -70px;
        }
        
        .next-btn {
            right: -70px;
        }
        
        /* Progress Bar */
        .progress-container {
            max-width: 500px;
            margin: 30px auto 20px;
        }
        
        .progress-bar-bg {
            width: 100%;
            height: 6px;
            background: rgba(59, 130, 246, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #60a5fa, #93c5fd);
            background-size: 200% 100%;
            animation: gradientShift 2s ease infinite, progressAnimation 3s linear;
            border-radius: 10px;
        }
        
        @keyframes progressAnimation {
            from { width: 0%; }
            to { width: 100%; }
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            color: #93c5fd;
            font-size: 0.9rem;
        }
        
        .pause-play-btn {
            background: rgba(59, 130, 246, 0.3);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .pause-play-btn:hover {
            background: rgba(59, 130, 246, 0.5);
        }
        
        /* Indicators */
        .indicators {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .indicator {
            width: 12px;
            height: 12px;
            background: rgba(59, 130, 246, 0.3);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .indicator.active {
            background: #3b82f6;
            width: 40px;
            border-radius: 10px;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(15, 41, 79, 0.5);
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.7);
            border-radius: 4px;
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(90deg, #3b82f6, #93c5fd, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Shine effect */
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        
        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 20%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
            transition: all 0.6s ease;
        }
        
        .shine-effect:hover::after {
            left: 140%;
        }
        
        /* Popup Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: linear-gradient(135deg, rgba(15, 41, 79, 0.95), rgba(30, 58, 138, 0.95));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            border: 2px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            transform: scale(0.9);
            transition: transform 0.3s ease;
            position: relative;
        }
        
        .modal-overlay.active .modal-content {
            transform: scale(1);
        }
        
        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }
        
        .modal-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #3b82f6, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .modal-description {
            text-align: center;
            color: #93c5fd;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            color: #bfdbfe;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .form-input, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        
        .form-textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(191, 219, 254, 0.6);
        }
        
        .modal-button {
            padding: 15px 25px;
            border-radius: 15px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
        }
        
        .modal-button.primary {
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            color: white;
        }
        
        .modal-button.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }
        
        .modal-button.primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* Success Message */
        .success-message {
            text-align: center;
            padding: 30px 20px;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(34, 197, 94, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .success-icon i {
            font-size: 40px;
            color: #22c55e;
        }
        
        .success-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #22c55e;
            margin-bottom: 10px;
        }
        
        .success-text {
            color: #93c5fd;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        
        .logo-clickable {
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .logo-clickable:hover {
            transform: scale(1.05);
        }
        
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .slideshow-container {
                max-width: 400px;
                height: 580px;
            }
            
            .card-inner {
                padding: 30px;
            }
            
            .officer-photo-frame {
                width: 240px;
                height: 300px;
            }
            
            .nav-button {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }
            
            .prev-btn {
                left: -60px;
            }
            
            .next-btn {
                right: -60px;
            }
        }
        
        @media (max-width: 992px) {
            .slideshow-container {
                max-width: 350px;
                height: 550px;
            }
            
            .officer-photo-frame {
                width: 220px;
                height: 280px;
            }
            
            .officer-name {
                font-size: 1.6rem;
            }
            
            .officer-position {
                font-size: 1rem;
            }
            
            .nav-button {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            
            .prev-btn {
                left: -50px;
            }
            
            .next-btn {
                right: -50px;
            }
        }
        
        @media (max-width: 768px) {
            /* Mobile background optimization */
            body {
                background: url('img/background.jpg') center center / cover;
                background-attachment: scroll;
            }
            
            body::before {
                background: linear-gradient(135deg, rgba(15, 41, 79, 0.9) 0%, rgba(15, 41, 79, 0.8) 100%);
            }
            
            .slideshow-container {
                max-width: 320px;
                height: 500px;
            }
            
            .officer-photo-frame {
                width: 200px;
                height: 250px;
                margin-bottom: 20px;
            }
            
            .card-inner {
                padding: 25px 20px;
                border-radius: 25px;
            }
            
            .officer-name {
                font-size: 1.4rem;
            }
            
            .officer-position {
                font-size: 0.9rem;
            }
            
            .nav-button {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            
            .prev-btn {
                left: 10px;
            }
            
            .next-btn {
                right: 10px;
            }
            
            .progress-container {
                max-width: 320px;
            }
            
            /* Hero section adjustments */
            #home h1.heading-font {
                font-size: 2.5rem;
            }
            
            #home h2 {
                font-size: 1.5rem;
            }
            
            /* Mission/Vision tabs */
            .tab-btn {
                padding: 12px 16px;
                font-size: 0.9rem;
            }
            
            /* Footer adjustments */
            footer .flex {
                flex-direction: column;
                text-align: center;
            }
            
            footer .md:text-right {
                text-align: center;
                margin-top: 20px;
            }
            
            /* Modal adjustments */
            .modal-content {
                padding: 30px 20px;
                width: 95%;
            }
            
            .modal-title {
                font-size: 1.5rem;
            }
            
            .modal-button {
                padding: 12px 20px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 640px) {
            .slideshow-container {
                max-width: 280px;
                height: 480px;
            }
            
            .officer-photo-frame {
                width: 180px;
                height: 220px;
                margin-bottom: 15px;
            }
            
            .card-inner {
                padding: 20px 15px;
                border-radius: 20px;
            }
            
            .officer-name {
                font-size: 1.3rem;
                margin-bottom: 8px;
            }
            
            .officer-position {
                font-size: 0.85rem;
                letter-spacing: 0.5px;
            }
            
            .nav-button {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }
            
            .prev-btn, .next-btn {
                position: fixed;
                bottom: 20px;
                top: auto;
                transform: none;
                background: rgba(59, 130, 246, 0.5);
            }
            
            .prev-btn {
                left: 20px;
            }
            
            .next-btn {
                right: 20px;
            }
            
            .progress-container {
                max-width: 280px;
                margin-top: 50px;
            }
            
            .progress-info {
                flex-direction: column;
                gap: 10px;
                align-items: center;
            }
            
            .indicators {
                gap: 8px;
            }
            
            .indicator {
                width: 10px;
                height: 10px;
            }
            
            .indicator.active {
                width: 30px;
            }
            
            /* Mission/Vision section adjustments */
            #mission-vision-core-values .tab-btn {
                padding: 10px 12px;
                font-size: 0.8rem;
                white-space: nowrap;
            }
            
            .tab-btn span {
                font-size: 0.8rem;
            }
            
            /* Grid layout adjustments */
            .grid-cols-1 {
                grid-template-columns: 1fr;
            }
            
            /* Hero section image adjustments */
            #home .w-80 {
                width: 250px;
                height: 250px;
            }
            
            #home .text-5xl {
                font-size: 2.2rem;
            }
            
            #home .text-2xl {
                font-size: 1.3rem;
            }
            
            /* About section adjustments */
            #about .text-5xl {
                font-size: 2rem;
            }
            
            #about .text-xl {
                font-size: 1.1rem;
            }
            
            /* Contact section grid */
            #contact .grid-cols-1.md\:grid-cols-3 {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            /* Footer text adjustments */
            footer p {
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            /* Further optimize background for very small screens */
            body {
                background: linear-gradient(135deg, rgba(15, 41, 79, 0.95) 0%, rgba(15, 41, 79, 0.85) 100%);
            }
            
            body::before {
                display: none;
            }
            
            .slideshow-container {
                max-width: 260px;
                height: 450px;
            }
            
            .officer-photo-frame {
                width: 160px;
                height: 200px;
            }
            
            .card-inner {
                padding: 15px 10px;
            }
            
            .officer-name {
                font-size: 1.2rem;
            }
            
            .officer-position {
                font-size: 0.8rem;
            }
            
            .nav-button {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
            
            .prev-btn, .next-btn {
                bottom: 10px;
            }
            
            .prev-btn {
                left: 10px;
            }
            
            .next-btn {
                right: 10px;
            }
            
            .progress-container {
                max-width: 260px;
            }
            
            /* Headings for mobile */
            h1, h2 {
                font-size: 1.8rem !important;
            }
            
            .heading-font.text-5xl {
                font-size: 2rem !important;
            }
            
            /* Hero buttons */
            #home .flex-wrap.gap-6 {
                flex-direction: column;
                gap: 15px;
            }
            
            #home .glass-card {
                padding: 15px 20px;
                text-align: center;
                justify-content: center;
            }
            
            /* Mission/Vision tabs on small screens */
            .inline-flex.glass-card {
                flex-direction: column;
                width: 100%;
            }
            
            .tab-btn {
                width: 100%;
                text-align: left;
                margin-bottom: 5px;
            }
            
            /* About section text */
            .text-lg {
                font-size: 0.95rem;
            }
            
            /* Contact section items */
            .text-center {
                padding: 0 10px;
            }
            
            /* Modal adjustments for mobile */
            .modal-content {
                padding: 25px 15px;
            }
            
            .modal-title {
                font-size: 1.3rem;
                margin-bottom: 15px;
            }
            
            .modal-description {
                font-size: 0.9rem;
                margin-bottom: 20px;
            }
            
            .form-input, .form-textarea {
                padding: 10px 14px;
                font-size: 0.9rem;
            }
            
            .modal-button {
                padding: 10px 15px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 360px) {
            .slideshow-container {
                max-width: 240px;
                height: 420px;
            }
            
            .officer-photo-frame {
                width: 140px;
                height: 180px;
            }
            
            .officer-name {
                font-size: 1.1rem;
            }
            
            .officer-position {
                font-size: 0.75rem;
            }
            
            /* Navigation */
            nav .container {
                padding-left: 10px;
                padding-right: 10px;
            }
            
            /* Text sizing for very small screens */
            body {
                font-size: 14px;
            }
            
            .text-xl {
                font-size: 1rem;
            }
            
            .text-2xl {
                font-size: 1.2rem;
            }
            
            /* Mission/Vision content */
            .md\:w-2\/5, .md\:w-3\/5 {
                width: 100% !important;
            }
            
            .md\:flex {
                flex-direction: column;
            }
            
            /* Contact icons */
            .w-20.h-20 {
                width: 60px;
                height: 60px;
            }
            
            .w-14.h-14 {
                width: 40px;
                height: 40px;
            }
        }
        
        /* Landscape orientation for mobile */
        @media (max-height: 600px) and (orientation: landscape) {
            /* Optimize background for landscape */
            body {
                background-attachment: scroll;
            }
            
            .slideshow-container {
                height: 400px;
                max-width: 350px;
            }
            
            .officer-photo-frame {
                width: 150px;
                height: 180px;
                margin-bottom: 15px;
            }
            
            .officer-name {
                font-size: 1.1rem;
            }
            
            .officer-position {
                font-size: 0.8rem;
            }
            
            .card-inner {
                padding: 20px 15px;
            }
            
            #home .min-h-screen {
                min-height: auto;
                padding-top: 100px;
                padding-bottom: 50px;
            }
            
            section {
                padding-top: 60px !important;
                padding-bottom: 60px !important;
            }
            
            .progress-container {
                margin-top: 20px;
            }
            
            /* Modal adjustments for landscape */
            .modal-content {
                max-height: 90vh;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body class="text-white">
    <!-- Popup Modal for Simple Suggestion Form -->
    <div id="suggestionModal" class="modal-overlay">
        <div class="modal-content">
            <button id="closeModal" class="modal-close">
                <i class="fas fa-times"></i>
            </button>
            
            <div id="formContent">
                <h2 class="modal-title">Send Your Suggestion</h2>
                
                <div class="modal-description">
                    <p>Share your suggestions, ideas, or feedback with the SSG Officers.</p>
                </div>
                
                <form id="suggestionForm">
                    <div class="form-group">
                        <label for="suggestionTitle" class="form-label">Title</label>
                        <input type="text" id="suggestionTitle" class="form-input" placeholder="Enter a title for your suggestion" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="suggestionMessage" class="form-label">Message *</label>
                        <textarea id="suggestionMessage" class="form-textarea" placeholder="Type your suggestion here..." required></textarea>
                    </div>
                    
                    <button type="submit" class="modal-button primary" id="submitSuggestion">
                        <i class="fas fa-paper-plane"></i>
                        <span>Submit Suggestion</span>
                    </button>
                </form>
            </div>
            
            <div id="successContent" class="success-message" style="display: none;">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="success-title">Thank You!</h3>
                <p class="success-text">Your suggestion has been submitted successfully. The SSG Officers will review it.</p>
                <button id="newSuggestion" class="modal-button primary">
                    <i class="fas fa-plus"></i>
                    <span>Submit Another Suggestion</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="glass-nav fixed w-full z-50 py-4">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3 logo-clickable" id="logoButton">
                    <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-blue-400 shadow-lg animate-float">
                        <img src="/img/logo.jpg" alt="SVCI-SHS SSG Logo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="heading-font text-xl font-bold">SVCI-SHS SSG</h1>
                        <p class="text-xs text-blue-300">Supreme Student Government</p>
                    </div>
                </div>
                
                <button id="mobile-menu-button" class="md:hidden text-2xl text-blue-300 hover:text-blue-200 transition">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="#about" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-info-circle"></i>
                        <span>About</span>
                    </a>
                    <a href="#mission-vision-core-values" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-bullseye"></i>
                        <span>Vision Mission & Core Values</span>
                    </a>
                    <a href="#officers" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-users"></i>
                        <span>Officers</span>
                    </a>
                    <a href="#contact" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-envelope"></i>
                        <span>Contact</span>
                    </a>
                    <a href="all-officers.php" class="font-medium hover:text-blue-300 transition flex items-center space-x-2 shine-effect">
                        <i class="fas fa-users"></i>
                        <span>All Officers</span>
                    </a>
                </div>
            </div>
            
            <div id="mobile-menu" class="hidden md:hidden mt-6 pb-4">
                <div class="flex flex-col space-y-4">
                    <a href="#home" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-home mr-3"></i>Home
                    </a>
                    <a href="#about" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-info-circle mr-3"></i>About
                    </a>
                    <a href="#mission-vision" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-bullseye mr-3"></i>Mission & Vision
                    </a>
                    <a href="#officers" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-users mr-3"></i>Officers
                    </a>
                    <a href="#contact" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-envelope mr-3"></i>Contact
                    </a>
                    <a href="all-officers.php" class="font-medium hover:text-blue-300 transition py-2 border-l-4 border-transparent hover:border-blue-400 pl-4">
                        <i class="fas fa-users mr-3"></i>All Officers
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center pt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-up">
                    <div class="inline-block mb-6 px-4 py-2 glass-card rounded-full">
                        <span class="text-blue-300">
                            <i class="fas fa-star mr-2"></i> Academic Year 2025-2026
                        </span>
                    </div>
                    <h1 class="heading-font text-5xl md:text-7xl font-bold mb-6 leading-tight">
                        <span class="gradient-text">SVCI</span> <br>
                        <span class="text-4xl md:text-6xl">Senior High School</span>
                    </h1>
                    <h2 class="text-2xl md:text-3xl font-bold mb-8 text-blue-200">Supreme Student Government</h2>
                    <p class="text-xl mb-10 text-blue-100 leading-relaxed">
                        Leading with integrity, serving with compassion, and empowering the Vincentian community through dedicated student governance.
                    </p>
                    <div class="flex flex-wrap gap-6">
                        <a href="#mission-vision-core-values" class="glass-card px-8 py-4 rounded-xl font-bold hover:bg-blue-500/20 transition-all duration-300 flex items-center space-x-3 group shine-effect">
                            <i class="fas fa-bullseye text-blue-400 group-hover:scale-110 transition"></i>
                            <span>Our Mission Vision & Core Values</span>
                        </a>
                        <a href="#officers" class="glass-card border border-blue-400/30 px-8 py-4 rounded-xl font-bold hover:bg-blue-400/10 transition-all duration-300 flex items-center space-x-3 group shine-effect">
                            <i class="fas fa-users text-blue-400 group-hover:scale-110 transition"></i>
                            <span>Meet Our Officers</span>
                        </a>
                    </div>
                </div>
                
                <div class="flex justify-center animate-fade-up" style="animation-delay: 0.3s">
                    <div class="relative">
                        <div class="w-80 h-80 md:w-96 md:h-96 rounded-full overflow-hidden border-4 border-blue-400/50 shadow-2xl animate-float">
                            <img src="/img/logo.jpg" alt="SVCI-SHS SSG Logo" class="w-full h-full object-cover">
                        </div>
                        
                        <div class="absolute -top-4 -right-4 w-24 h-24 border-4 border-blue-400/30 rounded-full animate-float" style="animation-delay: 1s"></div>
                        <div class="absolute -bottom-6 -left-6 w-20 h-20 border-4 border-blue-400/20 rounded-full animate-float" style="animation-delay: 1.5s"></div>
                        
                        <div class="absolute -bottom-12 left-1/2 transform -translate-x-1/2 glass-card px-6 py-3 rounded-full whitespace-nowrap">
                            <p class="text-sm font-medium">
                                <span class="italic">"Upholding Vincentian Values"</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-up">
                <h2 class="heading-font text-5xl font-bold mb-6 white-text">About Our Organization</h2>
                <div class="w-32 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-white-200 max-w-3xl mx-auto">
                    Discover the heart of our student-led governance and our commitment to the Vincentian community.
                </p>
            </div>
            
            <div class="max-w-5xl mx-auto animate-fade-up" style="animation-delay: 0.2s">
                <div class="glass-card rounded-3xl p-8 md:p-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                        <div>
                            <h3 class="text-3xl font-bold mb-6">SVCI Senior High School <span class="gradient-text">Supreme Student Government</span></h3>
                            <p class="text-lg mb-6 text-blue-100 leading-relaxed text-justify">
                                The <span class="font-bold text-blue-300">Supreme Student Government of the Senior High School Department of St. Vincent's College Inc.</span>, imploring the aid of Almighty God, we are called to serve a community of Vincentians, fully aware of our duties and responsibilities to God, to San Vicente Ferrer, to the school, as well as to our Oath of Office. We hereby promulgate this Constitution and By-Laws as a declaration of our full service to bring camaraderie among all members of the campus, to protect and defend our rights as student leaders, to preserve the image of the school and our fellow Vincentians, and to uphold our duties by deterring future inconsistencies.
                            </p>
                        </div>
                        <div class="flex justify-center">
                            <div class="w-64 h-64 rounded-2xl overflow-hidden border-4 border-blue-400/50 shadow-xl">
                                <img src="img/picture.jpg" alt="About SSG" class="w-full h-full object-cover">
                                <div class="w-full h-full bg-gradient-to-br from-blue-800/50 to-blue-600/50 flex items-center justify-center">
                                    <i class="fas fa-university text-6xl text-blue-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section id="mission-vision-core-values" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-up">
                <h2 class="heading-font text-5xl font-bold mb-6 gradient-text">Our Mission, Vision & Core Values</h2>
                <div class="w-32 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-blue-200 max-w-3xl mx-auto">
                    The guiding principles that drive our organization to serve the Vincentian community with excellence and integrity.
                </p>
            </div>
            
            <div class="flex justify-center mb-12 animate-fade-up" style="animation-delay: 0.1s">
                <div class="inline-flex rounded-xl glass-card p-1 flex-wrap justify-center">
                    <button id="vision-tab" class="tab-btn active py-4 px-8 font-bold rounded-lg transition flex items-center space-x-3">
                        <i class="fas fa-eye"></i>
                        <span>Vision</span>
                    </button>
                    <button id="mission-tab" class="tab-btn py-4 px-8 font-bold rounded-lg transition flex items-center space-x-3">
                        <i class="fas fa-bullseye"></i>
                        <span>Mission</span>
                    </button>
                    <button id="core-values-tab" class="tab-btn py-4 px-8 font-bold rounded-lg transition flex items-center space-x-3">
                        <i class="fas fa-heart"></i>
                        <span>Core Values</span>
                    </button>
                </div>
            </div>
            
            <div class="max-w-5xl mx-auto">
                <!-- Vision Content -->
                <div id="vision-content" class="tab-content animate-fade-up">
                    <div class="glass-card rounded-3xl overflow-hidden">
                        <div class="md:flex">
                            <div class="md:w-2/5 bg-gradient-to-br from-blue-900/80 to-blue-700/80 p-10 flex flex-col justify-center">
                                <div class="text-center">
                                    <div class="w-24 h-24 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                        <i class="fas fa-eye text-5xl text-blue-300"></i>
                                    </div>
                                    <h3 class="heading-font text-3xl font-bold text-white mb-4">Our Vision</h3>
                                    <p class="text-blue-200">Inspiring our future, shaping our legacy</p>
                                </div>
                            </div>
                            <div class="md:w-3/5 p-10">
                                <div class="bg-gradient-to-r from-blue-900/30 to-blue-800/30 p-8 rounded-2xl border-l-4 border-blue-400">
                                    <p class="text-xl italic text-blue-100 leading-relaxed text-justify">
                                        St. Vincent's College Incorporated, a Diocesan Catholic School, envisions a <span class="font-bold text-blue-300">FULLY INTEGRATED PERSON</span> guided by love, truth and freedom in the service of God, Country and People.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mission Content -->
                <div id="mission-content" class="tab-content hidden animate-fade-up">
                    <div class="glass-card rounded-3xl overflow-hidden">
                        <div class="md:flex">
                            <div class="md:w-2/5 bg-gradient-to-br from-blue-900/80 to-blue-700/80 p-10 flex flex-col justify-center">
                                <div class="text-center">
                                    <div class="w-24 h-24 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                        <i class="fas fa-bullseye text-5xl text-blue-300"></i>
                                    </div>
                                    <h3 class="heading-font text-3xl font-bold text-white mb-4">Our Mission</h3>
                                    <p class="text-blue-200">Guiding our actions, defining our purpose</p>
                                </div>
                            </div>
                            <div class="md:w-3/5 p-10">
                                <p class="text-xl text-blue-100 mb-8 text-justify">
                                    St. Vincent's College Incorporated Basic Education Department through its Catholic Christian ideals commits itself to the tasks of:
                                </p>
                                <ul class="space-y-5">
                                    <li class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center mr-4 flex-shrink-0">
                                            <i class="fas fa-check text-blue-300"></i>
                                        </div>
                                        <span class="text-lg text-justify">Pursuing excellent and globally competitive Basic Education for young men and women who will contribute to the total development of the family, human society and the church;</span>
                                    </li>
                                    <li class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center mr-4 flex-shrink-0">
                                            <i class="fas fa-check text-blue-300"></i>
                                        </div>
                                        <span class="text-lg text-justify">Integrating the motto <span class="font-bold italic text-blue-300">"Veritas Liberabit Vos"</span> and the values of Saint Vincent Ferrer in teaching and service to the community especially to the least privileged; and</span>
                                    </li>
                                    <li class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center mr-4 flex-shrink-0">
                                            <i class="fas fa-check text-blue-300"></i>
                                        </div>
                                        <span class="text-lg text-justify">Molding the character of Basic Education students committed to the life and teachings of Jesus Christ.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Core Values Content -->
                <div id="core-values-content" class="tab-content hidden animate-fade-up">
                    <div class="glass-card rounded-3xl overflow-hidden">
                        <div class="md:flex">
                            <div class="md:w-2/5 bg-gradient-to-br from-blue-900/80 to-blue-700/80 p-10 flex flex-col justify-center">
                                <div class="text-center">
                                    <div class="w-24 h-24 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                        <i class="fas fa-heart text-5xl text-red-400"></i>
                                    </div>
                                    <h3 class="heading-font text-3xl font-bold text-white mb-4">Our Core Values</h3>
                                    <p class="text-blue-200">Living with passion and purpose</p>
                                </div>
                            </div>
                            <div class="md:w-3/5 p-10">
                                <h4 class="font-bold text-2xl text-blue-300 mb-8">Passion for:</h4>
                                <div class="space-y-6">
                                    <div class="glass-card p-6 rounded-xl">
                                        <div class="flex items-start">
                                            <div class="w-16 h-16 rounded-full bg-purple-500/20 flex items-center justify-center mr-6 flex-shrink-0">
                                                <i class="fas fa-star text-3xl text-purple-400"></i>
                                            </div>
                                            <div>
                                                <h5 class="font-bold text-2xl text-white mb-2">Sapientia</h5>
                                                <p class="text-blue-200">Striving for the highest standards in all we do</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="glass-card p-6 rounded-xl">
                                        <div class="flex items-start">
                                            <div class="w-16 h-16 rounded-full bg-blue-500/20 flex items-center justify-center mr-6 flex-shrink-0">
                                                <i class="fas fa-hands-helping text-3xl text-blue-400"></i>
                                            </div>
                                            <div>
                                                <h5 class="font-bold text-2xl text-white mb-2">Magis</h5>
                                                <p class="text-blue-200">Serving with heart and dedication to others</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="glass-card p-6 rounded-xl">
                                        <div class="flex items-start">
                                            <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center mr-6 flex-shrink-0">
                                                <i class="fas fa-award text-3xl text-green-400"></i>
                                            </div>
                                            <div>
                                                <h5 class="font-bold text-2xl text-white mb-2">Spiritus</h5>
                                                <p class="text-blue-200">Building discipline and integrity in every Vincentian</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Officers Section - Single Card Slideshow -->
    <section id="officers" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-up">
                <h2 class="heading-font text-5xl font-bold mb-6 gradient-text">Meet Our Officers</h2>
                <div class="w-32 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-blue-200 max-w-3xl mx-auto">
                    The dedicated student leaders serving the Vincentian community for Academic Year 2025-2026.
                </p>
            </div>
            
            <!-- Slideshow Container -->
            <div class="slideshow-container">
                <!-- Officer Cards -->
                <!-- Officer 1 - President -->
                  <div class="officer-card active" data-index=".1">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/0.png" alt="JUMBIE T. BANDA">
                        </div>
                        <div class="officer-name">JUMBIE T. BANDA</div>
                        <div class="officer-position">SSG Adviser</div>
                    </div>
                </div>

                <div class="officer-card active" data-index="0">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/1.png" alt="ELYSSA MAY E. BALLADARES">
                        </div>
                        <div class="officer-name">ELYSSA MAY E. BALLADARES</div>
                        <div class="officer-position">President</div>
                    </div>
                </div>
                
                <!-- Officer 2 - Vice President -->
                <div class="officer-card" data-index="1">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/2.png" alt="JANELLE C. CAGATAN">
                        </div>
                        <div class="officer-name">JANELLE C. CAGATAN</div>
                        <div class="officer-position">Vice President</div>
                    </div>
                </div>
                
                <!-- Officer 3 - Secretary -->
                <div class="officer-card" data-index="2">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/3.png" alt="MIEL KYLA M. JALOSJOS">
                        </div>
                        <div class="officer-name">MIEL KYLA M. JALOSJOS</div>
                        <div class="officer-position">Secretary</div>
                    </div>
                </div>
                
                <!-- Officer 4 - Treasurer -->
                <div class="officer-card" data-index="3">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/4.png" alt="CHRISTLYN DAWN P. BUCTUAN">
                        </div>
                        <div class="officer-name">CHRISTLYN DAWN P. BUCTUAN</div>
                        <div class="officer-position">Treasurer</div>
                    </div>
                </div>

                <!-- Officer 5 - Auditor -->
                <div class="officer-card" data-index="4">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/5.png" alt="KRIZZA JOY M. DIONALDO">
                        </div>
                        <div class="officer-name">KRIZZA JOY M. DIONALDO</div>
                        <div class="officer-position">Auditor</div>
                    </div>
                </div>
                
                <!-- Officer 6 - PIO -->
                <div class="officer-card" data-index="5">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/6.png" alt="CHARLIZE N. DARUNDAY">
                        </div>
                        <div class="officer-name">CHARLIZE N. DARUNDAY</div>
                        <div class="officer-position">Press Information Officer</div>
                    </div>
                </div>
                
                <!-- Officer 7 - PIO -->
                <div class="officer-card" data-index="6">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/7.png" alt="HANNA GRACE B. ESCUADRO">
                        </div>
                        <div class="officer-name">HANNA GRACE B. ESCUADRO</div>
                        <div class="officer-position">Press Information Officer</div>
                    </div>
                </div>
                
                <!-- Officer 8 - Grade 12 Rep -->
                <div class="officer-card" data-index="7">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/8.png" alt="KC T. OCHOTORENA">
                        </div>
                        <div class="officer-name">KC T. OCHOTORENA</div>
                        <div class="officer-position">Business and Social Manager</div>
                    </div>
                </div>
                
                <!-- Officer 9 - Grade 11 Rep -->
                <div class="officer-card" data-index="8">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/9.png" alt="FRANCINE S. CASTAÑARES">
                        </div>
                        <div class="officer-name">FRANCINE S. CASTAÑARES</div>
                        <div class="officer-position">Business and Social Manager</div>
                    </div>
                </div>
                
                <!-- Officer 10 - Activity Coordinator -->
                <div class="officer-card" data-index="9">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/10.png" alt="JESSE LLOYD C. SILAGA">
                        </div>
                        <div class="officer-name">JESSE LLOYD C. SILAGA</div>
                        <div class="officer-position">Sergeant-at-Arms</div>
                    </div>
                </div>
                
                <!-- Officer 11 - Peace Officer -->
                <div class="officer-card" data-index="10">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/11.png" alt="ALEXA MAY S. LABONG">
                        </div>
                        <div class="officer-name">ALEXA MAY S. LABONG</div>
                        <div class="officer-position">Sergeant-at-Arms</div>
                    </div>
                </div>

                <!-- Officer 11 - Peace Officer -->
                <div class="officer-card" data-index="11">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/12.png" alt="MARGARETTE ISLA B. BIHAG">
                        </div>
                        <div class="officer-name">MARGARETTE ISLA B. BIHAG</div>
                        <div class="officer-position">12 - STEM Representative</div>
                    </div>
                </div>

                <!-- Officer 12 - Peace Officer -->
                <div class="officer-card" data-index="12">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/13.png" alt="CRIS XYZIAN L. TUMPAG">
                        </div>
                        <div class="officer-name">CRIS XYZIAN L. TUMPAG</div>
                        <div class="officer-position">12 - STEM Representative</div>
                    </div>
                </div>

                <!-- Officer 13 - Peace Officer -->
                <div class="officer-card" data-index="13">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/14.png" alt="KIAN VINCENT F. CALAGO">
                        </div>
                        <div class="officer-name">KIAN VINCENT F. CALAGO</div>
                        <div class="officer-position">12 - HUMSS Representative</div>
                    </div>
                </div>

                <!-- Officer 14 - Peace Officer -->
                <div class="officer-card" data-index="14">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/15.png" alt="CLENIE MAY A. CO">
                        </div>
                        <div class="officer-name">CLENIE MAY A. CO</div>
                        <div class="officer-position">12 - ABM Representative</div>
                    </div>
                </div>

                <!-- Officer 15 - Peace Officer -->
                <div class="officer-card" data-index="15">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/16.png" alt="JANMICHELLE MARGAUX D. TIGLAO">
                        </div>
                        <div class="officer-name">JANMICHELLE MARGAUX D. TIGLAO</div>
                        <div class="officer-position">11 - Science Medicine Representative</div>
                    </div>
                </div>

                <!-- Officer 16 - Peace Officer -->
                <div class="officer-card" data-index="16">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/17.png" alt="PRINCESS EIA JZL J. OMANDAM">
                        </div>
                        <div class="officer-name">PRINCESS EIA JZL J. OMANDAM</div>
                        <div class="officer-position">11 - Science Engineering Representative</div>
                    </div>
                </div>


                <!-- Officer 17 - Peace Officer -->
                <div class="officer-card" data-index="17">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/18.png" alt="KRISTINE T. SAGAN">
                        </div>
                        <div class="officer-name">KRISTINE T. SAGAN</div>
                        <div class="officer-position">11 - Social Science Representative</div>
                    </div>
                </div>


                <!-- Officer 18 - Peace Officer -->
                <div class="officer-card" data-index="18">
                    <div class="card-inner">
                        <div class="officer-photo-frame">
                            <img src="/img/id/19.png" alt="MARIA SOPHIA O. LAÑOSO">
                        </div>
                        <div class="officer-name">MARIA SOPHIA O. LAÑOSO</div>
                        <div class="officer-position">11 - Business and Entrepreneurship Representative</div>
                    </div>
                </div>

                
                
                <!-- Navigation Buttons -->
                <button class="nav-button prev-btn" id="prev-officer">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <button class="nav-button next-btn" id="next-officer">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <!-- Progress Container -->
            <div class="progress-container">
                <div class="progress-bar-bg">
                    <div class="progress-bar" id="progress-bar"></div>
                </div>
                
                <div class="progress-info">
                    <span>Officer <span id="current-slide">1</span> of <span id="total-slides">20</span></span>
                    <button class="pause-play-btn" id="pause-play">
                        <i class="fas fa-pause"></i>
                        <span id="pause-play-text">Pause</span>
                    </button>
                </div>
                
                <!-- Indicators -->
                <div class="indicators" id="indicators"></div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-fade-up">
                <h2 class="heading-font text-5xl font-bold mb-6 gradient-text">Contact Us</h2>
                <div class="w-32 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-blue-200 max-w-3xl mx-auto">
                    Get in touch with the SVCI Senior High School Supreme Student Government
                </p>
            </div>
            
            <div class="max-w-6xl mx-auto animate-fade-up" style="animation-delay: 0.2s">
                <div class="glass-card rounded-3xl p-10">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-map-marker-alt text-3xl text-blue-300"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Location</h3>
                            <p class="text-blue-200">Basic Education Campus, Padre Ramon</p>
                            <p class="text-blue-200">Street, Estaka, Dipolog City 7100 Philippines</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-envelope text-3xl text-blue-300"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Email</h3>
                            <p class="text-blue-200">svcissgshs@gmail.com</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full bg-blue-800/50 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-hashtag text-3xl text-blue-300"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Social Media</h3>
                            <div class="flex justify-center space-x-6 mt-6">
                                <a href="https://www.facebook.com/svcishs" class="w-14 h-14 rounded-full bg-blue-800/50 flex items-center justify-center hover:bg-blue-700/70 transition transform hover:scale-110">
                                    <i class="fab fa-facebook-f text-2xl text-blue-300"></i>
                                </a>
                                <a href="https://www.instagram.com/svci.shs.ssg2025/" class="w-14 h-14 rounded-full bg-blue-800/50 flex items-center justify-center hover:bg-blue-700/70 transition transform hover:scale-110">
                                    <i class="fab fa-instagram text-2xl text-pink-400"></i>
                                </a>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-blue-800/30">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-8 md:mb-0">
                    <div class="flex items-center space-x-4 mb-6 cursor-pointer hover:opacity-80 transition-opacity logo-clickable" id="footerLogoButton">
                        <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-blue-400">
                            <img src="/img/logo.jpg" alt="SVCI-SHS SSG Logo" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="heading-font text-xl font-bold">SVCI-SHS SSG</h3>
                            <p class="text-sm text-blue-300">Supreme Student Government</p>
                        </div>
                    </div>
                    <p class="text-blue-300 text-lg max-w-md italic">
                        <i class="fas fa-quote-left text-blue-400 mr-2"></i>
                        Upholding Vincentian Values
                        <i class="fas fa-quote-right text-blue-400 ml-2"></i>
                    </p>
                    <p class="text-blue-400 mt-2">Academic Year 2025-2026</p>
                </div>
                
                <div class="text-center md:text-right">
                    <p class="text-blue-300 text-lg">© 2024 SVCI Senior High School SSG</p>
                    <p class="text-blue-400 mt-2">All rights reserved</p>
                    <p class="text-blue-500 text-sm mt-4">Designed with love for the Vincentian community</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        class OfficerSlideshow {
            constructor() {
                this.cards = document.querySelectorAll('.officer-card');
                this.prevBtn = document.getElementById('prev-officer');
                this.nextBtn = document.getElementById('next-officer');
                this.pausePlayBtn = document.getElementById('pause-play');
                this.pausePlayText = document.getElementById('pause-play-text');
                this.pausePlayIcon = this.pausePlayBtn.querySelector('i');
                this.progressBar = document.getElementById('progress-bar');
                this.currentSlideSpan = document.getElementById('current-slide');
                this.totalSlidesSpan = document.getElementById('total-slides');
                this.indicatorsContainer = document.getElementById('indicators');
                
                this.currentIndex = 0;
                this.totalSlides = this.cards.length;
                this.autoPlayInterval = null;
                this.progressInterval = null;
                this.isPaused = false;
                this.slideDuration = 3000; // 3 seconds
                this.progressDuration = 3000; // 3 seconds
                
                this.init();
            }
            
            init() {
                // Set total slides
                this.totalSlidesSpan.textContent = this.totalSlides;
                
                // Create indicators
                this.createIndicators();
                
                // Update initial display
                this.updateDisplay();
                
                // Event listeners
                this.prevBtn.addEventListener('click', () => this.prevSlide());
                this.nextBtn.addEventListener('click', () => this.nextSlide());
                this.pausePlayBtn.addEventListener('click', () => this.togglePause());
                
                // Start autoplay
                this.startAutoPlay();
                
                // Pause on hover
                const slideshowContainer = document.querySelector('.slideshow-container');
                slideshowContainer.addEventListener('mouseenter', () => {
                    if (!this.isPaused) {
                        this.stopAutoPlay();
                    }
                });
                slideshowContainer.addEventListener('mouseleave', () => {
                    if (!this.isPaused) {
                        this.startAutoPlay();
                    }
                });
            }
            
            createIndicators() {
                for (let i = 0; i < this.totalSlides; i++) {
                    const indicator = document.createElement('div');
                    indicator.className = 'indicator';
                    if (i === 0) indicator.classList.add('active');
                    indicator.addEventListener('click', () => this.goToSlide(i));
                    this.indicatorsContainer.appendChild(indicator);
                }
            }
            
            updateDisplay() {
                // Update cards
                this.cards.forEach((card, index) => {
                    card.classList.remove('active', 'prev', 'next');
                    
                    if (index === this.currentIndex) {
                        card.classList.add('active');
                    } else if (index < this.currentIndex) {
                        card.classList.add('prev');
                    } else {
                        card.classList.add('next');
                    }
                });
                
                // Update current slide number
                this.currentSlideSpan.textContent = this.currentIndex + 1;
                
                // Update indicators
                const indicators = this.indicatorsContainer.querySelectorAll('.indicator');
                indicators.forEach((indicator, index) => {
                    indicator.classList.toggle('active', index === this.currentIndex);
                });
                
                // Reset and restart progress bar
                this.resetProgressBar();
            }
            
            nextSlide() {
                this.currentIndex = (this.currentIndex + 1) % this.totalSlides;
                this.updateDisplay();
                this.restartAutoPlay();
            }
            
            prevSlide() {
                this.currentIndex = (this.currentIndex - 1 + this.totalSlides) % this.totalSlides;
                this.updateDisplay();
                this.restartAutoPlay();
            }
            
            goToSlide(index) {
                this.currentIndex = index;
                this.updateDisplay();
                this.restartAutoPlay();
            }
            
            startAutoPlay() {
                this.stopAutoPlay(); // Clear any existing intervals
                
                this.autoPlayInterval = setInterval(() => {
                    this.nextSlide();
                }, this.slideDuration);
                
                this.startProgressBar();
            }
            
            stopAutoPlay() {
                if (this.autoPlayInterval) {
                    clearInterval(this.autoPlayInterval);
                    this.autoPlayInterval = null;
                }
                
                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                    this.progressInterval = null;
                }
            }
            
            restartAutoPlay() {
                if (!this.isPaused) {
                    this.stopAutoPlay();
                    this.startAutoPlay();
                }
            }
            
            togglePause() {
                this.isPaused = !this.isPaused;
                
                if (this.isPaused) {
                    this.stopAutoPlay();
                    this.pausePlayIcon.className = 'fas fa-play';
                    this.pausePlayText.textContent = 'Play';
                } else {
                    this.startAutoPlay();
                    this.pausePlayIcon.className = 'fas fa-pause';
                    this.pausePlayText.textContent = 'Pause';
                }
            }
            
            startProgressBar() {
                // Reset progress bar
                this.progressBar.style.animation = 'none';
                this.progressBar.offsetHeight; // Trigger reflow
                this.progressBar.style.animation = `progressAnimation ${this.progressDuration}ms linear`;
            }
            
            resetProgressBar() {
                this.progressBar.style.animation = 'none';
                this.progressBar.offsetHeight; // Trigger reflow
                if (!this.isPaused) {
                    this.progressBar.style.animation = `progressAnimation ${this.progressDuration}ms linear`;
                }
            }
        }
        
        // Initialize slideshow when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            const slideshow = new OfficerSlideshow();
            
            // Modal functionality
            const suggestionModal = document.getElementById('suggestionModal');
            const logoButton = document.getElementById('logoButton');
            const footerLogoButton = document.getElementById('footerLogoButton');
            const closeModal = document.getElementById('closeModal');
            const suggestionForm = document.getElementById('suggestionForm');
            const submitSuggestion = document.getElementById('submitSuggestion');
            const newSuggestion = document.getElementById('newSuggestion');
            const formContent = document.getElementById('formContent');
            const successContent = document.getElementById('successContent');
            
            // Open modal when clicking logo in header
            if (logoButton) {
                logoButton.addEventListener('click', () => {
                    suggestionModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    // Reset form
                    suggestionForm.reset();
                    // Reset to show form content
                    formContent.style.display = 'block';
                    successContent.style.display = 'none';
                });
            }
            
            // Open modal when clicking logo in footer
            if (footerLogoButton) {
                footerLogoButton.addEventListener('click', () => {
                    suggestionModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    // Reset form
                    suggestionForm.reset();
                    // Reset to show form content
                    formContent.style.display = 'block';
                    successContent.style.display = 'none';
                });
            }
            
            // Close modal
            if (closeModal) {
                closeModal.addEventListener('click', () => {
                    suggestionModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            }
            
            // Close modal when clicking outside
            suggestionModal.addEventListener('click', (e) => {
                if (e.target === suggestionModal) {
                    suggestionModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Handle form submission
           // In your HTML JavaScript section, replace the form submit handler with this:

if (suggestionForm) {
    suggestionForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Get form data
        const title = document.getElementById('suggestionTitle').value;
        const message = document.getElementById('suggestionMessage').value;
        
        if (!message.trim()) {
            alert("Please enter your suggestion message.");
            return;
        }
        
        // Disable submit button and show loading
        submitSuggestion.disabled = true;
        const originalText = submitSuggestion.innerHTML;
        submitSuggestion.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Submitting...</span>';
        
        try {
            // USE YOUR WEB APP URL
            const scriptURL = 'https://script.google.com/macros/s/AKfycbyHojZL-Lrh4QNwzhS3lD-lgVVySmssCCOvbtQwZXkQHV2s3kzYqOVRNGq6SMWHju_L/exec';
            
            console.log('Submitting to:', scriptURL);
            console.log('Data:', { title, message });
            
            const response = await fetch(scriptURL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    title: title,
                    message: message
                })
            });
            
            console.log('Response received:', response);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const result = await response.json();
            console.log('Result:', result);
            
            if (result.success) {
                // Show success message
                formContent.style.display = 'none';
                successContent.style.display = 'block';
                
                // Clear form
                suggestionForm.reset();
                
                console.log('Success:', result.message);
            } else {
                throw new Error(result.error || 'Submission failed');
            }
            
        } catch (error) {
            console.error('Error submitting suggestion:', error);
            
            // Try alternative GET method if POST fails
            console.log('Trying alternative method...');
            await submitViaGET(title, message);
            
        } finally {
            // Reset button state
            submitSuggestion.disabled = false;
            submitSuggestion.innerHTML = originalText;
        }
    });
}

// Alternative GET method
async function submitViaGET(title, message) {
    return new Promise((resolve) => {
        const encodedTitle = encodeURIComponent(title);
        const encodedMessage = encodeURIComponent(message);
        const url = `https://script.google.com/macros/s/AKfycbyHojZL-Lrh4QNwzhS3lD-lgVVySmssCCOvbtQwZXkQHV2s3kzYqOVRNGq6SMWHju_L/exec?title=${encodedTitle}&message=${encodedMessage}`;
        
        console.log('Submitting via GET:', url);
        
        // Create invisible iframe
        const iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = url;
        document.body.appendChild(iframe);
        
        // Show success after a delay
        setTimeout(() => {
            document.body.removeChild(iframe);
            formContent.style.display = 'none';
            successContent.style.display = 'block';
            suggestionForm.reset();
            console.log('Submitted via GET method');
            resolve(true);
        }, 1500);
    });
}
            
            // Handle "Submit Another Suggestion" button
            if (newSuggestion) {
                newSuggestion.addEventListener('click', () => {
                    // Reset form and show form content
                    suggestionForm.reset();
                    formContent.style.display = 'block';
                    successContent.style.display = 'none';
                });
            }
            
            // Mobile menu toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                    mobileMenuButton.innerHTML = mobileMenu.classList.contains('hidden') 
                        ? '<i class="fas fa-bars"></i>' 
                        : '<i class="fas fa-times"></i>';
                });
            }
            
            // Tab switching functionality
            const missionTab = document.getElementById('mission-tab');
            const visionTab = document.getElementById('vision-tab');
            const coreValuesTab = document.getElementById('core-values-tab');
            const missionContent = document.getElementById('mission-content');
            const visionContent = document.getElementById('vision-content');
            const coreValuesContent = document.getElementById('core-values-content');

            if (missionTab && visionTab && coreValuesTab) {
                missionTab.addEventListener('click', () => {
                    missionTab.classList.add('active');
                    visionTab.classList.remove('active');
                    coreValuesTab.classList.remove('active');
                    missionContent.classList.remove('hidden');
                    visionContent.classList.add('hidden');
                    coreValuesContent.classList.add('hidden');
                });
                
                visionTab.addEventListener('click', () => {
                    visionTab.classList.add('active');
                    missionTab.classList.remove('active');
                    coreValuesTab.classList.remove('active');
                    visionContent.classList.remove('hidden');
                    missionContent.classList.add('hidden');
                    coreValuesContent.classList.add('hidden');
                });
                
                coreValuesTab.addEventListener('click', () => {
                    coreValuesTab.classList.add('active');
                    missionTab.classList.remove('active');
                    visionTab.classList.remove('active');
                    coreValuesContent.classList.remove('hidden');
                    missionContent.classList.add('hidden');
                    visionContent.classList.add('hidden');
                });
            }
                        
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                        
                        // Close mobile menu if open
                        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                            mobileMenuButton.innerHTML = '<i class="fas fa-bars"></i>';
                        }
                    }
                });
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && suggestionModal.classList.contains('active')) {
                    suggestionModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>