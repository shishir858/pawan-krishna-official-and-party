<?php include 'header.php'; ?>
<?php include 'data.php'; ?>
<?php
$type = $_GET['type'] ?? '';
$service_title = $_GET['service'] ?? '';
$service_data = null;
// Always define $related for sidebar and related services
$related = [];
if ($type === 'jagran') {
	$related = $jagran_services;
	foreach ($jagran_services as $s) {
		if ($s['title'] === $service_title) {
			$service_data = $s;
			break;
		}
	}
} elseif ($type === 'entertainment') {
	$related = $entertainment_services;
	foreach ($entertainment_services as $s) {
		if ($s['title'] === $service_title) {
			$service_data = $s;
			break;
		}
	}
}
?>


<!-- Service Details Banner with Overlay & Breadcrumb -->
<section class="position-relative" style="height:320px;background:url('assets/images/services-banner.jpg') center/cover no-repeat;">
	<div style="position:absolute;inset:0;background:rgba(34,34,34,0.55);"></div>
	<div class="container h-100 position-relative" style="z-index:2;">
		<div class="d-flex flex-column justify-content-center align-items-center h-100 text-center">
			<nav aria-label="breadcrumb" class="mb-2">
				<ol class="breadcrumb justify-content-center">
					<li class="breadcrumb-item"><a href="index.php" style="color:#ffe6c2;">Home</a></li>
					<li class="breadcrumb-item"><a href="services.php?type=<?= htmlspecialchars($type) ?>" style="color:#ffe6c2;">Services</a></li>
					<li class="breadcrumb-item active text-white" aria-current="page"><?= htmlspecialchars($service_title) ?></li>
				</ol>
			</nav>
			<h1 class="fw-bold mb-0" style="color:#fff;letter-spacing:1px;">Service Details</h1>
		</div>
	</div>
</section>

