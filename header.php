<?php require_once __DIR__.'/db.php'; $page = $page ?? 'home'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Paint It Easy') ?> | Paint It Easy Creative Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bowlby+One&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <a class="logo" href="index.php" aria-label="Paint It Easy home">PIE<small>paint it easy</small></a>
  <button class="burger" aria-label="Open menu" aria-expanded="false">Menu</button>
  <nav class="nav" aria-label="Main">
    <?php foreach (['home'=>['index.php','Home'],'workshops'=>['workshops.php','Workshops'],'about'=>['about.php','About us'],'register'=>['register.php','Book a seat'],'contact'=>['contact.php','Contact']] as $k=>$l): ?>
      <a href="<?= $l[0] ?>" <?= $page===$k?'class="on" aria-current="page"':'' ?>><?= $l[1] ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<main id="main">
