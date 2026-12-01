/* Local file: btn.js
   Separated from user-provided source. */

function animateSliderNavText() {
  document.querySelector('.circle-minimize-btn').addEventListener('click', () => {
    gsap.fromTo(
      '.slider-nav-text',
      { y: 0 }, // Start at y: 0
      { y: -100, delay: 0, duration: 1, ease:'texttshow' } // Animate to y: -100 with specified ease
    );
  });

  document.querySelector('.circle-scale-btn').addEventListener('click', () => {
    gsap.fromTo(
      '.slider-nav-text',
      { y: -100 }, // Start at y: -100
      { y: 0, delay: 0.5, duration: 1, ease:'texttshow' } // Animate to y: 0 with specified ease
    );
  });
}
