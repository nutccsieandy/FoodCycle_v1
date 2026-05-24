<?php require_once __DIR__.'/config/db.php'; require_once __DIR__.'/includes/auth.php';
$stats=[];
$stats['foods']=$pdo->query('SELECT COUNT(*) c FROM food_items')->fetch()['c'];
$stats['completed']=$pdo->query("SELECT COUNT(*) c FROM food_items WHERE status='completed'")->fetch()['c'];
$stats['kg']=$pdo->query("SELECT COALESCE(SUM(weight_kg),0) kg FROM food_items WHERE status IN ('reserved','completed')")->fetch()['kg'];
$stats['co2']=round($stats['kg']*2.5,2);
include __DIR__.'/includes/header.php'; ?>
<section class="hero mb-4">
  <div class="row align-items-center g-4"><div class="col-lg-8"><h1 class="display-5 fw-bold">食續未來 FoodCycle</h1><p class="lead">把即期食品從浪費轉為公益資源，串接店家、公益單位與志工配送，形成 ESG 社會價值循環。</p><a class="btn btn-light btn-lg" href="foods.php">查看可申請食品</a></div><div class="col-lg-4"><div class="card text-dark p-4"><div class="fw-bold">平台減碳估算</div><div class="kpi-number text-success"><?=$stats['co2']?> kg</div><div class="small text-muted">以每公斤食物浪費約 2.5kg CO₂e 估算</div></div></div></div>
</section>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat p-3"><div class="text-muted">食品上架</div><div class="kpi-number"><?=$stats['foods']?></div></div></div>
  <div class="col-md-3"><div class="card stat p-3"><div class="text-muted">完成媒合</div><div class="kpi-number"><?=$stats['completed']?></div></div></div>
  <div class="col-md-3"><div class="card stat p-3"><div class="text-muted">救援重量</div><div class="kpi-number"><?=$stats['kg']?>kg</div></div></div>
  <div class="col-md-3"><div class="card stat p-3"><div class="text-muted">ESG價值</div><div class="kpi-number">E+S</div></div></div>
</div>
<div class="card p-4"><h4 class="fw-bold">系統特色</h4><div class="row g-3"><div class="col-md-4"><span class="badge badge-soft mb-2">媒合流程</span><p>店家上架、公益申請、店家核准、志工配送。</p></div><div class="col-md-4"><span class="badge badge-soft mb-2">ESG統計</span><p>統計救援食品重量、媒合次數與減碳估算。</p></div><div class="col-md-4"><span class="badge badge-soft mb-2">多角色後台</span><p>管理員、店家、公益單位、志工各自操作。</p></div></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
