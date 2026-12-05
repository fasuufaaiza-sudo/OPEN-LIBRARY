<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()){if(current_user()['role']==='admin'){header('Location: admin/dashboard.php');exit;}header('Location: '.(!empty(current_user()['must_change_password'])?'student/change_password.php':'student/dashboard.php'));exit;}
$title='Student sign in';
if($_SERVER['REQUEST_METHOD']==='POST'){
    check_csrf();$studentId=trim($_POST['student_number']??'');
    $q=db()->prepare("SELECT * FROM users WHERE student_number=? AND role='student' AND is_active=1");$q->execute([$studentId]);$u=$q->fetch();
    if($u&&password_verify($_POST['password']??'',$u['password'])){
        session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>'student','must_change_password'=>(bool)$u['must_change_password']];
        header('Location: '.(!empty($u['must_change_password'])?'student/change_password.php':'student/dashboard.php'));exit;
    }
    flash('Student ID or password is incorrect.','error');header('Location: login.php');exit;
}
require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';
?>
<main class="auth-wrap"><form class="form-card" method="post"><div class="eyebrow">Student portal</div><h1>Student sign in</h1><p class="muted">Sign in with your Red Sea University Student ID.</p><input type="hidden" name="csrf" value="<?=e(csrf())?>"><div class="field"><label for="student_number">Student ID</label><input id="student_number" name="student_number" autocomplete="username" required></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><button class="button">Sign in to student portal</button><p class="muted" style="text-align:center;margin-top:18px">New student? <a class="inline-link" href="register.php">Register</a></p><p class="muted" style="font-size:12px;text-align:center"><a class="inline-link" href="forgot_password.php">Forgot your password?</a></p><p class="muted" style="font-size:12px;text-align:center">University staff? <a class="inline-link" href="admin/login.php">Administrator sign in</a></p></form></main><?php require __DIR__.'/includes/footer.php';?>
