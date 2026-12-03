<?php session_start(); $error=$_SESSION['error']??''; unset($_SESSION['error']); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Feedback | Vidyavinayaka Mahotsava 2026</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="navbar">
  <div class="nav-inner">
    <a class="logo" href="index.php">
      <span class="logo-box"><img src="images/college-logo.png" alt="Trisha Vidya College logo"></span>
      <span class="logo-text"><strong>Trisha Vidya College</strong><small>Vidyavinayaka Mahotsava 2026</small></span>
    </a>
    <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
    <nav id="navMenu"><a class="" href="index.php">Home</a><a class="" href="about.php">About</a><a class="" href="gallery.php">Gallery</a><a class="active" href="feedback.php">Feedback</a><a class="" href="admin_login.php">Admin</a></nav>
  </div>
</header>
<section class="page-banner compact"><div><span class="eyebrow">YOUR VOICE MATTERS</span><h1>Ganesh Chaturthi Feedback</h1><p>ಗಣೇಶ ಚತುರ್ಥಿ ಆಚರಣೆಯ ಕುರಿತು ನಿಮ್ಮ ಅಮೂಲ್ಯ ಪ್ರತಿಕ್ರಿಯೆ</p></div></section>
<section class="feedback-section"><div class="feedback-container">
<div class="section-title"><span>🙏</span><h2>Share Your Experience</h2><p>Please answer all 10 questions. 1 = Very Poor • 5 = Excellent</p></div>
<?php if($error): ?><div class="message error-message">❌ <?=htmlspecialchars($error)?></div><?php endif; ?>
<form id="feedbackForm" class="feedback-form" action="submit_feedback.php" method="post">
<div class="category-box"><h3>👤 Select Your Category</h3><div class="category-options">
<label class="category-card"><input type="radio" name="user_type" value="Student" required><span class="category-icon">🎓</span><span><strong>Student</strong><small>ವಿದ್ಯಾರ್ಥಿ</small></span></label>
<label class="category-card"><input type="radio" name="user_type" value="Staff"><span class="category-icon">👨‍🏫</span><span><strong>Teaching Staff</strong><small>ಬೋಧಕ ಸಿಬ್ಬಂದಿ</small></span></label>
<label class="category-card"><input type="radio" name="user_type" value="Non-Teaching Staff"><span class="category-icon">👥</span><span><strong>Non-Teaching Staff</strong><small>ಬೋಧಕೇತರ ಸಿಬ್ಬಂದಿ</small></span></label>
</div></div>
<div class="form-grid"><div class="form-group"><label>Name <span>*</span></label><input type="text" name="name" required></div></div>
<div id="studentFields" class="dynamic-fields"><div class="form-grid"><div class="form-group"><label>Course / Class <span>*</span></label><select name="course" id="course"><option value="">Select Course / Class</option><option>1st PUC</option><option>2nd PUC</option><option>1st B.Com</option><option>2nd B.Com</option><option>3rd B.Com</option><option>1st BCA</option><option>2nd BCA</option><option>3rd BCA</option><option>Other</option></select></div><div class="form-group"><label>Section <span>*</span></label><select name="section" id="section"><option value="">Select Section</option><option>A</option><option>B</option><option>C</option><option>D</option><option>Other</option></select></div></div></div>
<div id="staffFields" class="dynamic-fields"></div><div id="nonStaffFields" class="dynamic-fields"></div>
<h2 class="form-subtitle">Rate the 2026 Celebration</h2>
<p class="form-note">Please rate each of the five areas using the stars. All five ratings are required.</p>
<div class="review-questions">
<div class="question">
  <p><strong>1.</strong> How would you rate the decoration and theme of the event?</p>
  <div class="star-rating" aria-label="How would you rate the decoration and theme of the event?">
    <input type="radio" id="q1_star5" name="q1" value="5" required><label for="q1_star5" title="5 stars">★</label>
    <input type="radio" id="q1_star4" name="q1" value="4"><label for="q1_star4" title="4 stars">★</label>
    <input type="radio" id="q1_star3" name="q1" value="3"><label for="q1_star3" title="3 stars">★</label>
    <input type="radio" id="q1_star2" name="q1" value="2"><label for="q1_star2" title="2 stars">★</label>
    <input type="radio" id="q1_star1" name="q1" value="1"><label for="q1_star1" title="1 star">★</label>
  </div>
