// js/app.js
// simple hover effects for buttons and links
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('button, nav a').forEach(el => {
    el.addEventListener('mouseover', () => { el.style.outline = '2px solid #a83750'; });
    el.addEventListener('mouseout',  () => { el.style.outline = ''; });
  });
});
