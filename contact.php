
<?php include 'header.php'; ?>
<!-- Contact Hero Section -->
<section class="py-5 section-bg-decor position-relative" style="background:linear-gradient(90deg,#fff,#fff7e6 100%);" data-aos="fade-up">
	<img src="assets/images/krisna.jpg" alt="Krishna" style="position:absolute;right:40px;top:40px;width:180px;opacity:0.09;z-index:0;">
	<img src="assets/images/pank.jpg" alt="Peacock Feather" style="position:absolute;left:0;top:0;width:120px;opacity:0.12;z-index:0;">
	<img src="assets/images/basuri1.jpg" alt="Basuri" style="position:absolute;right:0;bottom:0;width:140px;opacity:0.10;z-index:0;">
	<div class="container position-relative" style="z-index:1;">
		<div class="row align-items-center">
			<div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="100">
				<h2 class="fw-bold mb-3" style="color:var(--brand-primary);font-size:2.5rem;">Contact <span style="color:var(--brand-orange);">Pawan Krishna Official & Party</span></h2>
				<p class="mb-4 fs-5">For bookings, queries, or event planning, reach out to us directly. We are always ready to help you make your event memorable!</p>
				<ul class="list-unstyled mb-4 fs-5">
					<li class="mb-2"><i class="bi bi-telephone" style="color:var(--brand-primary);margin-right:8px;"></i> <b>7011239070</b>, <b>8750364312</b></li>
					<li class="mb-2"><i class="bi bi-geo-alt" style="color:var(--brand-orange);margin-right:8px;"></i> Plot No. 2135, Soro, Near Manohar Bikaner, Lovely Tent House, Kamla Nagar, Delhi-110007</li>
					<li class="mb-2"><i class="bi bi-envelope" style="color:var(--brand-gold);margin-right:8px;"></i> <b>info@pawankrishnaofficial.com</b></li>
				</ul>
				<div class="d-flex gap-3 mb-4">
					<a href="tel:7011239070" class="px-4 py-2" style="background:var(--brand-primary);color:#fff;border-radius:8px;font-weight:500;text-decoration:none;">Call Now</a>
					<a href="https://wa.me/7011239070" target="_blank" class="px-4 py-2" style="background:var(--brand-gold);color:#fff;border-radius:8px;font-weight:500;text-decoration:none;">WhatsApp</a>
				</div>
				<div class="d-flex gap-3">
					<a href="#map" class="btn btn-outline-primary rounded-pill px-4">View Map</a>
					<a href="#faq" class="btn btn-outline-warning rounded-pill px-4">FAQ</a>
				</div>
			</div>
			<div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
				<form class="bg-white rounded-4 shadow-lg p-4">
					<h4 class="fw-bold mb-3" style="color:var(--brand-orange);">Send us a Message</h4>
					<div class="mb-3">
						<label for="name" class="form-label">Name</label>
						<input type="text" class="form-control" id="name" name="name" required>
					</div>
					<div class="mb-3">
						<label for="email" class="form-label">Email</label>
						<input type="email" class="form-control" id="email" name="email" required placeholder="example@gmail.com">
					</div>
					<div class="mb-3">
						<label for="message" class="form-label">Message</label>
						<textarea class="form-control" id="message" name="message" rows="4" required></textarea>
					</div>
					<button type="submit" class="px-4 py-2" style="background:var(--brand-orange);color:#fff;border-radius:8px;font-weight:500;text-decoration:none;border:none;">Send Message</button>
				</form>
			</div>
		</div>
	</div>
</section>

<!-- Google Map Section (Full Width) -->
<section id="map" class="py-0 bg-white" style="margin:0;padding:0;" data-aos="fade-up">
	<div style="width:100vw;max-width:100vw;position:relative;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;">
		<div class="rounded-4 overflow-hidden shadow" style="height:350px;">
			<iframe src="https://www.google.com/maps?q=Plot+No.+2135,+Soro,+Kamla+Nagar,+Delhi-110007&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-5 section-bg-decor" style="background:linear-gradient(90deg,#fffbe6 0%,#fff 100%);" data-aos="fade-up">
	<div class="container">
		<div class="text-center mb-5">
			<h2 class="fw-bold" style="color:var(--brand-primary);">Frequently Asked <span style="color:var(--brand-orange);">Questions</span></h2>
		</div>
		<div class="accordion" id="faqAccordion">
			<div class="accordion-item">
				<h2 class="accordion-header" id="faq1">
					<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
						How can I book an event?
					</button>
				</h2>
				<div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
					<div class="accordion-body">You can call us directly, WhatsApp, or fill the contact form above. Our team will get in touch with you soon.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header" id="faq2">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
						Do you provide artist/celebrity management?
					</button>
				</h2>
				<div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
					<div class="accordion-body">Yes, we have a strong network for celebrity and artist management for all types of events.</div>
				</div>
			</div>
			<div class="accordion-item">
				<h2 class="accordion-header" id="faq3">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
						Can you organize events outside Delhi?
					</button>
				</h2>
				<div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
					<div class="accordion-body">Yes, we organize events across India as per your requirements.</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Social Media Section -->
<section class="py-5 bg-white" data-aos="fade-up">
	<div class="container text-center">
		<h3 class="fw-bold mb-4" style="color:var(--brand-primary);">Connect with us on <span style="color:var(--brand-orange);">Social Media</span></h3>
		<div class="d-flex justify-content-center gap-4">
			<a href="#" class="fs-2 text-primary"><i class="bi bi-facebook"></i></a>
			<a href="#" class="fs-2 text-info"><i class="bi bi-twitter"></i></a>
			<a href="#" class="fs-2 text-danger"><i class="bi bi-youtube"></i></a>
			<a href="#" class="fs-2 text-success"><i class="bi bi-whatsapp"></i></a>
			<a href="#" class="fs-2 text-dark"><i class="bi bi-instagram"></i></a>
		</div>
	</div>
</section>

<?php include 'footer.php'; ?>
<!-- GSAP Animation Scripts for Contact Page (reuse about-animations.js) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="assets/js/about-animations.js"></script>
