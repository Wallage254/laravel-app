<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CrownOpportunities - UK Jobs for African Professionals'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Find visa-sponsored UK job opportunities in construction, healthcare, hospitality, and skilled trades. Connect African professionals with UK employers.'); ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'crown-gold': '#D4AF37',
                        'crown-blue': '#1E3A8A',
                        'crown-gray': '#64748B',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Custom Styles -->
    <style>
        .text-gradient {
            background: linear-gradient(135deg, #1E3A8A 0%, #D4AF37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50">

<!-- Navigation -->
<nav x-data="{ mobileMenuOpen: false }" class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="/" class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-gradient">👑 CrownOpportunities</span>
                </a>
                <div class="hidden md:ml-6 md:flex md:space-x-8">
                    <a href="/" class="text-gray-900 hover:text-crown-blue px-3 py-2 text-sm font-medium">Home</a>
                    <a href="/jobs" class="text-gray-900 hover:text-crown-blue px-3 py-2 text-sm font-medium">Jobs</a>
                    <a href="#testimonials" class="text-gray-900 hover:text-crown-blue px-3 py-2 text-sm font-medium">Success Stories</a>
                    <a href="#contact" class="text-gray-900 hover:text-crown-blue px-3 py-2 text-sm font-medium">Contact</a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-cloak 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="md:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="/" class="block px-3 py-2 text-sm font-medium text-gray-900 hover:text-crown-blue">Home</a>
            <a href="/jobs" class="block px-3 py-2 text-sm font-medium text-gray-900 hover:text-crown-blue">Jobs</a>
            <a href="#testimonials" class="block px-3 py-2 text-sm font-medium text-gray-900 hover:text-crown-blue">Success Stories</a>
            <a href="#contact" class="block px-3 py-2 text-sm font-medium text-gray-900 hover:text-crown-blue">Contact</a>
        </div>
    </div>
</nav>

<!-- Hero Section with Background Slider -->
<section id="heroSlider" class="relative h-[600px] bg-cover bg-center transition-all duration-1000 ease-in-out" style="background-image: url('https://newafricanmagazine.com/wordpress/wp-content/uploads/2023/03/AdobeStock_56556060-scaled.jpeg');">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/60 to-black/30"></div>

    <!-- Hero Content -->
    
    </div>
</section>

<main class="bg-gray-50 text-gray-900 relative z-10">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- Footer -->
<footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-4">
                    <span class="text-2xl font-bold text-crown-gold">CrownOpportunities</span>
                </div>
                <p class="text-gray-300 mb-4">
                    Connecting African professionals with UK job opportunities. 
                    Find visa-sponsored positions in construction, healthcare, hospitality, and skilled trades.
                </p>
                <div class="flex space-x-4 mt-4">
                <!-- Instagram -->
                        <a href="https://www.instagram.com/crown.opportunitiesuk" class="text-gray-400 hover:text-crown-gold" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.3 2.2.5.5.2.8.4 1.2.8.4.4.6.7.8 1.2.2.4.4 1 .5 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.8-.5 2.2-.2.5-.4.8-.8 1.2-.4.4-.7.6-1.2.8-.4.2-1 .4-2.2.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.3-2.2-.5-.5-.2-.8-.4-1.2-.8-.4-.4-.6-.7-.8-1.2-.2-.4-.4-1-.5-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.8.5-2.2.2-.5.4-.8.8-1.2.4-.4.7-.6 1.2-.8.4-.2 1-.4 2.2-.5C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.3 0 7 .1 5.7.2 4.7.5 3.9.9 3 .4 2.4 1 1.9 1.9.5 3.5.2 5.7.1 7 .1 8.3 0 8.7 0 12c0 3.3.1 3.7.1 5 .1 1.3.4 2.3.8 3.1.5.9 1.1 1.5 2 2s1.8.7 3.1.8c1.3.1 1.7.1 5 .1s3.7 0 5-.1c1.3-.1 2.3-.4 3.1-.8.9-.5 1.5-1.1 2-2 .4-.8.7-1.8.8-3.1.1-1.3.1-1.7.1-5s0-3.7-.1-5c-.1-1.3-.4-2.3-.8-3.1-.5-.9-1.1-1.5-2-2s-1.8-.7-3.1-.8C15.7.1 15.3 0 12 0z"/>
                                <path d="M12 5.8A6.2 6.2 0 1 0 12 18.2 6.2 6.2 0 1 0 12 5.8zm0 10.2a4 4 0 1 1 0-8.1 4 4 0 0 1 0 8.1zM18.4 4.6a1.4 1.4 0 1 1-2.8 0 1.4 1.4 0 0 1 2.8 0z"/>
                            </svg>
                        </a>
                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@crown.opportunitiesuk" target="_blank" class="hover:text-crown-gold">
                            <svg class="w-6 h-6 fill-current text-gray-300 hover:text-crown-gold" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M16 8.245V3h-3.5v12.282a3.25 3.25 0 1 1-2.053-3.04v-3.25a6.75 6.75 0 1 0 5.553 6.643V9.792a9.01 9.01 0 0 0 2.53.462V7.61a6.49 6.49 0 0 1-2.53-.635z"/>
                            </svg>
                        </a>
                        <!-- Facebook -->
                        <a href="https://www.facebook.com" target="_blank" class="hover:text-crown-gold">
                            <svg class="w-6 h-6 fill-current text-gray-300 hover:text-crown-gold" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M22 12a10 10 0 1 0-11.6 9.9v-7h-2v-2.9h2v-2.2c0-2 1.2-3.1 3-3.1.9 0 1.8.2 1.8.2v2h-1c-1 0-1.3.6-1.3 1.2v1.9h2.3l-.4 2.9h-1.9v7A10 10 0 0 0 22 12"/>
                            </svg>
                        </a>
                    </div>
                </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="/jobs" class="text-gray-300 hover:text-crown-gold">Find Jobs</a></li>
                    <li><a href="#testimonials" class="text-gray-300 hover:text-crown-gold">Success Stories</a></li>
                    <li><a href="#contact" class="text-gray-300 hover:text-crown-gold">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-4">Support</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-300 hover:text-crown-gold">Help Center</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-crown-gold">Privacy Policy</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-crown-gold">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-8 border-t border-gray-700 text-center">
            <p class="text-gray-400">&copy; <?php echo e(date('Y')); ?> CrownOpportunities. All rights reserved.</p>
        </div>
    </div>
</footer>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const images = [
            'https://newafricanmagazine.com/wordpress/wp-content/uploads/2023/03/AdobeStock_56556060-scaled.jpeg',
            'https://d3sux4fmh2nu8u.cloudfront.net/Pictures/480xAny/2/2/4/1909224_shutterstock_140317507_411216.jpg',
            'https://www.cpr.org/cdn-cgi/image/width=1080,quality=75,format=auto/https://wp-cpr.s3.amazonaws.com/uploads/2022/05/220502-CARTER-TRUCK-DRIVING-SCHOOL-HV-0010-1024x682.jpg',
            'https://polsky.uchicago.edu/wp-content/uploads/2022/01/OjaExpress-photo.jpg'
        ];

        let index = 0;
        const slider = document.getElementById('heroSlider');

        setInterval(() => {
            index = (index + 1) % images.length;
            slider.style.backgroundImage = `url('${images[index]}')`;
        }, 5000);
    });
</script>
</body>
</html>
<?php /**PATH /home/crownopp/domains/crownopportunitiesuk.co.uk/laravel-app/resources/views/layout.blade.php ENDPATH**/ ?>