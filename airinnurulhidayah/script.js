document.addEventListener("DOMContentLoaded", () => {
  const profileIcon = document.querySelector('.profile-icon');
  const profileMenu = document.querySelector('.profile-menu');

  if (profileIcon && profileMenu) {
    profileIcon.addEventListener('click', (e) => {
      e.stopPropagation();
      profileMenu.classList.toggle('show');
    });

    // Tutup menu kalau klik di luar
    window.addEventListener('click', (e) => {
      if (!e.target.closest('.profile-dropdown')) {
        profileMenu.classList.remove('show');
      }
    });
    // Toggle Menu
      const menuToggle = document.getElementById('menuToggle');
      const navLinks = document.getElementById('navLinks');

      menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
      });
  }
});





