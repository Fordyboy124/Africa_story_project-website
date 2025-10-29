document.addEventListener('DOMContentLoaded', () => {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Tagline typewriter effect
    const taglineElement = document.getElementById('tagline');
    const taglineText = "Telling the African Story for Africa and Beyond";
    let i = 0;
    function typeWriter() {
        if (taglineElement && i < taglineText.length) {
            taglineElement.innerHTML += taglineText.charAt(i);
            i++;
            setTimeout(typeWriter, 50);
        } else if (taglineElement) {
            taglineElement.classList.remove('border-r-4', 'blinkCaret');
        }
    }
    setTimeout(() => {
        if (taglineElement) {
            taglineElement.innerHTML = '';
            typeWriter();
        }
    }, 1000);

    // Scroll-triggered animations and counter
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate elements within the section
                const animatableElements = entry.target.querySelectorAll('[class*="animate-"]');
                animatableElements.forEach(el => {
                    // Remove the opacity-0 class to start the animation
                    el.classList.remove('opacity-0');
                });
                
                // Animate statistics if it's the stats section
                const counters = entry.target.querySelectorAll('[data-counter]');
                if (counters.length > 0) {
                    counters.forEach(counter => {
                        const target = +counter.getAttribute('data-counter');
                        let count = 0;
                        const updateCount = () => {
                            const increment = target / 200;
                            if (count < target) {
                                count += increment;
                                counter.textContent = Math.ceil(count);
                                setTimeout(updateCount, 1);
                            } else {
                                counter.textContent = target;
                            }
                        };
                        updateCount();
                    });
                }
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('[data-animation="scroll"]').forEach(section => {
        observer.observe(section);
    });
});