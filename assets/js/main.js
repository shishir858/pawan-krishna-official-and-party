// Dropdown hover with animation for desktop nav
$(document).ready(function(){
    function showMenu() {
        var $menu = $(this).find('.menu-dropdown-list');
        $menu.stop(true, true).css('display','block').animate({
            'max-height': '600px',
            'opacity': 1
        }, 320, function(){
            $menu.css({'pointer-events':'auto','padding':'0.5rem 0'});
        });
        $(this).addClass('open');
    }
    function hideMenu() {
        var $menu = $(this).find('.menu-dropdown-list');
        $menu.stop(true, true).animate({
            'max-height': 0,
            'opacity': 0
        }, 260, function(){
            $menu.css({'pointer-events':'none','padding':'0 0'}).css('display','block');
        });
        $(this).removeClass('open');
    }
    if ($(window).width() >= 992) {
        $('.nav-hover-dropdown').hoverIntent({
            over: showMenu,
            out: hideMenu,
            timeout: 0,
            interval: 0
        });
        // Ensure menu is collapsed initially
        $('.menu-dropdown-list').css({'max-height':0,'opacity':0,'pointer-events':'none','padding':'0 0'});
    }
});
// Redesigned Testimonial Slider Logic
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('.testimonial-slider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.testimonial-slide');
    const prevBtn = document.querySelector('.testimonial-prev');
    const nextBtn = document.querySelector('.testimonial-next');
    let current = 0;

    function showSlide(idx) {
        slides.forEach((slide, i) => {
            slide.style.display = (i === idx) ? 'flex' : 'none';
        });
    }

    function gotoPrev() {
        current = (current - 1 + slides.length) % slides.length;
        showSlide(current);
    }

    function gotoNext() {
        current = (current + 1) % slides.length;
        showSlide(current);
    }

    prevBtn && prevBtn.addEventListener('click', gotoPrev);
    nextBtn && nextBtn.addEventListener('click', gotoNext);

    showSlide(current);
});
// Custom JS for Pawan Krishna Official & Party
$(document).ready(function(){
    // Custom scripts here
});
