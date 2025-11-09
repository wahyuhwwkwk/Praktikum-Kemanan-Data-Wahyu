// assets/js/main.js - subtle interactive background
document.addEventListener('mousemove', function(e){
  const bg = document.querySelector('.bg-animated');
  if(!bg) return;
  const x = e.clientX / window.innerWidth * 100;
  const y = e.clientY / window.innerHeight * 100;
  bg.style.backgroundPosition = `${x}% ${y}%`;
});
