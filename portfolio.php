<?php
    $pageTitle = "Portfolio";
    include 'header.php';
?>

<section class="py-24 bg-dark-black text-light-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">Our Work</h2>
        <p class="text-xl text-center text-gray-300 mb-12 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
            A collection of our projects that tell powerful stories.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-animation="scroll">
            <div class="relative group rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <img src="./assets/images/portfolio-doc-1.jpg" alt="Documentary" class="w-full h-80 object-cover">
                <div class="absolute inset-0 bg-dark-black bg-opacity-70 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-primary-green mb-2">Project: The Green Gold</h3>
                        <p class="text-gray-300">A powerful documentary on sustainable farming in Kenya.</p>
                        <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" class="mt-4 inline-block bg-accent-gold text-dark-black font-semibold py-2 px-6 rounded-full hover:bg-light-white transition-colors duration-300">Watch Now</a>
                    </div>
                </div>
            </div>

            <div class="relative group rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <img src="./assets/images/portfolio-campaign-1.jpg" alt="Campaign" class="w-full h-80 object-cover">
                <div class="absolute inset-0 bg-dark-black bg-opacity-70 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-primary-green mb-2">Project: #CleanOurWaters</h3>
                        <p class="text-gray-300">A digital campaign to raise awareness about water pollution.</p>
                        <a href="#" class="mt-4 inline-block bg-accent-gold text-dark-black font-semibold py-2 px-6 rounded-full hover:bg-light-white transition-colors duration-300">View Details</a>
                    </div>
                </div>
            </div>

            <div class="relative group rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.4s]">
                <img src="./assets/images/portfolio-design-1.jpg" alt="Design" class="w-full h-80 object-cover">
                <div class="absolute inset-0 bg-dark-black bg-opacity-70 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-primary-green mb-2">Project: Brand Re-design</h3>
                        <p class="text-gray-300">New logo and brand identity for a local community initiative.</p>
                        <a href="#" class="mt-4 inline-block bg-accent-gold text-dark-black font-semibold py-2 px-6 rounded-full hover:bg-light-white transition-colors duration-300">View Designs</a>
                    </div>
                </div>
            </div>
            
            </div>
    </div>
</section>

<?php include 'footer.php'; ?>