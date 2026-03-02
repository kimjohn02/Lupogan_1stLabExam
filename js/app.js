// js/app.js — Dropdown toggle for student action menus
function toggleMenu(id) {
  document.querySelectorAll('.dropdown').forEach(d => {
    if (d.id !== 'menu-' + id) d.classList.remove('open');
  });
  document.getElementById('menu-' + id).classList.toggle('open');
}

document.addEventListener('click', function(e) {
  if (!e.target.closest('.student-actions')) {
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
  }
});