<section class="py-5 section-bg-decor" style="background:linear-gradient(90deg,#fff,#fff7e6 100%);">
	<div class="container">
		<?php if ($service_data): ?>
		<div class="row mb-5">
			
			<!-- Main Details & Contact Form -->
			<div class="col-lg-8 mb-4 mb-lg-0">
				<div class="glass-card shadow-lg rounded-4 overflow-hidden position-relative mb-4" style="backdrop-filter:blur(8px);background:rgba(255,255,255,0.7);">
					<img src="<?= $service_data['image'] ?>" alt="<?= htmlspecialchars($service_data['title']) ?>" class="img-fluid w-100" style="object-fit:cover;max-height:810px;">
				</div>
				<div class="p-4 bg-white rounded-4 shadow-sm mb-4">
					<div class="mb-3">
						<i class="bi bi-star-fill" style="font-size:2rem;color:var(--brand-gold);"></i>
					</div>
					<h2 class="fw-bold mb-3" style="color:var(--brand-primary);font-size:2.2rem;">
						<?= htmlspecialchars($service_data['title']) ?>
					</h2>
					<p class="lead mb-4" style="color:#444;">
						<?= htmlspecialchars($service_data['desc']) ?>
					</p>
					<!-- Features/Benefits List -->
					<ul class="list-unstyled mb-4">
						<li class="mb-2"><i class="bi bi-check-circle-fill" style="color:var(--brand-primary);margin-right:8px;"></i> Professional team & seamless arrangements</li>
						<li class="mb-2"><i class="bi bi-check-circle-fill" style="color:var(--brand-orange);margin-right:8px;"></i> Customizable as per your needs</li>
						<li class="mb-2"><i class="bi bi-check-circle-fill" style="color:var(--brand-gold);margin-right:8px;"></i> Memorable experience guaranteed</li>
					</ul>
				</div>

				<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
					<h5 class="fw-bold mb-3" style="color:var(--brand-gold);">Why Choose Us?</h5>
					<ul class="list-unstyled mb-3">
						<li class="mb-2"><i class="bi bi-award-fill me-2" style="color:var(--brand-primary);"></i> 15+ Years Experience</li>
						<li class="mb-2"><i class="bi bi-people-fill me-2" style="color:var(--brand-orange);"></i> 1000+ Events Managed</li>
						<li class="mb-2"><i class="bi bi-music-note-beamed me-2" style="color:var(--brand-gold);"></i> Best Artists & Musicians</li>
						<li class="mb-2"><i class="bi bi-shield-lock-fill me-2" style="color:var(--brand-primary);"></i> Trusted & Secure</li>
					</ul>
					<hr>
					<div class="d-flex align-items-center gap-2">
						<i class="bi bi-person-circle" style="font-size:2.5rem;color:var(--brand-primary);"></i>
						<div>
							<div class="fw-bold" style="color:var(--brand-primary);">Pawan Krishna</div>
							<div style="color:var(--brand-gold);font-size:0.98rem;">Founder & Lead Artist</div>
						</div>
					</div>
				</div>
				
				<!-- Contact Form -->
				<div class="p-4 bg-white rounded-4 shadow-sm">
					<h4 class="fw-bold mb-3" style="color:var(--brand-primary);">Get in Touch</h4>
					<form action="contact.php" method="post">
						<div class="mb-3">
							<input type="text" name="name" class="form-control" placeholder="Your Name" required>
						</div>
						<div class="mb-3">
							<input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
						</div>
						<div class="mb-3">
							<input type="email" name="email" class="form-control" placeholder="info@pawankrishnaofficial.com">
						</div>
						<div class="mb-3">
							<textarea name="message" class="form-control" rows="3" placeholder="Your Message" required></textarea>
						</div>
						<input type="hidden" name="service" value="<?= htmlspecialchars($service_data['title']) ?>">
						<button type="submit" class="btn btn-modern-cta w-100">Send Inquiry</button>
					</form>
				</div>
			</div>

			<!-- Sidebar -->
			<div class="col-lg-4 mb-4 mb-lg-0">
				<div class="bg-white rounded-4 shadow-sm p-4 sticky-top" style="top:100px;">
					<h5 class="fw-bold mb-3" style="color:var(--brand-primary);">Quick Actions</h5>
					<ul class="list-unstyled mb-4">
						<li class="mb-2"><a href="contact.php" class="text-decoration-none" style="color:var(--brand-primary);font-weight:500;"><i class="bi bi-envelope-fill me-2"></i>Contact Us</a></li>
						<li class="mb-2"><a href="https://wa.me/7011239070" target="_blank" class="text-decoration-none" style="color:var(--brand-gold);font-weight:500;"><i class="bi bi-whatsapp me-2"></i>WhatsApp</a></li>
						<li class="mb-2"><a href="tel:7011239070" class="text-decoration-none" style="color:var(--brand-orange);font-weight:500;"><i class="bi bi-telephone-fill me-2"></i>Call Now</a></li>
						<li class="mb-2"><a href="services.php?type=<?= $type ?>" class="text-decoration-none" style="color:var(--brand-primary);font-weight:500;"><i class="bi bi-arrow-left me-2"></i>Back to Services</a></li>
					</ul>
					<hr>
					<h6 class="fw-bold mb-2" style="color:var(--brand-gold);">Other Services</h6>
					<ul class="list-unstyled">
						<?php foreach ($related as $s) { if ($s['title'] !== $service_title): ?>
						<li class="mb-2"><a href="service-details.php?type=<?= $type ?>&service=<?= urlencode($s['title']) ?>" class="text-decoration-none" style="color:var(--brand-orange);font-weight:500;">- <?= htmlspecialchars($s['title']) ?></a></li>
						<?php endif; } ?>
					</ul>
				</div>
			</div>
			
		</div>
		<!-- Related Services (show only 3) -->
		<div class="mb-5">
			<h3 class="fw-bold mb-4" style="color:var(--brand-primary);">Related Services</h3>
			<div class="row g-4">
				<?php
				$related = [];
				if ($type === 'jagran') $related = $jagran_services;
				elseif ($type === 'entertainment') $related = $entertainment_services;
				$count = 0;
				foreach ($related as $s) {
					if ($s['title'] === $service_title) continue;
					if ($count >= 3) break;
					$count++;
				?>
				<div class="col-12 col-sm-6 col-lg-4">
					<div class="card h-100 shadow-sm service-card gasp-animate">
						<img src="<?= $s['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($s['title']) ?>">
						<div class="card-body text-center">
							<h5 class="card-title mb-2" style="color:var(--brand-orange);">
								<?= htmlspecialchars($s['title']) ?>
							</h5>
							<a href="service-details.php?type=<?= $type ?>&service=<?= urlencode($s['title']) ?>" class="px-3 py-1" style="background:var(--brand-primary);color:#fff;border-radius:6px;font-weight:500;text-decoration:none;">View Details</a>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>
		</div>
		<?php else: ?>
		<div class="text-center py-5">
			<h2 class="fw-bold mb-3" style="color:var(--brand-primary);">Service Not Found</h2>
			<p class="lead mb-4" style="color:#444;">Sorry, the requested service could not be found. Please check the link or go back to the services page.</p>
			<a href="services.php" class="px-4 py-2" style="background:var(--brand-orange);color:#fff;border-radius:8px;font-weight:500;text-decoration:none;">Back to Services</a>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php include 'footer.php'; ?>
<!-- GSAP Animation Scripts for Details Page (reuse about-animations.js) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="assets/js/about-animations.js"></script>
