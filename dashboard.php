<?php
require 'includes/config.php';
require_login();
$first = explode(' ', $_SESSION['user']['name'])[0];
$records = [
    ['U', 'underscores', 'Clear vinyl', '29.99', 'assets/images/underscores-vinyl.jpg'],
    ['Popstar', 'Tinashe', 'Starry Eyes vinyl + signed insert', '29.98', 'assets/images/popstar-vinyl.png'],
    ['WOR$T GIRL IN AMERICA', 'Slayyyter', 'Coke bottle clear vinyl', '31.00', 'assets/images/slayyyter-vinyl.jpg'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Discover | groove</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dash">
<aside class="side">
  <div class="logo">groove</div><small class="tag dark">THE RECORD CLUB</small>
  <small class="label">YOUR CORNER</small>
  <nav>
    <a class="active" href="dashboard.php"><span class="nav-icon" aria-hidden="true">&#8962;</span>Discover</a>
    <a href="#"><span class="nav-icon" aria-hidden="true">&#9673;</span>Browse records</a>
    <a href="#"><span class="nav-icon" aria-hidden="true">&#9825;</span>Wishlist</a>
    <a href="#"><span class="nav-icon" aria-hidden="true">&#9633;</span>My orders</a>
    <hr><a href="#"><span class="nav-icon" aria-hidden="true">&#9787;</span>My account</a>
  </nav>
  <div class="keep"><b>Keep on digging.</b><p>Your next great find is around the corner.</p></div>
  <a href="#"><span class="nav-icon" aria-hidden="true">&#63;</span>Need a hand?</a>
  <a href="logout.php"><span class="nav-icon" aria-hidden="true">&#10162;</span>Log out</a>
</aside>
<section class="main">
  <header>
    <div class="search-box"><span aria-hidden="true">&#8981;</span><input class="search" type="search" placeholder="Search records, artists, etc..." aria-label="Search records, artists, etc."></div>
    <div class="bag"><span class="bag-icon" aria-hidden="true"></span><span>Bag (0)</span></div>
  </header>
  <div class="content">
    <h1>Your daily spin.</h1>
    <p class="sub">Good to have you back, <?= e($first) ?>. Let's find something worth flipping.</p>
    <div class="hero-row">
      <div class="hero">
        <div class="hero-copy"><small class="tag">THE OFFBEAT EDIT / 001</small><h2>A little offbeat.<br>Entirely your taste.</h2><p>Singular voices. Records that stay with you.</p><a class="btn sm light" href="#">Explore the edit <span aria-hidden="true">&rarr;</span></a></div>
        <div class="hero-art"><img src="assets/images/fiona-apple-vinyl.png" alt=""><span aria-hidden="true">&#10022;</span></div>
      </div>
      <div class="stats"><small>YOUR LITTLE RECORD WORLD</small><h2>Room for<br>one more?</h2><div class="stat-list"><div><b>12</b><span>saved records</span></div><div><b>02</b><span>orders on the way</span></div></div></div>
    </div>
    <div class="section-title"><h3>Handpicked for your shelf</h3><a href="#">Browse all records</a></div>
    <div class="cards">
      <?php foreach ($records as $r): ?>
      <article class="card"><div class="cover"><img src="<?= e($r[4]) ?>" alt=""><span class="favorite" aria-hidden="true">&#9825;</span></div>
        <h4><?= e($r[0]) ?></h4><small><?= e($r[1]) ?> &middot; <?= e($r[2]) ?></small>
        <div class="row"><b>$<?= e($r[3]) ?> USD</b><button class="btn sm">+ Add</button></div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="content-footer"><a href="#">Explore all genres <span aria-hidden="true">&rarr;</span></a></div>
  </div>
</section>
</body>
</html>
