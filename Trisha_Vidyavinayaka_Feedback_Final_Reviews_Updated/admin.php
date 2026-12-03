<?php
session_start(); if(empty($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
require_once 'db.php';
$filter=$_GET['type']??'';
$where=''; $types=''; $param='';
if(in_array($filter,['Student','Staff','Non-Teaching Staff'],true)){ $where='WHERE user_type=?'; $types='s'; $param=$filter; }
$total=$conn->query("SELECT COUNT(*) c FROM feedback")->fetch_assoc()['c'];
$student=$conn->query("SELECT COUNT(*) c FROM feedback WHERE user_type='Student'")->fetch_assoc()['c'];
$staff=$conn->query("SELECT COUNT(*) c FROM feedback WHERE user_type='Staff'")->fetch_assoc()['c'];
$nts=$conn->query("SELECT COUNT(*) c FROM feedback WHERE user_type='Non-Teaching Staff'")->fetch_assoc()['c'];
$avg=$conn->query("SELECT ROUND(AVG(q1),2) a1, ROUND(AVG(q2),2) a2, ROUND(AVG(q3),2) a3, ROUND(AVG(q4),2) a4, ROUND(AVG(q5),2) a5 FROM feedback")->fetch_assoc();
$sql="SELECT * FROM feedback $where ORDER BY created_at DESC";
$stmt=$conn->prepare($sql); if($types)$stmt->bind_param($types,$param); $stmt->execute(); $rows=$stmt->get_result();
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Admin Dashboard</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="navbar">
  <div class="nav-inner">
    <a class="logo" href="index.php">
      <span class="logo-box"><img src="images/college-logo.png" alt="Trisha Vidya College logo"></span>
      <span class="logo-text"><strong>Trisha Vidya College</strong><small>Vidyavinayaka Mahotsava 2026</small></span>
    </a>
    <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
    <nav id="navMenu"><a class="" href="index.php">Home</a><a class="" href="about.php">About</a><a class="" href="gallery.php">Gallery</a><a class="" href="feedback.php">Feedback</a><a class="" href="admin_login.php">Admin</a></nav>
  </div>
</header>
<section class="page-banner compact"><div><span class="eyebrow">ADMIN DASHBOARD</span><h1>Feedback Overview</h1><p>2026 Ganesh Chaturthi Celebration</p></div></section>
<section class="section"><div class="admin-container">
<div class="stats"><div><strong><?=$total?></strong><span>Total Responses</span></div><div><strong><?=$student?></strong><span>Students</span></div><div><strong><?=$staff?></strong><span>Teaching Staff</span></div><div><strong><?=$nts?></strong><span>Non-Teaching Staff</span></div></div>
<h2 class="admin-title">Average Rating by Review</h2>
<div class="avg-grid">
  <div><span>Decoration & Theme</span><b><?=($avg['a1']??'—')?> / 5 ★</b></div>
  <div><span>Mahapuja & Mangalarathi</span><b><?=($avg['a2']??'—')?> / 5 ★</b></div>
  <div><span>Cultural Events</span><b><?=($avg['a3']??'—')?> / 5 ★</b></div>
  <div><span>IoT Models</span><b><?=($avg['a4']??'—')?> / 5 ★</b></div>
  <div><span>Ganesh Visarjana</span><b><?=($avg['a5']??'—')?> / 5 ★</b></div>
</div>
<div class="filter-bar"><a class="<?=($filter===''?'selected':'')?>" href="admin.php">All</a><a class="<?=($filter==='Student'?'selected':'')?>" href="?type=Student">Students</a><a class="<?=($filter==='Staff'?'selected':'')?>" href="?type=Staff">Teaching Staff</a><a class="<?=($filter==='Non-Teaching Staff'?'selected':'')?>" href="?type=Non-Teaching%20Staff">Non-Teaching Staff</a><a href="export_csv.php">Export CSV</a><a href="logout.php">Logout</a></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Date</th><th>Type</th><th>Name</th><th>Course</th><th>Section</th><th>Decoration & Theme</th><th>Mahapuja & Mangalarathi</th><th>Cultural Events</th><th>IoT Models</th><th>Ganesh Visarjana</th></tr></thead><tbody>
<?php while($r=$rows->fetch_assoc()): ?><tr><td><?=$r['id']?></td><td><?=htmlspecialchars($r['created_at'])?></td><td><?=htmlspecialchars($r['user_type'])?></td><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['course']??'—')?></td><td><?=htmlspecialchars($r['section']??'—')?></td><?php for($i=1;$i<=5;$i++): ?><td><?=str_repeat('★',(int)$r['q'.$i]) . str_repeat('☆',5-(int)$r['q'.$i])?></td><?php endfor; ?></tr><?php endwhile; ?></tbody></table></div>
</div></section><footer>
  <div class="footer-ganesha">🐘</div>
  <h2>ಗಣಪತಿ ಬಪ್ಪಾ ಮೋರಿಯಾ! 🙏</h2>
  <p>© 2026 Trisha Vidya College • Vidyavinayaka Mahotsava</p>
  <p>Culture • Creativity • Community</p>
</footer></body></html>