<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_role('store');

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';
$status = $action === 'restore' ? 'available' : ($action === 'cancel' ? 'cancelled' : null);
if(!$status){ header('Location: dashboard.php?msg=操作不正確'); exit; }

// 已完成的食品不可重新開放；reserved 下架會同步取消 pending 申請，避免前台繼續媒合。
$stmt = $pdo->prepare('SELECT status FROM food_items WHERE id=? AND store_id=?');
$stmt->execute([$id, user()['id']]);
$food = $stmt->fetch();
if(!$food){ header('Location: dashboard.php?msg=找不到資料或無權限操作'); exit; }
if($food['status'] === 'completed'){ header('Location: dashboard.php?msg=已完成項目不可下架或重啟'); exit; }

$pdo->beginTransaction();
$pdo->prepare('UPDATE food_items SET status=? WHERE id=? AND store_id=?')->execute([$status, $id, user()['id']]);
if($status === 'cancelled'){
  $pdo->prepare("UPDATE match_requests SET status='cancelled' WHERE food_id=? AND status='pending'")->execute([$id]);
}
$pdo->commit();
header('Location: dashboard.php?msg='.urlencode($status==='available'?'已重新上架':'已下架食品'));
exit;
