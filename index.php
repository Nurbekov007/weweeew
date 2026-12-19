<?php $title='A space for all things creative'; $page='home'; require 'includes/header.php';
$feat = [['Painting','Paint your pet','From 45','c-pink'],['Ceramics','Plant pots by hand','From 55','c-lilac'],['Crafts','Bags, mugs and mirrors','From 32','c-yellow']]; ?>
<section class="hero">
  <div class="hero-text">
    <p class="tabs"><span class="t on">Workshops &amp; courses</span><span class="t">Private parties &amp; events</span></p>
    <h1>A space for all things creative!</h1>
    <p>Creative workshops in painting, ceramics and crafts, plus a cosy café and inspiring community events. For all ages and every level.</p>
    <a class="btn" href="workshops.php">See the course calendar</a>
    <a class="link" href="register.php">Ready? Book your seat</a>
  </div>
  <div class="hero-art" aria-hidden="true">
    <div class="tile a"><span>Neon night</span></div>
    <div class="tile b"><span>Pet portraits</span></div>
    <div class="tile c"><span>Clay and glaze</span></div>
    <div class="tile d"><span>Café corner</span></div>
  </div>
</section>
<section class="band yellow">
  <h2>We offer many unforgettable experiences</h2>
  <div class="cards3">
    <?php foreach ($feat as $f): ?>
    <article class="card <?= $f[3] ?>"><h3><?= e($f[0]) ?></h3><p><?= e($f[1]) ?></p><b>$<?= e($f[2]) ?></b></article>
    <?php endforeach; ?>
  </div>
</section>
<section class="wrap split">
  <div class="shapes" aria-hidden="true"><i class="s1"></i><i class="s2"></i><i class="s3"></i><i class="s4"></i></div>
  <div><h2>No talent needed</h2><p>Our teachers guide you step by step. You choose the colours, we handle the mess. Every guest leaves with something made by their own hands.</p>
  <ul class="ticks"><li>All materials included</li><li>Groups of up to 15 people</li><li>Birthday and team events on request</li></ul></div>
</section>
<section class="band pink">
  <h2>Questions</h2>
  <div class="faq">
    <details><summary>Do I need experience?</summary><p>No. All workshops marked "All levels" or "Beginner" start from zero.</p></details>
    <details><summary>Can I take my work home?</summary><p>Paintings go home the same day. Ceramics are fired and ready for pickup in two weeks.</p></details>
    <details><summary>Is there an age limit?</summary><p>Kids from 6 can join the Saturday sessions. Younger children come with an adult.</p></details>
    <details><summary>How do I book?</summary><p>Use the <a href="register.php">booking form</a>. We confirm by email.</p></details>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
