<?php
require_once __DIR__.'/../includes/auth.php';if(current_user()['role']!=='customer'){http_response_code(403);exit('Access denied');}
$message='';$kind='info';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$token=trim($_POST['token']??'');$uid=current_user()['id'];
if(strlen($token)<20||strlen($token)>200){$message='Invalid QR code format.';$kind='danger';log_fraud($uid,hash('sha256',$token),'Malformed QR submission');}
else{$hash=hash('sha256',$token);try{$pdo=db();$pdo->beginTransaction();$q=$pdo->prepare("SELECT q.id,q.status,q.expires_at,q.product_id,p.name,p.points FROM qr_codes q JOIN products p ON p.id=q.product_id WHERE q.token_hash=? FOR UPDATE");$q->execute([$hash]);$qr=$q->fetch();
if(!$qr){$pdo->rollBack();log_fraud($uid,$hash,'Unknown QR token');$message='This QR code is not recognised.';$kind='danger';}
elseif($qr['status']!=='unused'){$pdo->rollBack();log_fraud($uid,$hash,'QR code already used or disabled');$message='This QR code has already been used or is disabled.';$kind='warning';}
elseif($qr['expires_at']&&strtotime($qr['expires_at'])<time()){$pdo->prepare("UPDATE qr_codes SET status='expired' WHERE id=?")->execute([$qr['id']]);$pdo->commit();$message='This QR code has expired.';$kind='warning';}
else{$pdo->prepare("UPDATE qr_codes SET status='redeemed',redeemed_by=?,redeemed_at=NOW() WHERE id=? AND status='unused'")->execute([$uid,$qr['id']]);$pdo->prepare("INSERT INTO points_transactions(user_id,product_id,qr_code_id,points,transaction_type,reference_code) VALUES(?,?,?,?,'earned',?)")->execute([$uid,$qr['product_id'],$qr['id'],$qr['points'],'QR-'.$qr['id']]);$pdo->commit();$message='Success! '.(int)$qr['points'].' points added for '. $qr['name'].'.';$kind='success';}
}catch(Throwable $e){if(db()->inTransaction())db()->rollBack();$message='Server error while verifying the code. Please try again.';$kind='danger';}}
}
layout_header('Scan QR');?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card p-4"><h2>Scan product QR</h2><p class="text-secondary">Allow camera access or enter the code printed on your product.</p><?php if($message):?><div class="alert alert-<?=e($kind)?>"><?=e($message)?></div><?php endif;?>
<div id="reader" class="mb-3"></div><button class="btn btn-outline-light mb-3" id="startScan" type="button">Start camera scanner</button>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">QR token</label><input class="form-control mb-3" id="token" name="token" placeholder="Paste or scan QR token" required><button class="btn btn-primary w-100">Verify & claim points</button></form></div></div></div>
<script src="https://unpkg.com/html5-qrcode"></script><script>
let scanner;document.getElementById('startScan').addEventListener('click',async()=>{try{scanner=new Html5Qrcode("reader");await scanner.start({facingMode:"environment"},{fps:10,qrbox:230},async text=>{document.getElementById('token').value=text;await scanner.stop();});}catch(e){alert('Camera could not start. Use manual entry or check camera permission.');}});
</script><?php layout_footer();?>
