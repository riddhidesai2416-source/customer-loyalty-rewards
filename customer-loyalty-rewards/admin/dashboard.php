<?php require_once __DIR__.'/../includes/auth.php';require_admin();$pdo=db();$stats=[
'Customers'=>$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
'Products'=>$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
'QR codes'=>$pdo->query("SELECT COUNT(*) FROM qr_codes")->fetchColumn(),
'Redeemed QR'=>$pdo->query("SELECT COUNT(*) FROM qr_codes WHERE status='redeemed'")->fetchColumn(),
'Points issued'=>$pdo->query("SELECT COALESCE(SUM(points),0) FROM points_transactions WHERE points>0")->fetchColumn(),
'Active rewards'=>$pdo->query("SELECT COUNT(*) FROM rewards WHERE status='active'")->fetchColumn(),
'Suspicious logs'=>$pdo->query("SELECT COUNT(*) FROM fraud_logs")->fetchColumn()
];layout_header('Admin dashboard');?>
<h2>Admin dashboard</h2><p class="text-secondary">Manage the loyalty programme.</p><div class="row g-3 mb-4"><?php foreach($stats as $k=>$v):?><div class="col-6 col-lg-3"><div class="card p-3"><div class="text-secondary small"><?=e($k)?></div><div class="stat"><?=number_format((int)$v)?></div></div></div><?php endforeach;?></div>
<div class="row g-3"><?php foreach(['customers.php'=>'Customers','products.php'=>'Products & QR','rewards.php'=>'Rewards','redemptions.php'=>'Redemptions','fraud-monitoring.php'=>'Fraud monitoring','reports.php'=>'Reports','settings.php'=>'Settings'] as $url=>$label):?><div class="col-md-4"><a class="card p-4 d-block text-decoration-none" href="<?=BASE_URL?>/admin/<?=e($url)?>"><h5 class="mb-0"><?=e($label)?> →</h5></a></div><?php endforeach;?></div><?php layout_footer();?>
