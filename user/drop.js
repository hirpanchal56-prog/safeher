document.querySelectorAll('.user-menu > a').forEach(function(menuLink) {
  menuLink.addEventListener('click', function(event) {
    event.preventDefault();

    let parent = menuLink.parentElement;

    // Toggle active class
    parent.classList.toggle('active');

    // Close other dropdowns
    document.querySelectorAll('.user-menu').forEach(function(otherMenu) {
      if (otherMenu !== parent) {
        otherMenu.classList.remove('active');
      }
    });
  });
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
  if (!event.target.closest('.user-menu')) {
    document.querySelectorAll('.user-menu').forEach(function(menu) {
      menu.classList.remove('active');
    });
  }
});
