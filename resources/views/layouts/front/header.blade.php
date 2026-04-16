<header class="site-navbar py-3 js-sticky-header site-navbar-target" role="banner">
  <div class="container-fluid px-4"> <!-- ganti container jadi fluid -->
    <div class="d-flex align-items-center">
      
      <!-- Logo -->
      <div class="site-logo mr-4">
        <h1 class="mb-0">
          <a href="index.html" class="h2 mb-0">
            Edukis<span>.</span>
          </a>
        </h1>
      </div>

      <!-- Menu -->
      <nav class="site-navigation d-none d-xl-block" role="navigation">
        <ul class="site-menu main-menu d-flex mb-0">
          <li><a href="{{ route('home') }}" class="nav-link">HOME</a></li>
            <li><a href="{{ route('user.tentang') }}">TENTANG</a></li>
          <li><a href="{{ route('user.berita.index') }}" class="nav-link">BERITA</a></li>
          <li><a href="{{ route('user.galeri.index') }}" class="nav-link">GALERI</a></li>
          <li><a href="{{ route('user.contact.create') }}" class="nav-link">KONTAK</a></li>
          
        </ul>
      </nav>

      <!-- Mobile Menu Toggle -->
      <div class="ml-auto d-xl-none">
        <a href="#" class="site-menu-toggle js-menu-toggle">
          <span class="icon-menu h3"></span>
        </a>
      </div>

    </div>
  </div>
</header>

<!-- CSS -->
<style>
/* Header transparan */
.site-navbar {
  background: transparent !important; /* biar transparan */
  border: none !important;
  position: absolute; /* nempel atas */
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
}

/* Logo */
.site-logo a {
  color: #000 !important;
  text-decoration: none;
  font-weight: bold;
  padding-left: 10px; /* kasih jarak dikit biar ga nempel layar */
}
.site-logo span {
  color: #000;
}

/* Menu utama */
.site-menu {
  list-style: none;
  padding-left: 0;
}
.site-menu li {
  position: relative;
}
.site-menu > li {
  margin-left: 20px;
}
.site-menu a {
  color: #000 !important;
  text-decoration: none;
  padding: 8px 0;
  display: block;
  font-weight: 500;
}
.site-menu a:hover {
  color: #333 !important;
}

/* Dropdown */
.site-menu .dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 200px;
  background: rgba(255,255,255,0.95); /* semi transparan */
  list-style: none;
  padding: 10px 0;
  margin: 0;
  display: none;
  border: 1px solid #eee;
  z-index: 999;
}
.site-menu .dropdown li {
  margin: 0;
}
.site-menu .dropdown a {
  padding: 8px 20px;
}
.site-menu li:hover > .dropdown {
  display: block;
}

/* Sub-dropdown */
.site-menu .dropdown .dropdown {
  left: 100%;
  top: 0;
}

/* Mobile toggle */
.site-menu-toggle {
  color: #000;
  font-size: 28px;
  display: inline-block;
  padding-right: 10px; /* biar ga nempel kanan */
}

/* Responsif */
@media (max-width: 1199px) {
  .site-navigation {
    display: none;
  }
}
</style>
