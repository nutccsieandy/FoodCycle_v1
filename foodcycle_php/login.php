<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=trim($_POST['username']??''); $password=trim($_POST['password']??'');
  $stmt=$pdo->prepare('SELECT * FROM users WHERE username=? AND status="active"'); $stmt->execute([$username]); $u=$stmt->fetch();
  if($u && $password === $u['password']){
    $_SESSION['user']=['id'=>$u['id'],'username'=>$u['username'],'name'=>$u['name'],'role'=>$u['role']];
    header('Location: '.role_home($u['role'])); exit;
  } else $error='帳號或密碼錯誤';
}
include __DIR__.'/includes/header.php';
?>
<div class="login-box card p-4 mt-4">
  <h3 class="fw-bold mb-3">登入 FoodCycle</h3>
  <?php if($error): ?><div class="alert alert-danger"><?=h($error)?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">帳號</label><input class="form-control" name="username" required></div>
    <div class="mb-3"><label class="form-label">密碼</label><input type="password" class="form-control" name="password" required></div>
    <button class="btn btn-success w-100">登入</button>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
