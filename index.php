<?php
    $pageTitle = "Home";
    include 'header.php';
?>

<section class="relative h-screen flex items-center justify-center text-center overflow-hidden">
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
        <source src="./assets/videos/hero-background.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <div class="relative z-10 p-8">
        <h1 id="tagline" class="text-4xl sm:text-5xl md:text-6xl font-bold text-accent-gold mb-6 animate-typewriter overflow-hidden whitespace-nowrap border-r-4 border-accent-gold pr-2"></h1>
        <p class="text-lg md:text-xl text-gray-200 mb-8 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.5s]">
            We are a creative media production company dedicated to telling authentic, impactful African stories.
        </p>
        <a href="about.php" class="bg-primary-green text-dark-black font-semibold py-3 px-8 rounded-full hover:bg-accent-gold transition-all duration-300 transform hover:scale-105 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.7s]">
            Learn More
        </a>
    </div>
</section>

<section class="py-24 bg-dark-black text-light-white" data-animation="scroll">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-primary-green">Who We Are</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="opacity-0 animate-[slideInLeft_0.8s_ease-out_forwards]">
                <p class="text-lg mb-6">
                    Storyline Afrika is more than a media company; we are storytellers at heart. Based in the vibrant continent of Africa, we specialize in creating compelling narratives that captivate, educate, and inspire. From powerful documentaries to engaging digital campaigns, we use media to drive positive change.
                </p>
                <p class="text-lg">
                    Our team of award-winning professionals is passionate about leveraging creativity and innovation to amplify African voices and stories on a global stage.
                </p>
            </div>
            <div class="relative overflow-hidden rounded-lg shadow-xl opacity-0 animate-[slideInRight_0.8s_ease-out_forwards]">
                <img src="./assets/images/about-us.jpg" alt="Team at Storyline Afrika" class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-500">
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-light-white text-dark-black" data-animation="scroll">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-primary-green">What We Do</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 text-center opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
                <div class="text-5xl text-primary-green mb-4">🎥</div>
                <h3 class="text-xl font-bold mb-2">Video Production</h3>
                <p class="text-gray-600">Documentaries, corporate videos, and cinematic commercials that tell your story with impact.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 text-center opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <div class="text-5xl text-primary-green mb-4">✍️</div>
                <h3 class="text-xl font-bold mb-2">Data Storytelling</h3>
                <p class="text-gray-600">Transforming complex data into compelling narratives and engaging visual content.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 text-center opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <div class="text-5xl text-primary-green mb-4">💡</div>
                <h3 class="text-xl font-bold mb-2">Creative Design</h3>
                <p class="text-gray-600">From brand identity to digital assets, we craft designs that speak volumes.</p>
            </div>
        </div>
        <div class="text-center mt-12">
            <a href="services.php" class="text-primary-green font-semibold hover:text-accent-gold transition-colors duration-300 transform hover:scale-105">
                View All Services →
            </a>
        </div>
    </div>
</section>

<section class="py-24 bg-dark-black text-light-white" data-animation="scroll">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-primary-green">Our Impact by the Numbers</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
                <div class="text-5xl font-bold text-accent-gold mb-2" data-counter="30">0</div>
                <p class="text-xl text-light-white">Projects Completed</p>
            </div>
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <div class="text-5xl font-bold text-accent-gold mb-2" data-counter="15">0</div>
                <p class="text-xl text-light-white">NGOs Impacted</p>
            </div>
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <div class="text-5xl font-bold text-accent-gold mb-2" data-counter="100">0</div>
                <p class="text-xl text-light-white">Happy Clients</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>