<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_role('store');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM food_items WHERE id = ? AND store_id = ?');
$stmt->execute([$id, user()['id']]);
$food = $stmt->fetch();
if(!$food){ header('Location: dashboard.php?msg=找不到資料或無權限修改'); exit; }

$cats = $pdo->query('SELECT * FROM food_categories ORDER BY id')->fetchAll();
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $quantity = (int)($_POST['quantity'] ?? 1);
  $weight_kg = (float)($_POST['weight_kg'] ?? 0);
  $expire_at = $_POST['expire_at'] ?? '';
  $pickup_start = $_POST['pickup_start'] ?? '';
  $pickup_end = $_POST['pickup_end'] ?? '';
  $address = trim($_POST['address'] ?? '');
  $status = $_POST['status'] ?? $food['status'];
  $allowedStatus = ['available','cancelled'];

  if($title === '') $errors[] = '食品名稱不可空白';
  if($quantity < 1) $errors[] = '數量至少為 1';
  if($weight_kg <= 0) $errors[] = '重量需大於 0';
  if($address === '') $errors[] = '地址不可空白';
  if(!in_array($status, $allowedStatus, true) && in_array($food['status'], ['reserved','completed'], true)) $status = $food['status'];
  if(!in_array($status, ['available','reserved','completed','cancelled'], true)) $status = 'available';

  if(!$errors){
    $update = $pdo->prepare('UPDATE food_items SET category_id=?, title=?, description=?, quantity=?, weight_kg=?, expire_at=?, pickup_start=?, pickup_end=?, address=?, storage_note=?, allergen_note=?, status=? WHERE id=? AND store_id=?');
    $update->execute([
      $category_id,
      $title,
      trim($_POST['description'] ?? ''),
      $quantity,
      $weight_kg,
      $expire_at,
      $pickup_start,
      $pickup_end,
      $address,
      trim($_POST['storage_note'] ?? ''),
      trim($_POST['allergen_note'] ?? ''),
      $status,
      $id,
      user()['id']
    ]);
    header('Location: dashboard.php?msg=食品資料已更新'); exit;
  }
}

function dt_local($value){ return $value ? date('Y-m-d\TH:i', strtotime($value)) : ''; }
include __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">修改食品</h2>
  <a class="btn btn-outline-secondary" href="dashboard.php">返回列表</a>
</div>
<?php if($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e): ?><li><?=h($e)?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" class="card p-4">
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">食品名稱</label><input name="title" class="form-control" required value="<?=h($food['title'])?>"></div>
    <div class="col-md-6"><label class="form-label">類別</label><select name="category_id" class="form-select"><?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=$food['category_id']==$c['id']?'selected':''?>><?=h($c['name'])?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">數量</label><input type="number" name="quantity" class="form-control" min="1" value="<?=h($food['quantity'])?>"></div>
    <div class="col-md-4"><label class="form-label">重量 kg</label><input type="number" step="0.01" name="weight_kg" class="form-control" min="0.01" value="<?=h($food['weight_kg'])?>"></div>
    <div class="col-md-4"><label class="form-label">狀態</label>
      <select name="status" class="form-select" <?=in_array($food['status'], ['reserved','completed'], true)?'disabled':''?>>
        <option value="available" <?=$food['status']==='available'?'selected':''?>>available 可申請</option>
        <option value="cancelled" <?=$food['status']==='cancelled'?'selected':''?>>cancelled 已下架</option>
        <?php if(in_array($food['status'], ['reserved','completed'], true)): ?><option selected><?=h($food['status'])?></option><?php endif; ?>
      </select>
      <?php if(in_array($food['status'], ['reserved','completed'], true)): ?><input type="hidden" name="status" value="<?=h($food['status'])?>"><div class="form-text">已媒合或完成的食品不建議直接改回可申請。</div><?php endif; ?>
    </div>
    <div class="col-md-4"><label class="form-label">保存期限</label><input type="datetime-local" name="expire_at" class="form-control" required value="<?=h(dt_local($food['expire_at']))?>"></div>
    <div class="col-md-4"><label class="form-label">領取開始</label><input type="datetime-local" name="pickup_start" class="form-control" required value="<?=h(dt_local($food['pickup_start']))?>"></div>
    <div class="col-md-4"><label class="form-label">領取結束</label><input type="datetime-local" name="pickup_end" class="form-control" required value="<?=h(dt_local($food['pickup_end']))?>"></div>
    <div class="col-12"><label class="form-label">地址</label><input name="address" class="form-control" required value="<?=h($food['address'])?>"></div>
    <div class="col-md-6"><label class="form-label">保存說明</label><input name="storage_note" class="form-control" value="<?=h($food['storage_note'])?>"></div>
    <div class="col-md-6"><label class="form-label">過敏原</label><input name="allergen_note" class="form-control" value="<?=h($food['allergen_note'])?>"></div>
    <div class="col-12"><label class="form-label">描述</label><textarea name="description" class="form-control" rows="4"><?=h($food['description'])?></textarea></div>
  </div>
  <button class="btn btn-success mt-3">儲存修改</button>
</form>
<?php include __DIR__.'/../includes/footer.php'; ?>
