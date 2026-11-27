<?php
require_once __DIR__.'/../includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$mobile=trim($_POST['mobile']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm']??'';
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+\-\s]{10,16}$/',$mobile)||strlen($pass)<8||$pass!==$confirm)$error='Enter valid details. Password must be 8+ characters and both passwords must match.';
else{try{$q=db()->prepare("INSERT INTO users(name,email,mobile,password_hash) VALUES(?,?,?,?)");$q->execute([$name,$email,$mobile,password_hash($pass,PASSWORD_DEFAULT)]);redirect('/auth/login.php?registered=1');}catch(PDOException $ex){$error='Email or mobile number is already registered.';}}}
layout_header('Register'); ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card p-4"><h2>Create account</h2><p class="text-secondary">Join the rewards programme.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label class="form-label">Full name</label><input class="form-control mb-3" name="name" required>
<label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required>
<label class="form-label">Mobile</label><input class="form-control mb-3" name="mobile" required>
<label class="form-label">Password (minimum 8 characters)</label><input class="form-control mb-3" type="password" name="password" required minlength="8">
<label class="form-label">Confirm password</label><input class="form-control mb-3" type="password" name="confirm" required>
<button class="btn btn-primary w-100">Register</button></form></div></div></div><?php layout_footer(); ?>
