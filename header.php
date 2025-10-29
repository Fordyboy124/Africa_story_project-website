<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storyline Afrika | <?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-green': '#16A34A',
                        'accent-gold': '#FFD700',
                        'dark-black': '#000000',
                        'light-white': '#F9FAFB',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: 0, transform: 'translateY(20px)' },
                            '100%': { opacity: 1, transform: 'translateY(0)' },
                        },
                        slideInLeft: {
                            '0%': { opacity: 0, transform: 'translateX(-20px)' },
                            '100%': { opacity: 1, transform: 'translateX(0)' },
                        },
                        slideInRight: {
                            '0%': { opacity: 0, transform: 'translateX(20px)' },
                            '100%': { opacity: 1, transform: 'translateX(0)' },
                        },
                        typewriter: {
                            '0%': { width: '0' },
                            '100%': { width: '100%' },
                        },
                        blinkCaret: {
                            '0%, 100%': { borderColor: 'transparent' },
                            '50%': { borderColor: '#FFD700' },
                        },
                    },
                    animation: {
                        fadeInUp: 'fadeInUp 0.8s ease-out forwards',
                        slideInLeft: 'slideInLeft 0.8s ease-out forwards',
                        slideInRight: 'slideInRight 0.8s ease-out forwards',
                        typewriter: 'typewriter 4s steps(44, end) forwards',
                        blinkCaret: 'blinkCaret .75s step-end infinite',
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .page-content {
            padding-top: 6rem;
        }
    </style>
</head>
<body class="bg-dark-black text-light-white font-sans">

    <nav class="bg-dark-black bg-opacity-90 backdrop-blur-md fixed top-0 left-0 right-0 z-50 shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-primary-green flex items-center">
                <span class="mr-2 text-3xl">🎬</span>Storyline Afrika
            </a>
            <div class="hidden md:flex space-x-6 lg:space-x-8 items-center">
                <a href="index.php" class="text-light-white hover:text-accent-gold transition-colors duration-300">Home</a>
                <a href="about.php" class="text-light-white hover:text-accent-gold transition-colors duration-300">About Us</a>
                <a href="services.php" class="text-light-white hover:text-accent-gold transition-colors duration-300">Services</a>
                <a href="portfolio.php" class="text-light-white hover:text-accent-gold transition-colors duration-300">Portfolio</a>
                <a href="impact.php" class="text-light-white hover:text-accent-gold transition-colors duration-300">Impact</a>
                <a href="contact.php" class="bg-primary-green text-dark-black font-semibold py-2 px-6 rounded-full hover:bg-accent-gold transition-all duration-300 transform hover:scale-105">Contact Us</a>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-light-white focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-dark-black text-center py-4">
            <a href="index.php" class="block py-2 text-light-white hover:bg-primary-green transition-colors duration-300">Home</a>
            <a href="about.php" class="block py-2 text-light-white hover:bg-primary-green transition-colors duration-300">About Us</a>
            <a href="services.php" class="block py-2 text-light-white hover:bg-primary-green transition-colors duration-300">Services</a>
            <a href="portfolio.php" class="block py-2 text-light-white hover:bg-primary-green transition-colors duration-300">Portfolio</a>
            <a href="impact.php" class="block py-2 text-light-white hover:bg-primary-green transition-colors duration-300">Impact</a>
            <a href="contact.php" class="block py-2 bg-primary-green text-dark-black mx-auto mt-2 w-fit px-4 rounded-full">Contact Us</a>
        </div>
    </nav>
    <main class="page-content"></main>