gsap.registerPlugin(ScrollTrigger);

const bentoBoxes = document.querySelectorAll('.bento-box');

document.addEventListener("DOMContentLoaded", function () {
  const player = new Plyr('.player');
  setTimeout(() => {
    player.volume = 0.2; 
  }, 100); 
});

gsap.from(".hero-div", {
    opacity: 0,
    y: 60,
    duration: 1,
    stagger: 0.2,
    ease: "power3.out"
});

bentoBoxes.forEach(box => {
  gsap.set(box, {opacity: 0, y: -60, scale: 0});
  gsap.to(box, {
    opacity: 1,
    y: 0,
    scale: 1,
    scrollTrigger: {
      trigger: box,
      start: 'top bottom',
      end: 'bottom 60%',
      scrub: false,
    }
  });
})
