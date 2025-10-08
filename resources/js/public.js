
document.addEventListener('DOMContentLoaded', function () {
    const fadeElements = document.querySelectorAll('.fade-in');
    const slideElements = document.querySelectorAll('.slide-up');
    const navbar = document.querySelector('.navbar');

    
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

    
    handleScroll();

    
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


const actionBtns = document.querySelectorAll('.action-btn');
if (actionBtns.length > 0) {
    actionBtns.forEach(btn => {
        btn.addEventListener('mouseenter', function () {
            
            this.style.transform = 'scale(1.02)';
        });

        btn.addEventListener('mouseleave', function () {
            this.style.transform = 'scale(1)';
        });
    });
}


const infoCards = document.querySelectorAll('.info-card');
if (infoCards.length > 0) {
    infoCards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            
            this.style.transform = 'none';
        });

        card.addEventListener('mouseleave', function () {
            this.style.transform = 'none';
        });
    });
}
