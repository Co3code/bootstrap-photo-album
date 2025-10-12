document.addEventListener("DOMContentLoaded", function () {
  // --- Album Form Toggle ---
  const addAlbumBtn = document.querySelector(
    'a.btn.btn-primary[href="#albumForm"]'
  );
  const albumFormSection = document.getElementById("albumForm");

  if (addAlbumBtn && albumFormSection) {
    addAlbumBtn.addEventListener("click", function (e) {
      e.preventDefault();
      albumFormSection.style.display = "block";
      albumFormSection.scrollIntoView({ behavior: "smooth" });
    });
  }

  // --- Navbar Toggle (Bootstrap collapse handles animation) ---
  const navbarToggler = document.querySelector('[data-bs-toggle="collapse"]');
  const navbarHeader = document.getElementById("navbarHeader");

  if (navbarToggler && navbarHeader) {
    navbarToggler.addEventListener("click", function () {
      // Let Bootstrap handle expand/collapse with animation
      const bsCollapse = new bootstrap.Collapse(navbarHeader, {
        toggle: false, // prevent auto-toggle
      });

      if (navbarHeader.classList.contains("show")) {
        bsCollapse.hide();
      } else {
        bsCollapse.show();
      }
    });
  }
});
