 // Simple animations on load
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            const slideElements = document.querySelectorAll('.slide-up');
            const navbar = document.querySelector('.navbar');
            
            // Navbar scroll effect
            function handleScroll() {
                if (navbar) {
                    if (window.scrollY > 50) {
                        navbar.classList.add('navbar-shrink');
                    } else {
                        navbar.classList.remove('navbar-shrink');
                    }
                }
            }
            
            window.addEventListener('scroll', handleScroll);
            
            // Initial check for page load
            handleScroll();
            
            // Existing animations
            fadeElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 200);
            });

            slideElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, (fadeElements.length + index) * 200);
            });

           
        });

        // Button hover effects
        const actionBtns = document.querySelectorAll('.action-btn');
        if (actionBtns.length > 0) {
            actionBtns.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        }

        // Card hover effects
        const infoCards = document.querySelectorAll('.info-card');
        if (infoCards.length > 0) {
            infoCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        }