</div>
<div class="question">
  <p><strong>2.</strong> How would you rate the Mahapuja and Mangalarathi?</p>
  <div class="star-rating" aria-label="How would you rate the Mahapuja and Mangalarathi?">
    <input type="radio" id="q2_star5" name="q2" value="5" required><label for="q2_star5" title="5 stars">★</label>
    <input type="radio" id="q2_star4" name="q2" value="4"><label for="q2_star4" title="4 stars">★</label>
    <input type="radio" id="q2_star3" name="q2" value="3"><label for="q2_star3" title="3 stars">★</label>
    <input type="radio" id="q2_star2" name="q2" value="2"><label for="q2_star2" title="2 stars">★</label>
    <input type="radio" id="q2_star1" name="q2" value="1"><label for="q2_star1" title="1 star">★</label>
  </div>
</div>
<div class="question">
  <p><strong>3.</strong> How would you rate the cultural events?</p>
  <div class="star-rating" aria-label="How would you rate the cultural events?">
    <input type="radio" id="q3_star5" name="q3" value="5" required><label for="q3_star5" title="5 stars">★</label>
    <input type="radio" id="q3_star4" name="q3" value="4"><label for="q3_star4" title="4 stars">★</label>
    <input type="radio" id="q3_star3" name="q3" value="3"><label for="q3_star3" title="3 stars">★</label>
    <input type="radio" id="q3_star2" name="q3" value="2"><label for="q3_star2" title="2 stars">★</label>
    <input type="radio" id="q3_star1" name="q3" value="1"><label for="q3_star1" title="1 star">★</label>
  </div>
</div>
<div class="question">
  <p><strong>4.</strong> How would you rate the IoT models?</p>
  <div class="star-rating" aria-label="How would you rate the IoT models?">
    <input type="radio" id="q4_star5" name="q4" value="5" required><label for="q4_star5" title="5 stars">★</label>
    <input type="radio" id="q4_star4" name="q4" value="4"><label for="q4_star4" title="4 stars">★</label>
    <input type="radio" id="q4_star3" name="q4" value="3"><label for="q4_star3" title="3 stars">★</label>
    <input type="radio" id="q4_star2" name="q4" value="2"><label for="q4_star2" title="2 stars">★</label>
    <input type="radio" id="q4_star1" name="q4" value="1"><label for="q4_star1" title="1 star">★</label>
  </div>
</div>
<div class="question">
  <p><strong>5.</strong> How would you rate the Ganesh Visarjana?</p>
  <div class="star-rating" aria-label="How would you rate the Ganesh Visarjana?">
    <input type="radio" id="q5_star5" name="q5" value="5" required><label for="q5_star5" title="5 stars">★</label>
    <input type="radio" id="q5_star4" name="q5" value="4"><label for="q5_star4" title="4 stars">★</label>
    <input type="radio" id="q5_star3" name="q5" value="3"><label for="q5_star3" title="3 stars">★</label>
    <input type="radio" id="q5_star2" name="q5" value="2"><label for="q5_star2" title="2 stars">★</label>
    <input type="radio" id="q5_star1" name="q5" value="1"><label for="q5_star1" title="1 star">★</label>
  </div>
</div>
</div>
<button class="submit-btn" type="submit">🙏 Submit Feedback</button>
</form></div></section>
<footer>
  <div class="footer-ganesha">🐘</div>
  <h2>ಗಣಪತಿ ಬಪ್ಪಾ ಮೋರಿಯಾ! 🙏</h2>
  <p>© 2026 Trisha Vidya College • Vidyavinayaka Mahotsava</p>
  <p>Culture • Creativity • Community</p>
</footer><script src="js/script.js"></script></body></html>