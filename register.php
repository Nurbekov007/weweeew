<?php $title='Book a seat'; $page='register'; require_once 'includes/db.php';
$err=[]; $ok=false; $v=['name'=>'','email'=>'','phone'=>'','age'=>'18+','session'=>(int)($_GET['s']??0),'n'=>1,'comment'=>''];
$pdo=db(); $sessions=[];
if ($pdo) $sessions=$pdo->query("SELECT s.id,s.starts_at,s.seats_left,w.title FROM sessions s JOIN workshops w ON w.id=s.workshop_id WHERE s.starts_at>NOW() AND s.seats_left>0 ORDER BY s.starts_at")->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $v=['name'=>trim($_POST['name']??''),'email'=>trim($_POST['email']??''),'phone'=>trim($_POST['phone']??''),'age'=>$_POST['age']??'18+',
      'session'=>(int)($_POST['session']??0),'n'=>(int)($_POST['n']??1),'comment'=>trim($_POST['comment']??'')];
  if (!csrf_ok()) $err[]='Session expired. Please reload the page.';
  if (mb_strlen($v['name'])<2||mb_strlen($v['name'])>100) $err['name']='Enter your full name (2 to 100 characters).';
  if (!filter_var($v['email'],FILTER_VALIDATE_EMAIL)) $err['email']='Enter a valid email, for example anna@mail.com.';
  if ($v['phone']!=='' && !preg_match('/^\+?[0-9 ()-]{7,20}$/',$v['phone'])) $err['phone']='Use digits, spaces and + only.';
  if (!in_array($v['age'],['Under 12','12-17','18+'],true)) $err['age']='Choose an age group.';
  if ($v['n']<1||$v['n']>8) $err['n']='You can book 1 to 8 seats.';
  if ($v['session']<1) $err['session']='Choose a date.';
  if (empty($_POST['agree'])) $err['agree']='Please accept the studio rules.';
  if (!$pdo) $err[]='The database is not connected yet. Check includes/db.php.';
  if (!$err) {
    try {
      $pdo->beginTransaction();
      $s=$pdo->prepare("SELECT seats_left FROM sessions WHERE id=? FOR UPDATE"); $s->execute([$v['session']]); $left=$s->fetchColumn();
      if ($left===false) $err['session']='This date does not exist.';
      elseif ($left<$v['n']) $err['n']="Only $left seats left on this date.";
      else {
        $pdo->prepare("INSERT INTO guests(full_name,email,phone,age_group) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name),phone=VALUES(phone),age_group=VALUES(age_group),id=LAST_INSERT_ID(id)")
            ->execute([$v['name'],$v['email'],$v['phone']?:null,$v['age']]);
        $gid=$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO registrations(guest_id,session_id,participants,comment) VALUES(?,?,?,?)")->execute([$gid,$v['session'],$v['n'],$v['comment']?:null]);
        $pdo->prepare("UPDATE sessions SET seats_left=seats_left-? WHERE id=?")->execute([$v['n'],$v['session']]);
        $pdo->commit(); $ok=true;
      }
      if ($err && $pdo->inTransaction()) $pdo->rollBack();
    } catch (Throwable $x) { if ($pdo->inTransaction()) $pdo->rollBack(); $err[]='Something went wrong. Please try again.'; }
  }
}
require 'includes/header.php'; ?>
<section class="wrap narrow">
  <h1 class="h-page">Book your seat</h1>
  <?php if ($ok): ?>
    <div class="note good" role="status"><h2>You are in, <?= e($v['name']) ?>!</h2><p>We saved your booking and will confirm it at <?= e($v['email']) ?>.</p><a class="btn" href="workshops.php">Back to workshops</a></div>
  <?php else: ?>
    <?php if ($err): ?><div class="note bad" role="alert"><b>Please fix <?= count($err) ?> thing(s) below.</b></div><?php endif; ?>
    <form method="post" id="regForm" novalidate>
      <input type="hidden" name="t" value="<?= csrf() ?>">
      <label>Full name<input name="name" required minlength="2" maxlength="100" autocomplete="name" value="<?= e($v['name']) ?>"><em class="err"><?= e($err['name']??'') ?></em></label>
      <label>Email<input type="email" name="email" required autocomplete="email" value="<?= e($v['email']) ?>"><em class="err"><?= e($err['email']??'') ?></em></label>
      <label>Phone (optional)<input type="tel" name="phone" autocomplete="tel" value="<?= e($v['phone']) ?>"><em class="err"><?= e($err['phone']??'') ?></em></label>
      <label>Workshop date
        <select name="session" required><option value="">Choose a workshop and date</option>
        <?php foreach ($sessions as $s): ?><option value="<?= $s['id'] ?>" <?= $v['session']==$s['id']?'selected':'' ?>><?= e($s['title']) ?>, <?= e(date('j M, H:i',strtotime($s['starts_at']))) ?> (<?= $s['seats_left'] ?> seats)</option><?php endforeach; ?>
        </select><em class="err"><?= e($err['session']??'') ?></em></label>
      <fieldset><legend>Age group</legend>
        <?php foreach (['Under 12','12-17','18+'] as $a): ?><label class="inline"><input type="radio" name="age" value="<?= $a ?>" <?= $v['age']===$a?'checked':'' ?>> <?= $a ?></label><?php endforeach; ?>
        <em class="err"><?= e($err['age']??'') ?></em></fieldset>
      <label>Seats<input type="number" name="n" min="1" max="8" value="<?= (int)$v['n'] ?>"><em class="err"><?= e($err['n']??'') ?></em></label>
      <label>Comment (optional)<textarea name="comment" rows="3" maxlength="500"><?= e($v['comment']) ?></textarea></label>
      <label class="inline"><input type="checkbox" name="agree" required> I agree to the studio rules and cancellation policy.</label><em class="err"><?= e($err['agree']??'') ?></em>
      <button class="btn" type="submit">Book my seat</button>
    </form>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
