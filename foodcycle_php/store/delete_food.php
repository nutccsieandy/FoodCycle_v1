<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_role('store');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT COUNT(*) FROM match_requests WHERE food_id=?');
$stmt->execute([$id]);
$count = (int)$stmt->fetchColumn();
if($count > 0){ header('Location: dashboard.php?msg=已有申請紀錄，為保留稽核紀錄請改用下架'); exit; }

$delete = $pdo->prepare('DELETE FROM food_items WHERE id=? AND store_id=?');
$delete->execute([$id, user()['id']]);
header('Location: dashboard.php?msg=食品資料已刪除');
exit;
