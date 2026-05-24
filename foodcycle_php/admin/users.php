<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_role('admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($userId <= 0 || !in_array($action, ['active', 'inactive'], true)) {
        $error = '操作資料不正確。';
    } elseif ($userId === (int)user()['id'] && $action === 'inactive') {
        $error = '不能停權目前登入中的管理員帳號。';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute([$action, $userId]);
        $message = $action === 'inactive' ? '使用者已停權。' : '使用者已啟用。';
    }
}

$users = $pdo->query('SELECT * FROM users ORDER BY FIELD(role, "admin", "store", "charity", "volunteer"), id')->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="fw-bold mb-1">使用者管理</h2>
    <div class="text-muted">管理平台帳號狀態，可針對違規店家、公益單位或志工進行停權。</div>
  </div>
</div>

<?php if($message): ?><div class="alert alert-success"><?=h($message)?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?=h($error)?></div><?php endif; ?>

<div class="card p-3 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>帳號</th>
          <th>名稱</th>
          <th>角色</th>
          <th>狀態</th>
          <th class="text-end">操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
        <tr>
          <td><?=$u['id']?></td>
          <td><?=h($u['username'])?></td>
          <td><?=h($u['name'])?></td>
          <td><span class="badge text-bg-secondary"><?=h($u['role'])?></span></td>
          <td>
            <?php if($u['status'] === 'active'): ?>
              <span class="badge text-bg-success">啟用中</span>
            <?php else: ?>
              <span class="badge text-bg-danger">已停權</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <?php if($u['status'] === 'active'): ?>
              <form method="post" class="d-inline" onsubmit="return confirm('確定要停權此使用者嗎？停權後將無法登入。');">
                <input type="hidden" name="user_id" value="<?=$u['id']?>">
                <input type="hidden" name="action" value="inactive">
                <button class="btn btn-outline-danger btn-sm" <?=$u['id']==user()['id']?'disabled':''?>>停權</button>
              </form>
            <?php else: ?>
              <form method="post" class="d-inline">
                <input type="hidden" name="user_id" value="<?=$u['id']?>">
                <input type="hidden" name="action" value="active">
                <button class="btn btn-outline-success btn-sm">啟用</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
