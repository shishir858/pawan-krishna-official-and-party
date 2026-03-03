// GSAP Animations for About Page
window.addEventListener('DOMContentLoaded', function() {
  if (typeof gsap === 'undefined') return;
  // Animate sections with data-gsap attribute
  document.querySelectorAll('[data-gsap]').forEach(function(el) {
    var type = el.getAttribute('data-gsap');
    var delay = parseFloat(el.getAttribute('data-gsap-delay')) || 0;
    var anim = {opacity:0, y:40};
    var to = {opacity:1, y:0, duration:1, delay:delay, ease:'power3.out'};
    if(type==='fade-right') { anim = {opacity:0, x:60}; to = {opacity:1, x:0, duration:1, delay:delay, ease:'power3.out'}; }
    if(type==='fade-left') { anim = {opacity:0, x:-60}; to = {opacity:1, x:0, duration:1, delay:delay, ease:'power3.out'}; }
    if(type==='zoom-in') { anim = {opacity:0, scale:0.7}; to = {opacity:1, scale:1, duration:1, delay:delay, ease:'back.out(1.7)'}; }
    if(type==='flip-left') { anim = {opacity:0, rotateY:90}; to = {opacity:1, rotateY:0, duration:1, delay:delay, ease:'back.out(1.7)'}; }
    if(type==='fade-up') { anim = {opacity:0, y:60}; to = {opacity:1, y:0, duration:1, delay:delay, ease:'power3.out'}; }
    gsap.fromTo(el, anim, to);
  });
});
