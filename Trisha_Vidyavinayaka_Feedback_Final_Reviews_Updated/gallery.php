<?php $images=glob(__DIR__.'/images/event_*'); sort($images); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Gallery | Vidyavinayaka Mahotsava 2026</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="navbar">
  <div class="nav-inner">
    <a class="logo" href="index.php">
      <span class="logo-box"><img src="images/college-logo.png" alt="Trisha Vidya College logo"></span>
      <span class="logo-text"><strong>Trisha Vidya College</strong><small>Vidyavinayaka Mahotsava 2026</small></span>
    </a>
    <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
    <nav id="navMenu"><a class="" href="index.php">Home</a><a class="" href="about.php">About</a><a class="active" href="gallery.php">Gallery</a><a class="" href="feedback.php">Feedback</a><a class="" href="admin_login.php">Admin</a></nav>
  </div>
</header>
<section class="page-banner"><div><span class="eyebrow">PHOTO GALLERY</span><h1>Celebration Memories</h1><p>ವಿದ್ಯಾವಿನಾಯಕ ಮಹೋತ್ಸವದ ಸ್ಮರಣೀಯ ಕ್ಷಣಗಳು • 2021 – 2025</p></div></section>
<section class="section"><div class="section-title"><span>📸</span><h2>Vidyavinayaka Mahotsava Gallery</h2><p>Click any image to view it larger.</p></div><div class="gallery-grid">
<?php foreach($images as $i=>$img): $n=basename($img); ?><button class="gallery-item" data-full="images/<?=htmlspecialchars($n)?>"><img src="images/<?=htmlspecialchars($n)?>" alt="Celebration photo <?=$i+1?>" loading="lazy"><span>View photo</span></button><?php endforeach; ?>
</div></section>
<div class="lightbox" id="lightbox"><button class="lightbox-close" id="lightboxClose">×</button><img id="lightboxImg" src="" alt=""></div>
<footer>
  <div class="footer-ganesha">🐘</div>
  <h2>ಗಣಪತಿ ಬಪ್ಪಾ ಮೋರಿಯಾ! 🙏</h2>
  <p>© 2026 Trisha Vidya College • Vidyavinayaka Mahotsava</p>
  <p>Culture • Creativity • Community</p>
</footer><script src="js/script.js"></script></body></html>