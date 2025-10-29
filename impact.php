<?php
    $pageTitle = "Impact";
    include 'header.php';
?>

<section class="py-24 bg-dark-black text-light-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">Our Impact</h2>
        <p class="text-xl text-center text-gray-300 mb-12 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
            We measure our success by the positive change we create.
        </p>

        <div class="relative wrap overflow-hidden p-10 h-full" data-animation="scroll">
            <div class="border-2-2 absolute border-opacity-20 border-accent-gold h-full border" style="left: 50%;"></div>
            
            <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline opacity-0 animate-[slideInLeft_0.8s_ease-out_forwards_0.2s]">
                <div class="order-1 w-5/12"></div>
                <div class="order-1 w-5/12 px-1 py-4 text-right">
                    <p class="text-xs text-primary-green">January 2021</p>
                    <h4 class="mb-3 font-bold text-lg md:text-2xl text-accent-gold">Launch of "Eco-Voices"</h4>
                    <p class="text-sm md:text-base leading-snug text-gray-400">
                        A series of short documentaries highlighting environmental heroes across Africa.
                    </p>
                </div>
            </div>

            <div class="mb-8 flex justify-between items-center w-full right-timeline opacity-0 animate-[slideInRight_0.8s_ease-out_forwards_0.3s]">
                <div class="order-1 w-5/12"></div>
                <div class="order-1 w-5/12 px-1 py-4 text-left">
                    <p class="text-xs text-primary-green">June 2022</p>
                    <h4 class="mb-3 font-bold text-lg md:text-2xl text-accent-gold">Partnership with NGOs</h4>
                    <p class="text-sm md:text-base leading-snug text-gray-400">
                        Collaborated with over 15 non-profits to create media campaigns for social change.
                    </p>
                </div>
            </div>
            
            <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline opacity-0 animate-[slideInLeft_0.8s_ease-out_forwards_0.4s]">
                <div class="order-1 w-5/12"></div>
                <div class="order-1 w-5/12 px-1 py-4 text-right">
                    <p class="text-xs text-primary-green">March 2023</p>
                    <h4 class="mb-3 font-bold text-lg md:text-2xl text-accent-gold">Award-Winning Campaign</h4>
                    <p class="text-sm md:text-base leading-snug text-gray-400">
                        Our "Future Is Now" campaign received a national media award for its innovation and impact.
                    </p>
                </div>
            </div>

            <div class="mb-8 flex justify-between items-center w-full right-timeline opacity-0 animate-[slideInRight_0.8s_ease-out_forwards_0.5s]">
                <div class="order-1 w-5/12"></div>
                <div class="order-1 w-5/12 px-1 py-4 text-left">
                    <p class="text-xs text-primary-green">November 2024</p>
                    <h4 class="mb-3 font-bold text-lg md:text-2xl text-accent-gold">Empowering Youth Journalists</h4>
                    <p class="text-sm md:text-base leading-snug text-gray-400">
                        Launched a training program to equip young Africans with mobile journalism skills, reaching over 100 participants.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-24 bg-light-white text-dark-black" data-animation="scroll">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">What Our Clients Say</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="bg-dark-black text-light-white p-8 rounded-lg shadow-xl relative opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.2s]">
                <div class="text-4xl text-accent-gold absolute top-4 left-6">"</div>
                <p class="text-lg italic text-gray-300 mt-6 mb-6">"Storyline Afrika's team is exceptional. They didn't just produce a video; they captured the heart of our mission. The final product exceeded all our expectations."</p>
                <div class="flex items-center">
                    <img src="./assets/images/client-1.jpg" alt="Client 1" class="w-12 h-12 rounded-full mr-4 object-cover">
                    <div>
                        <p class="font-bold text-primary-green">Maria Ndungu</p>
                        <p class="text-sm text-gray-400">Director, Hope Foundation</p>
                    </div>
                </div>
            </div>

            <div class="bg-dark-black text-light-white p-8 rounded-lg shadow-xl relative opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.3s]">
                <div class="text-4xl text-accent-gold absolute top-4 left-6">"</div>
                <p class="text-lg italic text-gray-300 mt-6 mb-6">"Working with them was a seamless experience. They are creative, professional, and genuinely care about the stories they tell. Highly recommend!"</p>
                <div class="flex items-center">
                    <img src="./assets/images/client-2.jpg" alt="Client 2" class="w-12 h-12 rounded-full mr-4 object-cover">
                    <div>
                        <p class="font-bold text-primary-green">David Ochieng</p>
                        <p class="text-sm text-gray-400">Founder, Tech Innovate</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>