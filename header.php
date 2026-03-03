
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pawan Krishna Official & Party</title>
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="assets/images/favicon.png">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
	<!-- Custom CSS -->
	<link rel="stylesheet" href="assets/css/style.css">
	<!-- AOS Animation CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
	<!-- jQuery (required for hoverIntent and dropdown animation) -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<!-- hoverIntent plugin -->
	<script src="assets/js/jquery.hoverIntent.min.js"></script>
	<!-- Main JS -->
	<script src="assets/js/main.js"></script>
</head>
<body>
<!-- Header/Navbar Start -->
<header>
	<nav class="navbar navbar-expand-lg custom-navbar">
		<div class="container nav-flex">
			<a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
				<img src="assets/images/logo4.png" alt="Logo" height="60" >
				<!-- <span class="brand-text d-none d-md-inline" style="font-size:1.5rem;font-weight:700;color:var(--brand-primary);letter-spacing:1px;">Pawan Krishna <span style="color:var(--brand-gold);font-size:1.1rem;font-weight:500;">Official & Party</span></span> -->
			</a>
			<button class="navbar-toggler d-lg-none" type="button" id="drawerToggle" aria-label="Open menu">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse d-none d-lg-flex justify-content-end align-items-center" id="navbarNav">
				<ul class="navbar-nav nav-modern align-items-center gap-2">
					<li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
					<li class="nav-item"><a class="nav-link" href="about.php">ABOUT</a></li>
					<?php include_once 'data.php'; ?>
					<li class="nav-item dropdown nav-hover-dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button">SERVICES <span class="dropdown-plus">+</span></a>
						<ul class="dropdown-menu menu-dropdown-list" aria-labelledby="servicesDropdown">
							<?php foreach ($jagran_services as $service): ?>
								<li><a class="dropdown-item menu-dropdown-item" href="service-details.php?type=jagran&service=<?= urlencode($service['title']) ?>"><?= htmlspecialchars($service['title']) ?></a></li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li class="nav-item dropdown nav-hover-dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="galleryDropdown" role="button">GALLERY <span class="dropdown-plus">+</span></a>
						<ul class="dropdown-menu menu-dropdown-list" aria-labelledby="galleryDropdown">
							<li><a class="dropdown-item menu-dropdown-item" href="gallery.php">Image Gallery</a></li>
							<li><a class="dropdown-item menu-dropdown-item" href="video-gallery.php">Video Gallery</a></li>
						</ul>
					</li>
					<li class="nav-item"><a class="nav-link" href="contact.php">CONTACT US</a></li>
				</ul>
				<a href="tel:7011239070" class="btn btn-modern-cta ms-3 d-none d-lg-inline-flex"><i class="bi bi-telephone me-1"></i> Call Now</a>
			</div>
		</div>
	</nav>
	<!-- Mobile Drawer -->
	<div id="mobileDrawerOverlay" class="drawer-overlay"></div>
	<aside id="mobileDrawer" class="mobile-drawer">
		<div class="drawer-header d-flex align-items-center justify-content-between px-3 py-3">
			<a class="navbar-brand d-flex align-items-center" href="index.php">
				<img src="assets/images/logo.png" alt="Logo" height="48" class="me-2">
			</a>
			<button class="btn-close ms-auto" id="drawerClose" aria-label="Close menu"></button>
		</div>
		<ul class="nav flex-column px-3">
			<li class="nav-item mb-2"><a class="nav-link" href="index.php">Home</a></li>
			<li class="nav-item mb-2"><a class="nav-link" href="about.php">About</a></li>
			<?php include_once 'data.php'; ?>
			<li class="nav-item mb-2">
				<a class="nav-link" data-bs-toggle="collapse" href="#drawerServices" role="button" aria-expanded="false" aria-controls="drawerServices">Services <span style="font-size:1.1em;">&#9662;</span></a>
				<div class="collapse" id="drawerServices">
					<ul class="nav flex-column ms-3">
						<?php foreach ($jagran_services as $service): ?>
							<li class="nav-item"><a class="nav-link" href="service-details.php?type=jagran&service=<?= urlencode($service['title']) ?>"><?= htmlspecialchars($service['title']) ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</li>
			<li class="nav-item mb-2"><a class="nav-link" href="index.php#videos">Video</a></li>
			<li class="nav-item mb-2"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
			<li class="nav-item mb-2"><a class="nav-link" href="contact.php">Contact</a></li>
		</ul>
	</aside>
</header>
<style>
	.mobile-drawer {
		position: fixed;
		top: 0; left: 0;
		height: 100vh;
		width: 270px;
		background: #fff;
		box-shadow: 2px 0 24px #e4492422;
		z-index: 2001;
		transform: translateX(-100%);
		transition: transform 0.32s cubic-bezier(.77,0,.18,1);
		border-top-right-radius: 18px;
		border-bottom-right-radius: 18px;
		display: flex;
		flex-direction: column;
		min-width: 220px;
		max-width: 90vw;
	}
	.mobile-drawer.open {
		transform: translateX(0);
	}
	.drawer-overlay {
		position: fixed;
		top: 0; left: 0; right: 0; bottom: 0;
		background: rgba(0,0,0,0.18);
		z-index: 2000;
		opacity: 0;
		pointer-events: none;
		transition: opacity 0.22s;
	}
	.drawer-overlay.active {
		opacity: 1;
		pointer-events: all;
	}
	.drawer-header {
		border-bottom: 1px solid #eee;
		background: linear-gradient(90deg,#fff7e6 0%,#fff 100%);
	}
	.mobile-drawer .nav-link {
		color: var(--brand-primary);
		font-weight: 500;
		font-size: 0.8rem;
		border-radius: 8px;
		padding: 0.7rem 1rem;
		margin-bottom: 2px;
		transition: background 0.18s, color 0.18s;
	}
	.mobile-drawer .nav-link:hover, .mobile-drawer .nav-link:focus {
		/* background: var(--brand-gold); */
		color: #000000;
	}
	@media (min-width: 992px) {
		.mobile-drawer, .drawer-overlay { display: none !important; }
	}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var drawer = document.getElementById('mobileDrawer');
	var overlay = document.getElementById('mobileDrawerOverlay');
	var openBtn = document.getElementById('drawerToggle');
	var closeBtn = document.getElementById('drawerClose');
	function openDrawer() {
		drawer.classList.add('open');
		overlay.classList.add('active');
		document.body.style.overflow = 'hidden';
	}
	function closeDrawer() {
		drawer.classList.remove('open');
		overlay.classList.remove('active');
		document.body.style.overflow = '';
	}
	openBtn && openBtn.addEventListener('click', openDrawer);
	closeBtn && closeBtn.addEventListener('click', closeDrawer);
	overlay && overlay.addEventListener('click', closeDrawer);
	// Close on ESC
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') closeDrawer();
	});
});
</script>
<!-- Header/Navbar End -->
