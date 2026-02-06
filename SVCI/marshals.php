<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SVCI Senior High School SSG - Marshals</title>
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
            background: url('/img/background.jpg') center center / cover fixed;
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
            background: rgba(15, 41, 79, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideDown 0.8s ease-out;
        }
        
        /* Animations */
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
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-100%);
            }
            to {
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes slideFromLeft {
            from {
                opacity: 0;
                transform: translateX(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        
        @keyframes slideFromRight {
            from {
                opacity: 0;
                transform: translateX(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        
        .animate-fade-up {
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease forwards;
            opacity: 0;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .animate-pulse-slow {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .animate-gradient {
            background: linear-gradient(90deg, #dc2626, #f87171, #f87171, #dc2626);
            background-size: 300% 100%;
            animation: gradientShift 3s ease infinite;
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(90deg, #dc2626, #f87171, #f87171);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradientShift 3s ease infinite;
        }
        
        /* Marshals Grid Styles */
        .marshals-section {
            min-height: 100vh;
            padding-top: 100px;
        }
        
        .marshals-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 25px;
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .marshal-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            cursor: pointer;
            opacity: 0;
            animation: cardEnter 0.6s ease forwards;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        /* Left-to-right staggered animations */
        .marshal-card:nth-child(10n+1),
        .marshal-card:nth-child(10n+2),
        .marshal-card:nth-child(10n+3),
        .marshal-card:nth-child(10n+4),
        .marshal-card:nth-child(10n+5) {
            animation-name: slideFromLeft;
        }
        
        .marshal-card:nth-child(10n+6),
        .marshal-card:nth-child(10n+7),
        .marshal-card:nth-child(10n+8),
        .marshal-card:nth-child(10n+9),
        .marshal-card:nth-child(10n+10) {
            animation-name: slideFromRight;
        }
        
        <?php
        // Generate CSS for animation delays
        for($i = 1; $i <= 30; $i++) {
            echo ".marshal-card:nth-child({$i}) { animation-delay: " . ($i * 0.05 + 0.1) . "s; }\n";
        }
        ?>
        
        .marshal-card:hover {
            transform: translateY(-10px) scale(1.02);
        }
        
        .marshal-card:hover .marshal-photo {
            border-color: rgba(220, 38, 38, 0.8);
            box-shadow: 0 20px 40px rgba(220, 38, 38, 0.4);
        }
        
        .marshal-card:hover .marshal-name {
            color: #fecaca;
            transform: scale(1.05);
        }
        
        .marshal-card:hover .marshal-position {
            color: #f87171;
        }
        
        .marshal-photo {
            width: 200px;
            height: 200px;
            border-radius: 20px;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.3);
            background: linear-gradient(45deg, rgba(220, 38, 38, 0.3), rgba(248, 113, 113, 0.2));
            margin-bottom: 15px;
            transition: all 0.4s ease;
            position: relative;
            animation: float 6s ease-in-out infinite;
        }
        
        .marshal-photo::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            transform: rotate(45deg);
            animation: shimmer 3s infinite linear;
        }
        
        .marshal-card:hover .marshal-photo {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .marshal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            position: relative;
            z-index: 1;
        }
        
        .marshal-card:hover .marshal-photo img {
            transform: scale(1.1);
        }
        
        .marshal-name {
            font-family: 'Montserrat', sans-serif;
            font-weight: bold;
            font-size: 1.1rem;
            color: white;
            text-align: center;
            margin-bottom: 8px;
            line-height: 1.3;
            transition: all 0.3s ease;
            width: 100%;
            padding: 0 10px;
        }
        
        .marshal-position {
            font-size: 0.95rem;
            color: #fecaca;
            text-align: center;
            font-weight: 500;
            line-height: 1.4;
            transition: all 0.3s ease;
            width: 100%;
            padding: 0 10px;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Section Tabs */
        .section-tabs {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.05);
            padding: 5px;
            border-radius: 30px;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            overflow: hidden;
        }
        
        .section-tabs::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(220, 38, 38, 0.1), transparent);
            animation: shimmer 8s infinite linear;
        }
        
        .section-tab {
            flex: 1;
            padding: 12px 20px;
            text-align: center;
            color: #fecaca;
            font-weight: 600;
            cursor: pointer;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.05);
        }
        
        .section-tab:hover {
            background: rgba(220, 38, 38, 0.15);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 38, 38, 0.2);
        }
        
        .section-tab.active {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.3), rgba(248, 113, 113, 0.2));
            color: white;
            border: 1px solid rgba(220, 38, 38, 0.5);
            box-shadow: 0 5px 15px rgba(220, 38, 38, 0.3);
            transform: translateY(-2px);
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Platoon Headers */
        .platoon-header {
            text-align: center;
            margin: 40px 0 20px;
            position: relative;
        }
        
        .platoon-title {
            display: inline-block;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.2), rgba(30, 64, 175, 0.2));
            padding: 12px 30px;
            border-radius: 30px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            border: 2px solid rgba(220, 38, 38, 0.3);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 10px;
            animation: fadeInUp 0.8s ease;
        }
        
        .platoon-subtitle {
            color: #f87171;
            font-size: 1rem;
            margin-top: 5px;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(15, 41, 79, 0.5);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #dc2626, #f87171);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #f87171, #fecaca);
        }
        
        /* Modal for marshal details */
        .marshal-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .marshal-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: linear-gradient(135deg, rgba(15, 41, 79, 0.95), rgba(30, 64, 175, 0.9));
            border-radius: 30px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            border: 2px solid rgba(220, 38, 38, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            transform: scale(0.9);
            transition: transform 0.3s ease;
            animation: fadeInUp 0.5s ease;
        }
        
        .marshal-modal.active .modal-content {
            transform: scale(1);
        }
        
        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .close-modal:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg) scale(1.1);
        }
        
        /* Stats Cards */
        .stats-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(220, 38, 38, 0.1) 50%, transparent 70%);
            transform: rotate(45deg);
            animation: shimmer 6s infinite linear;
        }
        
        .stats-card:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(220, 38, 38, 0.3);
        }
        
        .stats-number {
            animation: float 4s ease-in-out infinite;
        }
        
        /* Floating Particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.3) 0%, transparent 70%);
            animation: float 8s ease-in-out infinite;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .marshals-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        @media (max-width: 1024px) {
            .marshals-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            
            .marshal-photo {
                width: 180px;
                height: 180px;
            }
        }
        
        @media (max-width: 768px) {
            .marshals-section {
                padding-top: 80px;
            }
            
            .marshals-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                padding: 15px;
            }
            
            .marshal-photo {
                width: 160px;
                height: 160px;
                animation: float 4s ease-in-out infinite;
            }
            
            .marshal-name {
                font-size: 1rem;
            }
            
            .marshal-position {
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 640px) {
            .marshals-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            
            .marshal-photo {
                width: 140px;
                height: 140px;
            }
            
            .marshal-name {
                font-size: 0.9rem;
            }
            
            .marshal-position {
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .marshals-grid {
                grid-template-columns: repeat(1, 1fr);
            }
            
            .marshal-photo {
                width: 200px;
                height: 200px;
            }
        }
    </style>
</head>
<body class="text-white">
    <?php
    // Define marshal data by platoon
    $platoons = [
        'vanguard' => [
            'name' => 'Vanguards Platoon',
            'subtitle' => 'Guardians of Discipline and Order',
            'marshals' => [
                [
                    'name' => 'ALLAN D. SENOGAT, JR.',
                    'position' => 'Vanguards - Captain',
                    'image' => 'img/marshals/12.png',
                    'description' => 'Captain of the Vanguards Platoon, leading with discipline and authority.',
                    'quote' => 'Leading with discipline, serving with authority'
                ],
                [
                    'name' => 'EARL P. BAGUNDOL',
                    'position' => 'Vanguards - Vice Captain',
                    'image' => 'img/marshals/13.png',
                    'description' => 'Vice Captain of the Vanguards Platoon, supporting leadership and discipline enforcement.',
                    'quote' => 'Supporting leadership, enforcing discipline'
                ],
                [
                    'name' => 'PHILIP S. TACBAYA',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/14.png',
                    'description' => 'Dedicated member of Vanguards Platoon, maintaining order and discipline.',
                    'quote' => 'Maintaining order with dedication'
                ],
                [
                    'name' => 'SANTINO SORA P. DY',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/15.png',
                    'description' => 'Vanguards member committed to campus safety and discipline.',
                    'quote' => 'Committed to safety and discipline'
                ],
                [
                    'name' => 'AITHANE MICHAEL SAM P. PATACSIL',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/16.png',
                    'description' => 'Vanguards officer ensuring peace and order on campus.',
                    'quote' => 'Ensuring peace, maintaining order'
                ],
                [
                    'name' => 'KIM JEREMIAH M. BATOY',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/17.png',
                    'description' => 'Vanguards member upholding discipline and campus regulations.',
                    'quote' => 'Upholding discipline with integrity'
                ],
                [
                    'name' => 'QUEENIE LEN R. DAGOY',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/18.png',
                    'description' => 'Vanguards officer dedicated to maintaining campus security.',
                    'quote' => 'Dedicated to campus security'
                ],
                [
                    'name' => 'DAVID C. FLORES',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/19.png',
                    'description' => 'Vanguards member ensuring orderly conduct and discipline.',
                    'quote' => 'Ensuring orderly conduct'
                ],
                [
                    'name' => 'FRITZ CURBY G. SELIM',
                    'position' => 'Vanguards',
                    'image' => 'img/marshals/20.png',
                    'description' => 'Vanguards officer committed to discipline enforcement.',
                    'quote' => 'Enforcing discipline with commitment'
                ]
            ]
        ],
        'sentinels' => [
            'name' => 'Sentinels Platoon',
            'subtitle' => 'Watchers and Protectors',
            'marshals' => [
                [
                    'name' => 'HARISZA MAE T. BENITEZ',
                    'position' => 'Sentinels - Captain',
                    'image' => 'img/marshals/21.png',
                    'description' => 'Captain of the Sentinels Platoon, leading with vigilance and protection.',
                    'quote' => 'Leading with vigilance, protecting with care'
                ],
                [
                    'name' => 'PIERSEA ZALI B. SOLICAR',
                    'position' => 'Sentinels - Vice Captain',
                    'image' => 'img/marshals/22.png',
                    'description' => 'Vice Captain of the Sentinels Platoon, supporting protective duties.',
                    'quote' => 'Supporting protection, ensuring safety'
                ],
                [
                    'name' => 'MARIE WYNN PEARL V. OBNIMAGA',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/23.png',
                    'description' => 'Sentinels member dedicated to campus protection and security.',
                    'quote' => 'Dedicated to campus protection'
                ],
                [
                    'name' => 'KENT JUSTINE J. ALIMPOLOS',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/24.png',
                    'description' => 'Sentinels officer ensuring campus safety and security.',
                    'quote' => 'Ensuring campus safety'
                ],
                [
                    'name' => 'JAY KRIS A. JARCIA',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/25.png',
                    'description' => 'Sentinels member committed to protective duties and security.',
                    'quote' => 'Committed to protective duties'
                ],
                [
                    'name' => 'STEPHANIE A. ROMARATE',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/26.png',
                    'description' => 'Sentinels officer dedicated to campus watch and protection.',
                    'quote' => 'Dedicated to campus watch'
                ],
                [
                    'name' => 'GAVIN DALE P. CAYLAN',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/27.png',
                    'description' => 'Sentinels member ensuring protective coverage and security.',
                    'quote' => 'Ensuring protective coverage'
                ],
                [
                    'name' => 'GLEXXON A. YU',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/28.png',
                    'description' => 'Sentinels officer committed to campus protection duties.',
                    'quote' => 'Committed to protection duties'
                ],
                [
                    'name' => 'SHIANA JANE CAMPOSO',
                    'position' => 'Sentinels',
                    'image' => 'img/marshals/29.png',
                    'description' => 'Sentinels member dedicated to security and protection services.',
                    'quote' => 'Dedicated to security services'
                ]
            ]
        ],
        'derivantures' => [
            'name' => 'Derivantures Platoon',
            'subtitle' => 'Innovators and Strategists',
            'marshals' => [
                [
                    'name' => 'CLYVANETH GIERIL P. BARAQUIA',
                    'position' => 'Derivantures - Captain',
                    'image' => 'img/marshals/3.png',
                    'description' => 'Captain of the Derivantures Platoon, leading innovation and strategy.',
                    'quote' => 'Leading innovation, strategizing with vision'
                ],
                [
                    'name' => 'JAYE MARR B. ELUMBARING',
                    'position' => 'Derivantures - Vice Captain',
                    'image' => 'img/marshals/4.png',
                    'description' => 'Vice Captain of the Derivantures Platoon, supporting strategic planning.',
                    'quote' => 'Supporting strategy, planning with purpose'
                ],
                [
                    'name' => 'WEE WINKEE WYNDELLE G. BUTANAS',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/5.png',
                    'description' => 'Derivantures member contributing to innovative solutions.',
                    'quote' => 'Contributing innovative solutions'
                ],
                [
                    'name' => 'RL MAR V. LOCULAN',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/6.png',
                    'description' => 'Derivantures officer developing strategic approaches.',
                    'quote' => 'Developing strategic approaches'
                ],
                [
                    'name' => 'DHEN BENEDICT C. AGIAS',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/7.png',
                    'description' => 'Derivantures member creating innovative strategies.',
                    'quote' => 'Creating innovative strategies'
                ],
                [
                    'name' => 'LAILA L. LOMARDA',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/8.png',
                    'description' => 'Derivantures officer implementing strategic plans.',
                    'quote' => 'Implementing strategic plans'
                ],
                [
                    'name' => 'ANNE JAMAICAH A. BARING',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/9.png',
                    'description' => 'Derivantures member contributing to strategic development.',
                    'quote' => 'Contributing to strategic development'
                ],
                [
                    'name' => 'LYNNE JOHANN CALAJATAN',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/10.png',
                    'description' => 'Derivantures officer innovating security approaches.',
                    'quote' => 'Innovating security approaches'
                ],
                [
                    'name' => 'MARYJANE Q. TACUJAN',
                    'position' => 'Derivantures',
                    'image' => 'img/marshals/11.png',
                    'description' => 'Derivantures member strategizing for campus security.',
                    'quote' => 'Strategizing for campus security'
                ]
            ]
        ]
    ];

    // Calculate totals
    $total_marshals = 0;
    foreach ($platoons as $platoon) {
        $total_marshals += count($platoon['marshals']);
    }
    $total_platoons = count($platoons);
    ?>
    
    <!-- Floating Particles -->
    <div class="particle w-64 h-64 top-10 left-10" style="animation-delay: 0s"></div>
    <div class="particle w-48 h-48 bottom-10 right-10" style="animation-delay: 2s"></div>
    <div class="particle w-32 h-32 top-1/2 left-1/4" style="animation-delay: 4s"></div>
    <div class="particle w-40 h-40 top-1/4 right-1/4" style="animation-delay: 6s"></div>
    
    <!-- Navigation -->
    <nav class="glass-nav fixed w-full z-50 py-4">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <!-- Logo section now clickable -->
                <a href="index.php" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                    <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-red-400 shadow-lg animate-float">
                        <img src="/img/logo.jpg" alt="SVCI-SHS SSG Logo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="heading-font text-xl font-bold animate-fade-in">SVCI-SHS SSG</h1>
                        <p class="text-xs text-red-300 animate-fade-in" style="animation-delay: 0.2s">Marshals Division</p>
                    </div>
                </a>
                
                <div class="flex items-center space-x-4 md:space-x-6">
                    <a href="all-officers.php" class="font-medium hover:text-red-300 transition flex items-center space-x-2 animate-fade-in" style="animation-delay: 0.3s">
                        <i class="fas fa-users"></i>
                        <span class="hidden md:inline">All Officers</span>
                    </a>
                    
                    <a href="appointees.php" class="font-medium hover:text-red-300 transition flex items-center space-x-2 animate-fade-in" style="animation-delay: 0.4s">
                        <i class="fas fa-user-plus"></i>
                        <span class="hidden md:inline">Appointees</span>
                    </a>
                    
                    <a href="index.php" class="font-medium hover:text-red-300 transition flex items-center space-x-2 animate-fade-in" style="animation-delay: 0.5s">
                        <i class="fas fa-home"></i>
                        <span class="hidden md:inline">Back to Home</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Marshals Section -->
    <section class="marshals-section">
        <div class="container mx-auto px-4">
            <div class="text-center mb-10">
                <h1 class="heading-font text-5xl md:text-6xl font-bold mb-4 white-text animate-fade-up">SSG Marshals</h1>
                <div class="w-32 h-1 bg-gradient-to-r from-red-400 to-red-600 mx-auto mb-6 animate-fade-up" style="animation-delay: 0.2s"></div>
                <p class="text-xl text-red-200 max-w-3xl mx-auto animate-fade-up" style="animation-delay: 0.4s">
                    The dedicated peacekeepers and discipline officers organized into specialized platoons
                </p>
            </div>

            <?php
            $marshal_count = 0;
            foreach ($platoons as $platoon_key => $platoon):
            ?>
            <!-- Platoon Header -->
            <div class="platoon-header">
                <div class="platoon-title"><?php echo htmlspecialchars($platoon['name']); ?></div>
                <div class="platoon-subtitle"><?php echo htmlspecialchars($platoon['subtitle']); ?></div>
            </div>

            <div class="marshals-grid" id="<?php echo $platoon_key; ?>">
                <?php foreach ($platoon['marshals'] as $index => $marshal): 
                    $marshal_count++;
                ?>
                <div class="marshal-card" 
                     data-platoon="<?php echo $platoon_key; ?>"
                     data-index="<?php echo $marshal_count; ?>"
                     data-name="<?php echo htmlspecialchars($marshal['name']); ?>"
                     data-position="<?php echo htmlspecialchars($marshal['position']); ?>"
                     data-image="<?php echo htmlspecialchars($marshal['image']); ?>"
                     data-description="<?php echo htmlspecialchars($marshal['description']); ?>"
                     data-quote="<?php echo htmlspecialchars($marshal['quote']); ?>">
                    <div class="marshal-photo">
                        <img src="<?php echo htmlspecialchars($marshal['image']); ?>" 
                             alt="<?php echo htmlspecialchars($marshal['name']); ?>"
                             onerror="this.src='/img/marshals/placeholder.png'">
                    </div>
                    <div class="marshal-name"><?php echo htmlspecialchars($marshal['name']); ?></div>
                    <div class="marshal-position"><?php echo htmlspecialchars($marshal['position']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

            <!-- Marshals Information Section -->
            <div class="max-w-4xl mx-auto mt-16 animate-fade-up" style="animation-delay: 0.8s">
                <div class="glass-card rounded-3xl p-10 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-400 to-red-600 animate-pulse"></div>
                    
                    <h2 class="heading-font text-4xl font-bold mb-8 text-center gradient-text">About the Cadet Officers Division</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                        <div class="animate-fade-left" style="animation-delay: 1s">
                            <h3 class="text-2xl font-bold mb-6 text-red-300">Our Platoon Specializations</h3>
                            <div class="space-y-6">
                                <div class="glass-card p-4 rounded-2xl transform transition-transform hover:scale-[1.02]">
                                    <h4 class="text-xl font-bold text-white mb-2 flex items-center">
                                        <i class="fas fa-shield-alt text-red-400 mr-3"></i>
                                        Marshal's Duty
                                    </h4>
                                    <p class="text-red-100">The Marshals provide manpower support to ensure safety, order, and the smooth flow of school events while upholding discipline and peace within the campus.</p>
                                </div>
                                
                                <div class="glass-card p-4 rounded-2xl transform transition-transform hover:scale-[1.02]" style="animation-delay: 0.1s">
                                    <h4 class="text-xl font-bold text-white mb-2 flex items-center">
                                        <i class="fas fa-eye text-red-400 mr-3"></i>
                                        Roles and Responsibilities
                                    </h4>
                                    <p class="text-red-100">• Maintain peace and order during school events</p>
                                    <p class="text-red-100">• Enforce school rules and the Code of Conduct</p>
                                    <p class="text-red-100">• Assist in crowd control during assemblies and programs</p>
                                    <p class="text-red-100">• Serve as ushers in official functions</p>
                                    <p class="text-red-100">• Promote discipline and respect in the Vincentian community</p>
                                </div>
                                
                                <div class="glass-card p-4 rounded-2xl transform transition-transform hover:scale-[1.02]" style="animation-delay: 0.2s">
                                    <h4 class="text-xl font-bold text-white mb-2 flex items-center">
                                        <i class="fas fa-cogs text-red-400 mr-3"></i>
                                        Core Values
                                    </h4>
                                    <p class="text-red-100">• Convictium – Discipline with dignity and respect</p>
                                    <p class="text-red-100">• Servicio – Service with honor and integrity</p>
                                    <p class="text-red-100">• Gloria – Excellence, accountability, and pride in service</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center animate-fade-right" style="animation-delay: 1s">
                            <div class="w-48 h-48 rounded-full border-4 border-red-400/50 mx-auto overflow-hidden shadow-xl mb-6 animate-float">
                                <div class="w-full h-full bg-gradient-to-br from-red-900/70 to-red-700/70 flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-8xl text-red-300 animate-pulse"></i>
                                </div>
                            </div>
                            <h3 class="text-2xl font-bold mb-4 text-red-300">Motto</h3>
                            <p class="text-xl italic text-red-200 animate-pulse">"Discipline with Dignity, Service with Honor"</p>
                            
                            <div class="glass-card p-4 mt-6 rounded-2xl">
                                <h4 class="text-lg font-bold text-red-300 mb-2">Marshal's Pledge</h4>
                                <p class="text-red-100 italic">
                                    <i class="fas fa-quote-left text-red-400 mr-2"></i>
                                    We commit to discipline, integrity, and service to the Vincentian community.
                                    <i class="fas fa-quote-right text-red-400 ml-2"></i>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Footer -->
            <div class="text-center mt-16 pt-8 border-t border-red-800/30">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 max-w-4xl mx-auto">
                    <div class="stats-card glass-card p-6 rounded-2xl animate-fade-up" style="animation-delay: 1.2s">
                        <div class="text-4xl font-bold text-red-300 mb-2 stats-number"><?php echo $total_marshals; ?></div>
                        <div class="text-red-200">Total Cadet Officers</div>
                    </div>
                    <div class="stats-card glass-card p-6 rounded-2xl animate-fade-up" style="animation-delay: 1.4s">
                        <div class="text-4xl font-bold text-red-300 mb-2 stats-number"><?php echo $total_platoons; ?></div>
                        <div class="text-red-200">Specialized Platoons</div>
                    </div>
                    <div class="stats-card glass-card p-6 rounded-2xl animate-fade-up" style="animation-delay: 1.6s">
                        <div class="text-4xl font-bold text-red-300 mb-2 stats-number">9</div>
                        <div class="text-red-200">Members per Platoon</div>
                    </div>
                    <div class="stats-card glass-card p-6 rounded-2xl animate-fade-up" style="animation-delay: 1.8s">
                        <div class="text-4xl font-bold text-red-300 mb-2 stats-number">24/7</div>
                        <div class="text-red-200">Ready to Serve</div>
                    </div>
                </div>
                <p class="text-red-400 mt-6 italic animate-fade-up" style="animation-delay: 2.0s">
                    <i class="fas fa-shield-alt mr-2 animate-pulse-slow"></i>
                    Guardians of discipline and keepers of peace in the Vincentian community
                </p>
            </div>
        </div>
    </section>

    <!-- Modal for marshal details -->
    <div class="marshal-modal" id="marshalModal">
        <div class="modal-content">
            <button class="close-modal" id="closeModal">
                <i class="fas fa-times"></i>
            </button>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-8 border-t border-red-800/30">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0 animate-fade-up" style="animation-delay: 2.1s">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-red-400 animate-float">
                            <img src="/img/logo.jpg" alt="SVCI-SHS SSG Logo" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="heading-font text-lg font-bold">SVCI-SHS SSG</h3>
                            <p class="text-xs text-red-300">Cadet Officers Gallery</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center animate-fade-up" style="animation-delay: 2.2s">
                    <p class="text-red-300">© <?php echo date('Y'); ?> SVCI Senior High School SSG</p>
                    <p class="text-red-400 text-sm mt-1">Academic Year 2025-2026</p>
                </div>
                
                <div class="mt-4 md:mt-0 animate-fade-up" style="animation-delay: 2.3s">
                    <a href="index.php" class="glass-card px-6 py-2 rounded-full hover:bg-red-500/20 transition flex items-center space-x-2 hover:transform hover:scale-105">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Home</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover sound effect simulation and click animation
            const marshalCards = document.querySelectorAll('.marshal-card');
            
            // Modal functionality
            const marshalModal = document.getElementById('marshalModal');
            const closeModal = document.getElementById('closeModal');
            const modalContent = document.getElementById('modalContent');
            
            // Platoon filtering functionality
            const sectionTabs = document.querySelectorAll('.section-tab');
            
            sectionTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    sectionTabs.forEach(t => t.classList.remove('active'));
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    const section = this.dataset.section;
                    
                    // Show/hide marshal cards based on section
                    marshalCards.forEach(card => {
                        if (section === 'all' || card.dataset.platoon === section) {
                            card.style.display = 'flex';
                            // Re-trigger animation
                            card.style.animation = 'none';
                            setTimeout(() => {
                                card.style.animation = '';
                            }, 10);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Show/hide platoon headers
                    document.querySelectorAll('.platoon-header').forEach(header => {
                        const platoonId = header.nextElementSibling.id;
                        if (section === 'all' || platoonId === section) {
                            header.style.display = 'block';
                        } else {
                            header.style.display = 'none';
                        }
                    });
                });
            });
            
            marshalCards.forEach((card) => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
                
                card.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Click animation
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                    
                    // Get marshal info from data attributes
                    const marshalName = this.dataset.name;
                    const marshalPosition = this.dataset.position;
                    const marshalImage = this.dataset.image;
                    const marshalIndex = parseInt(this.dataset.index);
                    const marshalDescription = this.dataset.description;
                    const marshalQuote = this.dataset.quote;
                    const platoon = this.dataset.platoon;
                    
                    // Determine platoon full name
                    let platoonFullName = '';
                    if (platoon === 'vanguard') platoonFullName = 'Vanguards Platoon';
                    else if (platoon === 'sentinels') platoonFullName = 'Sentinels Platoon';
                    else if (platoon === 'derivantures') platoonFullName = 'Derivantures Platoon';
                    
                    // Determine position type
                    let positionType = 'Platoon Member';
                    if (marshalPosition.includes('Captain')) positionType = 'Captain';
                    else if (marshalPosition.includes('Vice Captain')) positionType = 'Vice Captain';
                    
                    // Create modal content
                    const modalHTML = `
                        <div class="text-center animate-fade-in">
                            <div class="w-40 h-40 rounded-full overflow-hidden border-4 border-red-400 mx-auto mb-6 animate-float">
                                <img src="${marshalImage}" alt="${marshalName}" class="w-full h-full object-cover">
                            </div>
                            <h2 class="heading-font text-2xl md:text-3xl font-bold mb-2 gradient-text">${marshalName}</h2>
                            <div class="text-lg md:text-xl text-red-300 font-bold mb-4">${marshalPosition}</div>
                            
                            <div class="flex justify-center space-x-3 mb-6">
                                <div class="glass-card px-4 py-2 rounded-full" style="background: rgba(220, 38, 38, 0.2); border: 1px solid rgba(248, 113, 113, 0.5);">
                                    <i class="fas fa-shield-alt mr-2"></i>
                                    <span class="text-white font-bold">Cadet Officer</span>
                                </div>
                                <div class="glass-card px-4 py-2 rounded-full" style="background: rgba(30, 64, 175, 0.2); border: 1px solid rgba(59, 130, 246, 0.5);">
                                    <i class="fas fa-users mr-2"></i>
                                    <span class="text-white font-bold">${platoonFullName}</span>
                                </div>
                            </div>
                            
                            <div class="glass-card p-6 rounded-2xl mb-6">
                                <p class="text-red-100 mb-4 text-center">
                                    ${marshalDescription}
                                </p>
                                <div class="text-red-200 italic border-l-4 border-red-400 pl-4 py-2">
                                    <i class="fas fa-quote-left text-red-400 mr-2"></i>
                                    ${marshalQuote}
                                    <i class="fas fa-quote-right text-red-400 ml-2"></i>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="text-center glass-card p-4 rounded-xl">
                                    <div class="text-2xl font-bold text-red-300">${String(marshalIndex).padStart(2, '0')}</div>
                                    <div class="text-sm text-red-200">Officer ID</div>
                                </div>
                                <div class="text-center glass-card p-4 rounded-xl">
                                    <div class="text-2xl font-bold text-red-300">AY 25-26</div>
                                    <div class="text-sm text-red-200">Term</div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Update and show modal
                    modalContent.innerHTML = modalHTML;
                    marshalModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            });
            
            // Close modal
            closeModal.addEventListener('click', function() {
                marshalModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
            
            // Close modal on outside click
            marshalModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    marshalModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && marshalModal.classList.contains('active')) {
                    marshalModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Animate particles on scroll
            const particles = document.querySelectorAll('.particle');
            window.addEventListener('scroll', () => {
                particles.forEach((particle, index) => {
                    const speed = 0.3 + (index * 0.1);
                    const yPos = window.scrollY * speed * 0.1;
                    particle.style.transform = `translateY(${yPos}px)`;
                });
            });
            
            // Add scroll animation for cards
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target.classList.contains('marshal-card')) {
                            const index = Array.from(marshalCards).indexOf(entry.target);
                            entry.target.style.animation = `cardEnter 0.6s ease ${0.1 + (index * 0.05)}s forwards`;
                        }
                    }
                });
            }, { threshold: 0.1 });
            
            // Observe cards for scroll animation
            marshalCards.forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>