<?php
    $pageTitle = "About Us";
    include 'header.php';
?>

<section class="py-24 bg-dark-black text-light-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">Our Story</h2>
        <p class="text-xl text-center text-gray-300 mb-12 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
            We are dedicated to shaping narratives that matter.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center" data-animation="scroll">
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <div class="text-5xl text-accent-gold mb-4">🌟</div>
                <h3 class="text-2xl font-bold mb-2">Our Vision</h3>
                <p class="text-gray-400">To be the leading voice in authentic African storytelling, inspiring a new generation of creators.</p>
            </div>
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <div class="text-5xl text-accent-gold mb-4">🚀</div>
                <h3 class="text-2xl font-bold mb-2">Our Mission</h3>
                <p class="text-gray-400">To produce captivating media that informs, entertains, and challenges perspectives, one story at a time.</p>
            </div>
            <div class="p-8 border-2 border-primary-green rounded-lg shadow-xl opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.4s]">
                <div class="text-5xl text-accent-gold mb-4">🤝</div>
                <h3 class="text-2xl font-bold mb-2">Our Values</h3>
                <p class="text-gray-400">Creativity, Integrity, and Impact are at the core of everything we do.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-light-white text-dark-black" data-animation="scroll">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">Meet the Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <div class="bg-dark-black text-light-white rounded-xl shadow-lg overflow-hidden group hover:scale-105 transition-transform duration-300 relative opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <img src="./assets/images/team-member-1.jpg" alt="Team Member 1" class="w-full h-72 object-cover">
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-primary-green">Jane Doe</h3>
                    <p class="text-gray-400">Creative Director</p>
                </div>
                <div class="absolute inset-0 bg-primary-green bg-opacity-90 flex items-center justify-center p-4 transition-all duration-300 opacity-0 group-hover:opacity-100">
                    <p class="text-dark-black text-center font-semibold">Jane has over 15 years of experience in media production and creative strategy, leading our team to deliver award-winning projects.</p>
                </div>
            </div>
            <div class="bg-dark-black text-light-white rounded-xl shadow-lg overflow-hidden group hover:scale-105 transition-transform duration-300 relative opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <img src="./assets/images/team-member-2.jpg" alt="Team Member 2" class="w-full h-72 object-cover">
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-primary-green">John Smith</h3>
                    <p class="text-gray-400">Head of Production</p>
                </div>
                <div class="absolute inset-0 bg-primary-green bg-opacity-90 flex items-center justify-center p-4 transition-all duration-300 opacity-0 group-hover:opacity-100">
                    <p class="text-dark-black text-center font-semibold">John is a master storyteller with a keen eye for detail, ensuring every project is delivered with the highest quality and emotional resonance.</p>
                </div>
            </div>
            <div class="bg-dark-black text-light-white rounded-xl shadow-lg overflow-hidden group hover:scale-105 transition-transform duration-300 relative opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.4s]">
                <img src="./assets/images/team-member-3.jpg" alt="Team Member 3" class="w-full h-72 object-cover">
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-primary-green">Aisha Khan</h3>
                    <p class="text-gray-400">Lead Designer</p>
                </div>
                <div class="absolute inset-0 bg-primary-green bg-opacity-90 flex items-center justify-center p-4 transition-all duration-300 opacity-0 group-hover:opacity-100">
                    <p class="text-dark-black text-center font-semibold">Aisha brings a vibrant and modern aesthetic to our projects, specializing in culturally expressive and impactful visual design.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>