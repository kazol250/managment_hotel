<section>
<header class="topbar d-flex align-items-center fixed-header">
    <div class="container inner">
      <div class="d-flex align-items-center justify-content-between w-100">
        <!-- LEFT (Desktop menu) -->
        <div class="nav-col-left desktop-only align-items-center gap-1">
          <a href="#" class="menu-item">
            <i class="bi bi-building"></i>
            <span class="nav-link-min">Floor</span>
          </a>
          <a href="#" class="menu-item">
            <i class="bi bi-grid-3x3-gap"></i>
            <span class="nav-link-min">Bed</span>
          </a>
          <a href="{{ url('booking-now') }}" class="menu-item">
            <i class="bi bi-calendar-check"></i>
            <span class="nav-link-min">Booking Now</span>
          </a>
          <a href="{{ url('guest-support') }}" class="menu-item">
           <i class="bi bi-headset"></i>
            <span class="nav-link-min">Help Desk</span>
          </a>
        </div>

        <!-- LEFT (Mobile: hamburger + logo LEFT) -->
        <div class="nav-col-left mobile-only">
          <div class="mobile-left-wrap">
            <button class="btn p-0 border-0 shadow-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
              <i class="bi bi-list fs-2 text-dark"></i>
            </button>
          </div>
        </div>

        <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
          <!-- Desktop Logo -->
          <div class="destop-logo">
            <img src="{{ asset('logo/images (3).png') }}" alt="Logo">
          </div>
        </a>

        <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
          <div class="center-logo">
            <img src="{{ asset('logo/images (3).png') }}" alt="Logo" style="width:180%!important;">
          </div>
        </a>

      
        <div class="nav-col-right  justify-content-end gap-2 desktop-only">
          <a href="" class="right-item" data-bs-toggle="modal" data-bs-target="#loginModal">
            <i class="bi bi-lock"></i>
            <span class="nav-link-min">Login</span>
          </a>
          <a href="tel:+8801713558866" class="right-item">
            <i class="bi bi-telephone"></i>
            <span class="nav-link-min">+8801713-558866/55/58</span>
          </a>
        </div>

        <!-- RIGHT (Mobile only) -->
        <div class="nav-col-right mobile-only">
          <div class="mobile-right-wrap">
            <a href="#" class="right-item" data-bs-toggle="modal" data-bs-target="#loginModal">
              <i class="bi bi-lock"></i>
              <span class="nav-link-min">Login</span>
            </a>
            <a href="tel:+8801713558866" class="right-item">
              <i class="bi bi-telephone"></i>
              <span class="nav-link-min">+8801713-558866/55/58</span>
            </a>
          </div>
        </div>

      </div>
    </div>
  </header>
</section>
<!-- ===================== Header Section End===================== -->

<!-- ===================== Mobile Offcanvas Menu ===================== -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="mobileMenuLabel">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <a href="#" class="off-item"><i class="bi bi-building"></i> Floor</a>
    <a href="#" class="off-item"><i class="bi bi-grid-3x3-gap"></i> Bed</a>
    <a href="#" class="off-item"><i class="bi bi-calendar-check"></i> Booking Now</a>
    <a href="#" class="off-item"><i class="bi bi-headset"></i> Help Line</a>
    <hr>
    <a href="#" class="off-item"><i class="bi bi-lock"></i> Login</a>
    <a href="tel:+8801713558866" class="off-item"><i class="bi bi-telephone"></i> +8801713-558866/55/58</a>
  </div>
</div>
<!-- ===================== Mobile Offcanvas Menu Eend ===================== -->