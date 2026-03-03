
<?php include 'header.php'; ?>
<?php include 'data.php'; ?>

<!-- Archive Page Banner with Overlay -->
<section class="position-relative" style="height:320px; background:url('assets/images/services-banner.jpg') center/cover no-repeat;">
	<div style="position:absolute;inset:0;background:rgba(34,34,34,0.55);"></div>
	<div class="container h-100 position-relative" style="z-index:2;">
		<div class="d-flex flex-column justify-content-center align-items-center h-100 text-center">
			<h1 class="fw-bold mb-2" style="color:#fff;letter-spacing:1px;">Our Services</h1>
			<!-- <p class="lead mb-0" style="color:#ffe6c2;max-width:600px;">Explore our wide range of devotional and entertainment services, curated to make your events memorable and full of joy. Choose a category to see specialized offerings for every occasion.</p> -->
		</div>
	</div>
</section>
<?php
$type = isset($_GET['type']) ? $_GET['type'] : '';
$show_jagran = ($type === 'jagran' || $type === '');
$show_entertainment = ($type === 'entertainment' || $type === '');
?>
<section class="py-5 section-bg-decor" style="background:linear-gradient(90deg,#fff,#fff7e6 100%);">
	<div class="container">
		<?php if($show_jagran): ?>
		<div class="mb-5">
			<h4 class="fw-bold mb-3" style="color:var(--brand-primary);">Jagran & Bhajan</h4>
			<p class="mb-4" style="color:#444;">Experience the divine with our Jagran & Bhajan services, where devotion meets celebration. Our expert team organizes soulful events including Mata Ki Chowki, Bhajan Sandhya, Sundar Kand Paath, and more—ensuring a spiritual atmosphere, melodious music, and seamless arrangements for every religious occasion and family gathering.</p>
			<div class="row g-4">
				<?php foreach($jagran_services as $service): ?>
				<div class="col-12 col-sm-6 col-lg-3">
					<div class="card h-100 shadow-sm service-card gasp-animate">
						<img src="<?= $service['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($service['title']) ?>">
						<div class="card-body text-center">
							<h5 class="card-title mb-2" style="color:var(--brand-orange);"><?= htmlspecialchars($service['title']) ?></h5>
							<p class="card-text small mb-2" style="color:#444;"><?= htmlspecialchars($service['desc']) ?></p>
							<a href="service-details.php?type=jagran&service=<?= urlencode($service['title']) ?>" class="px-3 py-1" style="background:var(--brand-primary);color:#fff;border-radius:6px;font-weight:500;text-decoration:none;">View Details</a>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>
		<?php if($show_entertainment): ?>
		<div class="mb-5">
			<h4 class="fw-bold mb-3" style="color:var(--brand-primary);">Entertainment N Artist</h4>
			<p class="mb-4" style="color:#444;">Add excitement to your events with our Entertainment N Artist category. From celebrity artist management and live bands to dance troupes, DJs, comedians, and magicians, we bring vibrant performances and creative talent to weddings, parties, and corporate events—making every celebration lively, memorable, and truly unique.</p>
			<div class="row g-4">
				<?php foreach($entertainment_services as $service): ?>
				<div class="col-12 col-sm-6 col-lg-3">
					<div class="card h-100 shadow-sm service-card gasp-animate">
						<img src="<?= $service['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($service['title']) ?>">
						<div class="card-body text-center">
							<h5 class="card-title mb-2" style="color:var(--brand-orange);"><?= htmlspecialchars($service['title']) ?></h5>
							<p class="card-text small mb-2" style="color:#444;"><?= htmlspecialchars($service['desc']) ?></p>
							<a href="service-details.php?type=entertainment&service=<?= urlencode($service['title']) ?>" class="px-3 py-1" style="background:var(--brand-primary);color:#fff;border-radius:6px;font-weight:500;text-decoration:none;">View Details</a>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php include 'footer.php'; ?>
