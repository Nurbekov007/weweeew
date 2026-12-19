<?php $title='Workshops'; $page='workshops'; require 'includes/header.php';
$rows=[]; $pdo=db();
if ($pdo) {
  $rows=$pdo->query("SELECT w.id,w.title,w.description,w.price,w.duration_min,w.level,c.name cat,
    (SELECT MIN(starts_at) FROM sessions s WHERE s.workshop_id=w.id AND s.starts_at>NOW()) next_date
    FROM workshops w JOIN categories c ON c.id=w.category_id ORDER BY w.id")->fetchAll();
}
if (!$rows) { // demo data shown when the database is not connected
  $rows=[
   ['id'=>1,'title'=>'Paint your pet','description'=>'Paint a portrait of your pet on canvas.','price'=>45,'duration_min'=>150,'level'=>'All levels','cat'=>'Painting','next_date'=>'2027-01-10 15:00'],
   ['id'=>2,'title'=>'Neon night painting','description'=>'Paint a glowing flamingo under UV light.','price'=>39,'duration_min'=>120,'level'=>'Beginner','cat'=>'Painting','next_date'=>'2027-01-15 19:00'],
   ['id'=>3,'title'=>'Make your own plant pot','description'=>'Hand-build and glaze a speckled pot.','price'=>55,'duration_min'=>180,'level'=>'All levels','cat'=>'Ceramics','next_date'=>'2027-01-17 11:00'],
   ['id'=>4,'title'=>'Pasta bowls on the wheel','description'=>'Four weekly sessions on the potter\'s wheel.','price'=>120,'duration_min'=>150,'level'=>'Intermediate','cat'=>'Ceramics','next_date'=>'2027-01-20 18:00'],
   ['id'=>5,'title'=>'Tote bag and mug painting','description'=>'Decorate a bag and a mug.','price'=>32,'duration_min'=>90,'level'=>'Beginner','cat'=>'Crafts','next_date'=>'2027-01-24 14:00'],
   ['id'=>6,'title'=>'Little artists Saturday','description'=>'Creative play for ages 6 to 11.','price'=>25,'duration_min'=>90,'level'=>'All levels','cat'=>'Kids','next_date'=>'2027-01-25 11:00']];
}
$cols=['Painting'=>'c-pink','Ceramics'=>'c-lilac','Crafts'=>'c-yellow','Kids'=>'c-teal']; ?>
<section class="wrap">
  <h1 class="h-page">Workshops &amp; courses</h1>
  <p class="lead">Pick a category, then book a date that suits you.</p>
  <div class="filters" role="group" aria-label="Filter by category">
    <button class="chip on" data-f="all">All</button>
    <?php foreach (array_keys($cols) as $c): ?><button class="chip" data-f="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
  </div>
  <div class="grid">
    <?php foreach ($rows as $r): ?>
    <article class="ws <?= $cols[$r['cat']] ?? 'c-pink' ?>" data-cat="<?= e($r['cat']) ?>">
      <span class="tag"><?= e($r['cat']) ?></span>
      <h3><?= e($r['title']) ?></h3>
      <p><?= e($r['description']) ?></p>
      <dl><div><dt>Price</dt><dd>$<?= number_format($r['price'],2) ?></dd></div>
          <div><dt>Time</dt><dd><?= (int)$r['duration_min'] ?> min</dd></div>
          <div><dt>Level</dt><dd><?= e($r['level']) ?></dd></div>
          <div><dt>Next date</dt><dd><?= $r['next_date']? e(date('j M Y, H:i', strtotime($r['next_date']))) : 'Soon' ?></dd></div></dl>
      <a class="btn small" href="register.php?w=<?= (int)$r['id'] ?>">Book this</a>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
