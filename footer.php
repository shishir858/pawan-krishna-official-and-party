<!-- Footer Start -->
<footer class="footer-modern position-relative pt-5 pb-3 text-light" style="background:linear-gradient(120deg,#1a1a1a 70%,#b1220078 100%);overflow:hidden;">
	<img src="assets/images/pank.jpg" alt="Peacock Feather" style="position:absolute;left:0;top:0;width:100vw;height:100%;object-fit:cover;opacity:0.10;z-index:0;">
	<img src="assets/images/basuri1.jpg" alt="Basuri" style="position:absolute;right:0;top:0;width:140px;opacity:0.08;z-index:0;">
	<div class="container position-relative" style="z-index:1;">
		<div class="row g-4">
			<!-- About Widget -->
			<div class="col-md-4 col-lg-3">
				<h5 class="fw-bold mb-3" style="color:var(--brand-gold);">About Us</h5>
				<p style="font-size:15px;">Pawan Krishna Official & Party is Delhi’s leading event organizer for devotional and entertainment events, blending tradition with modern celebration.</p>
			</div>
			<!-- Quick Links Widget -->
			<div class="col-md-4 col-lg-2">
				<h6 class="fw-bold mb-3" style="color:var(--brand-gold);">Quick Links</h6>
				<ul class="list-unstyled">
					<li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
					<li><a href="about.php" class="text-light text-decoration-none">About</a></li>
					<li><a href="services.php" class="text-light text-decoration-none">Services</a></li>
					<li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
				</ul>
			</div>
			<!-- Contact Info Widget -->
			<div class="col-md-4 col-lg-3">
				<h6 class="fw-bold mb-3" style="color:var(--brand-gold);">Contact Info</h6>
				<p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i>Plot No. 2135, Soro, Kamla Nagar, Delhi-110007</p>
				<p class="mb-1"><i class="bi bi-telephone-fill me-2"></i><a href="tel:7011239070" class="text-light">7011239070</a>, <a href="tel:8750364312" class="text-light">8750364312</a></p>
				<p class="mb-0"><i class="bi bi-envelope-fill me-2"></i><a href="mailto:info@pawankrishnaofficial.com" class="text-light">info@pawankrishnaofficial.com</a></p>
			</div>
			<!-- Newsletter Widget -->
			<div class="col-md-6 col-lg-4">
				<h6 class="fw-bold mb-3" style="color:var(--brand-gold);">Newsletter</h6>
				<form class="d-flex mb-2" onsubmit="return false;">
					<input type="email" class="form-control rounded-start" placeholder="Your email" style="max-width:220px;">
					<button class="btn btn-warning rounded-end ms-1" type="submit">Subscribe</button>
				</form>
				<small>Get updates on events and offers. No spam.</small>
			</div>
		</div>
		<hr class="my-4" style="border-color:#fff2;">
		<div class="row align-items-center">
			<div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
				&copy; <?php echo date('Y'); ?> <span style="color:var(--brand-gold);">Pawan Krishna Official & Party</span>. All rights reserved.
			</div>
			<div class="col-md-6 text-center text-md-end">
				<a href="#" class="text-light fs-4 me-3"><i class="bi bi-facebook"></i></a>
				<a href="#" class="text-light fs-4 me-3"><i class="bi bi-instagram"></i></a>
				<a href="#" class="text-light fs-4 me-3"><i class="bi bi-youtube"></i></a>
				<a href="#" class="text-light fs-4 me-3"><i class="bi bi-twitter"></i></a>
				<a href="#" class="text-light fs-4"><i class="bi bi-whatsapp"></i></a>
			</div>
		</div>
	</div>
</footer>
<!-- Footer End -->

<!-- Fixed WhatsApp & Call Button -->
<style>
	.fixed-action-btn {
		z-index: 1050;
		right: 0;
		position: fixed;
		bottom: 2.5rem;
		margin-right: 1.5rem;
		display: flex;
		flex-direction: column;
		align-items: end;
		gap: 1rem;
	}
	.fab-btn {
		width: 60px;
		height: 60px;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 2rem;
		box-shadow: 0 6px 24px #e4492433, 0 1.5px 4px #0001;
		border: 3px solid #fff;
		transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
		background: linear-gradient(135deg, var(--brand-gold) 60%, #fff7e6 100%);
		color: #fff;
		position: relative;
		overflow: hidden;
	}
	.fab-btn.fab-call {
		background: linear-gradient(135deg, var(--brand-primary) 60%, #fff7e6 100%);
		color: #fff;
	}
	.fab-btn:hover, .fab-btn:focus {
		transform: scale(1.08) translateY(-2px);
		box-shadow: 0 10px 32px #e4492455, 0 2px 8px #0002;
		filter: brightness(1.08);
	}
	.fab-btn .fab-label {
		position: absolute;
		right: 110%;
		background: #fff;
		color: #222;
		font-size: 1rem;
		font-weight: 500;
		padding: 0.4rem 1rem;
		border-radius: 8px;
		box-shadow: 0 2px 8px #e4492411;
		opacity: 0;
		pointer-events: none;
		transition: opacity 0.18s, right 0.18s;
		white-space: nowrap;
	}
	.fab-btn:hover .fab-label, .fab-btn:focus .fab-label {
		opacity: 1;
		right: 120%;
	}
</style>
<div class="fixed-action-btn">
		<a href="https://wa.me/7011239070" target="_blank" class="fab-btn" title="WhatsApp">
				<i class="bi bi-whatsapp"></i>
				<span class="fab-label">WhatsApp</span>
		</a>
		<a href="tel:7011239070" class="fab-btn fab-call" title="Call">
				<i class="bi bi-telephone"></i>
				<span class="fab-label">Call Now</span>
		</a>
</div>

<!-- Bootstrap Bundle JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS Animation JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:700, once:true});</script>
<!-- Optionally add Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<!-- Custom animation for gasp -->
<style>
	.gasp-animate {
		animation: gaspPulse 1.5s infinite alternate;
	}
	@keyframes gaspPulse {
		0% { transform: scale(1); box-shadow: 0 0 0 0 #25d36611; }
		100% { transform: scale(1.01); box-shadow: 0 0 4px 1px #25d36611; }
	}
</style>
</body>
</html>
