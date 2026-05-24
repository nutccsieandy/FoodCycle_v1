<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_role('store');

$id = user()['id'];
$foodsStmt = $pdo->prepare('SELECT f.*, c.name category,
  (SELECT COUNT(*) FROM match_requests mr WHERE mr.food_id = f.id) AS request_count
  FROM food_items f
  JOIN food_categories c ON f.category_id = c.id
  WHERE f.store_id = ?
  ORDER BY f.created_at DESC');
$foodsStmt->execute([$id]);
$foods = $foodsStmt->fetchAll();

$msg = $_GET['msg'] ?? '';
include __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="fw-bold mb-1">店家後台</h2>
    <div class="text-muted small">管理已上架食品，可修改資料、下架或刪除尚未被申請的項目。</div>
  </div>
  <a class="btn btn-success" href="create_food.php">上架食品</a>
</div>

<?php if($msg): ?>
  <div class="alert alert-success"><?=h($msg)?></div>
<?php endif; ?>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>食品</th>
          <th>類別</th>
          <th>數量</th>
          <th>重量</th>
          <th>狀態</th>
          <th>申請數</th>
          <th>期限</th>
          <th class="text-end">操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($foods as $f): ?>
        <tr>
          <td class="fw-semibold"><?=h($f['title'])?></td>
          <td><?=h($f['category'])?></td>
          <td><?=h($f['quantity'])?></td>
          <td><?=h($f['weight_kg'])?> kg</td>
          <td>
            <?php
              $badge = ['available'=>'success','reserved'=>'warning','completed'=>'primary','cancelled'=>'secondary'][$f['status']] ?? 'light';
            ?>
            <span class="badge text-bg-<?=$badge?>"><?=h($f['status'])?></span>
          </td>
          <td><?=h($f['request_count'])?></td>
          <td><?=h($f['expire_at'])?></td>
          <td class="text-end">
            <div class="btn-group btn-group-sm">
              <a class="btn btn-outline-primary" href="edit_food.php?id=<?=$f['id']?>">修改</a>
              <?php if($f['status'] !== 'cancelled' && $f['status'] !== 'completed'): ?>
                <a class="btn btn-outline-warning" href="toggle_food.php?id=<?=$f['id']?>&action=cancel" onclick="return confirm('確定要下架這筆食品嗎？');">下架</a>
              <?php elseif($f['status'] === 'cancelled'): ?>
                <a class="btn btn-outline-success" href="toggle_food.php?id=<?=$f['id']?>&action=restore">重新上架</a>
              <?php endif; ?>
              <?php if((int)$f['request_count'] === 0): ?>
                <a class="btn btn-outline-danger" href="delete_food.php?id=<?=$f['id']?>" onclick="return confirm('確定永久刪除？此動作無法復原。');">刪除</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$foods): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">目前尚未上架食品。</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3"><a class="btn btn-outline-success" href="requests.php">查看公益申請</a></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
