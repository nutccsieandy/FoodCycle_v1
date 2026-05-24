<?php require_once __DIR__.'/../config/db.php'; require_once __DIR__.'/../includes/auth.php'; require_role('charity');
$food_id=(int)($_GET['id']??0);$stmt=$pdo->prepare("SELECT * FROM food_items WHERE id=? AND status='available'");$stmt->execute([$food_id]);$food=$stmt->fetch(); if(!$food){ die('食品不存在或已不可申請'); }
if($_SERVER['REQUEST_METHOD']==='POST'){ $pdo->prepare('INSERT INTO match_requests(food_id,charity_id,people_count,note) VALUES(?,?,?,?)')->execute([$food_id,user()['id'],$_POST['people_count'],$_POST['note']]); header('Location: dashboard.php'); exit; }
include __DIR__.'/../includes/header.php'; ?>
<h2 class="fw-bold mb-3">申請領取：<?=h($food['title'])?></h2><form method="post" class="card p-4"><div class="mb-3"><label class="form-label">預計受益人數</label><input type="number" name="people_count" class="form-control" value="10" required></div><div class="mb-3"><label class="form-label">申請說明</label><textarea name="note" class="form-control" placeholder="例如：提供給社區弱勢家庭晚餐"></textarea></div><button class="btn btn-success">送出申請</button></form>
<?php include __DIR__.'/../includes/footer.php'; ?>
