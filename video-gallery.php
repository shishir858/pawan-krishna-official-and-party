
<?php include 'header.php'; ?>
<?php include 'video-data.php'; ?>
<!-- Video Gallery Banner Start -->
<section class="hero-section gallery-hero position-relative d-flex align-items-center" style="min-height:340px;">
  <div class="container position-relative z-2">
    <div class="row align-items-center">
      <div class="col-lg-7 col-md-8">
        <h1 class="fw-bold mb-2" style="color:var(--brand-primary);font-size:2.3rem;">Video Gallery</h1>
        <p class="lead mb-0" style="color:#444;max-width:520px;">Watch highlights and special moments from our Jagran & Bhajan events. Experience the devotion and celebration in motion!</p>
      </div>
    </div>
  </div>
  <div class="hero-bg-overlay position-absolute top-0 start-0 w-100 h-100" style="background:linear-gradient(90deg,#fff7e6cc 0%,#fff0 60%);z-index:1;"></div>
</section>
<!-- Video Gallery Banner End -->

<!-- Video Gallery Grid Start -->
<section class="gallery-section py-5">
  <div class="container">
    <div class="row g-4">
      <?php
      foreach ($video_list as $video): ?>
        <div class="col-lg-4 col-md-6 col-12">
          <div class="gallery-video-card shadow-sm rounded-4 overflow-hidden position-relative h-100">
            <div class="ratio ratio-16x9">
              <iframe
                width="100%"
                height="200"
                src="<?= $video['src'] ?>"
                title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
                style="border:0;"
              ></iframe>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- Video Gallery Grid End -->

<!-- Gallery Call to Action -->
<section class="gallery-cta-section py-5 bg-light">
  <div class="container text-center">
    <h3 class="fw-bold mb-3" style="color:var(--brand-primary);">Want to Book Us for Your Next Event?</h3>
    <a href="contact.php" class="btn btn-danger px-4 py-2" style="font-size:1.15rem;border-radius:2rem;background:linear-gradient(90deg,#e44924 60%,#ff6600 100%);border:none;box-shadow:0 4px 16px #e4492422;">Contact Now</a>
  </div>
</section>
<?php include 'footer.php'; ?>
