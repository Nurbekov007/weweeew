<?php $title='Contact'; $page='contact'; require_once 'includes/db.php';
$err=[]; $ok=false; $v=['name'=>'','email'=>'','subject'=>'','message'=>''];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  foreach ($v as $k=>$_) $v[$k]=trim($_POST[$k]??'');
  if (!csrf_ok()) $err[]='Session expired. Please reload the page.';
  if (mb_strlen($v['name'])<2) $err['name']='Enter your name.';
  if (!filter_var($v['email'],FILTER_VALIDATE_EMAIL)) $err['email']='Enter a valid email.';
  if (mb_strlen($v['subject'])<3) $err['subject']='Add a short subject.';
  if (mb_strlen($v['message'])<10) $err['message']='Write at least 10 characters.';
  if (!$err) { $pdo=db();
    if (!$pdo) $err[]='The database is not connected yet. Check includes/db.php.';
    else { $pdo->prepare("INSERT INTO feedback_messages(name,email,subject,message) VALUES(?,?,?,?)")->execute(array_values($v)); $ok=true; } } }
require 'includes/header.php'; ?>
<section class="wrap split">
  <div><h1 class="h-page">Say hello</h1>
  <p>Questions about a workshop, a birthday party or a gift voucher? Write to us and we reply within one working day.</p>
  <p><b>Studio</b><br>12 Abay Avenue, Almaty<br>Daily 10:00 to 21:00<br>hello@paintiteasy.example<br>+7 700 000 00 00</p></div>
  <div>
  <?php if ($ok): ?><div class="note good" role="status"><h2>Message sent</h2><p>Thank you, <?= e($v['name']) ?>. We will reply by email.</p></div>
  <?php else: ?>
  <?php if ($err): ?><div class="note bad" role="alert"><b>Please fix the fields below.</b></div><?php endif; ?>
  <form method="post" id="contactForm" novalidate>
    <input type="hidden" name="t" value="<?= csrf() ?>">
    <label>Your name<input name="name" required value="<?= e($v['name']) ?>"><em class="err"><?= e($err['name']??'') ?></em></label>
    <label>Email<input type="email" name="email" required value="<?= e($v['email']) ?>"><em class="err"><?= e($err['email']??'') ?></em></label>
    <label>Subject<input name="subject" required value="<?= e($v['subject']) ?>"><em class="err"><?= e($err['subject']??'') ?></em></label>
    <label>Message<textarea name="message" rows="5" required minlength="10"><?= e($v['message']) ?></textarea><em class="err"><?= e($err['message']??'') ?></em></label>
    <button class="btn" type="submit">Send message</button>
  </form><?php endif; ?></div>
</section>
<?php require 'includes/footer.php'; ?>
