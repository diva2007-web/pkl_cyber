<header class="site-navbar js-sticky-header site-navbar-target" role="banner">
  <div class="container-fluid px-5">
    <div class="d-flex align-items-center justify-content-between">

      <!-- LOGO -->
      <div class="site-logo">
        <a href="{{ route('home') }}" class="logo-text">
          Edukis
        </a>
      </div>

      <!-- MENU DESKTOP -->
      <nav class="site-navigation d-none d-xl-block">
        <ul class="site-menu d-flex align-items-center mb-0">
          <li><a href="{{ route('home') }}">HOME</a></li>
          <li><a href="{{ route('user.tentang') }}">TENTANG</a></li>
          <li><a href="{{ route('user.berita.index') }}">BERITA</a></li>
          <li><a href="{{ route('user.galeri.index') }}">GALERI</a></li>
        </ul>
      </nav>

      <!-- MOBILE TOGGLE -->
      <div class="d-xl-none">
        <a href="#" class="site-menu-toggle js-menu-toggle">
          <span class="icon-menu"></span>
        </a>
      </div>

    </div>
  </div>
</header>

{{-- STYLE --}}
<style>
:root {
  --primary: #2563eb;
  --secondary: #1e40af;
}

/* NAVBAR */
.site-navbar {
  position: absolute;
  top: 0;
  width: 100%;
  padding: 20px 0;
  z-index: 1000;
  background: transparent;
  transition: 0.3s;
}

/* SCROLL EFFECT */
.site-navbar.scrolled {
  background: white;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* LOGO */
.logo-text {
  font-size: 24px;
  font-weight: bold;
  color: white;
  text-decoration: none;
  letter-spacing: 1px;
}

/* MENU */
.site-menu {
  list-style: none;
  gap: 30px;
}

.site-menu li a {
  color: white;
  font-weight: 600;
  font-size: 14px;
  text-decoration: none;
  letter-spacing: 1px;
  position: relative;
  transition: 0.3s;
}

/* UNDERLINE ANIMATION */
.site-menu li a::after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 0;
  width: 0%;
  height: 2px;
  background: var(--primary);
  transition: 0.3s;
}

.site-menu li a:hover::after {
  width: 100%;
}

/* HOVER */
.site-menu li a:hover {
  color: #bfdbfe;
}

/* MOBILE */
.site-menu-toggle {
  font-size: 26px;
  color: white;
}

/* SCROLL COLOR CHANGE */
.site-navbar.scrolled .logo-text,
.site-navbar.scrolled .site-menu li a,
.site-navbar.scrolled .site-menu-toggle {
  color: #111;
}

.site-navbar.scrolled .site-menu li a:hover {
  color: var(--primary);
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .site-navbar {
    padding: 15px 0;
  }
}
</style>

{{-- SCRIPT SCROLL --}}
<script>
window.addEventListener("scroll", function() {
  const navbar = document.querySelector(".site-navbar");
  navbar.classList.toggle("scrolled", window.scrollY > 50);
});
</script>