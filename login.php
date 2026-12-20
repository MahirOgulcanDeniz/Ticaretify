<?php
session_start();
require_once 'server/connection.php';

if(isset($_SESSION['logged_in'])){
  header('location: account.php');
  exit;
}

if(isset($_POST['login_btn'])){

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $verified = $user && password_verify($password, $user['user_password']);

        // Bcrypt'ten önce açılmış hesaplar: eski MD5 özeti doğruysa ilk girişte bcrypt'e çevir
        if($user && !$verified && strlen($user['user_password']) === 32 && hash_equals($user['user_password'], md5($password))){
            $stmt = $conn->prepare("UPDATE users SET user_password = ? WHERE user_id = ?");
            $stmt->execute([password_hash($password, PASSWORD_BCRYPT), $user['user_id']]);
            $verified = true;
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        header('location: login.php?error=Birseyler ters gitti');
        exit();
    }

    if(!$verified){
        header('location: login.php?error=Hesabiniz Dogrulanamadı');
        exit();
    }

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['user_name'];
    $_SESSION['user_email'] = $user['user_email'];
    $_SESSION['logged_in'] = true;

    header('location: account.php?login_success=Hesabiniza Giris Yapıldı');
    exit();
}
?>

<?php include('layouts/header.php'); ?>

 <!--Login-->
 <section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
      <h2 class="form-weight-bold">Hesap Girişi</h2>
    </div>
    <div class="mx-auto container">
        <form id="login-form" method="POST" action="login.php">
          <p style="color: red" class="text-center"><?php if(isset($_GET['error'])){echo e($_GET['error']);}?></p>
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id="login-email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Sifre" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Giriş">
            </div>
            <div class="form-group">
                <a id="register-url" href="register.php" class="btn">Hesabınız yok mu ? Kayıt olun</a>
            </div>
        </form>
    </div>
 </section>

 <?php include('layouts/footer.php');?>