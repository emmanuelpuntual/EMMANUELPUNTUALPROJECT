// assets/landingpage.js

// Import your page-specific CSS
import './styles/landingpage.css';

// If you have small scripts (like animations, sliders, etc.), put them here
document.addEventListener('DOMContentLoaded', () => {
  console.log('Landing page JS loaded!');

  // Example: Add smooth scroll or navbar toggle
  const navLinks = document.querySelectorAll('nav ul li a');
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      console.log(`Navigated to ${link.textContent}`);
    });
  });
});
