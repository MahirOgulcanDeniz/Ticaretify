<?php
session_start();
require_once 'server/connection.php';

// Eğer kullanıcı oturum açmamışsa, login.php'ye yönlendir
if(!isset($_SESSION['logged_in'])){
  header('location: login.php');
  exit;
}
if(isset($_GET['logout'])){
  if(isset($_SESSION['logged_in'])){
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_id']);
    header('location: login.php');
    exit;
  }
}


if(isset($_POST['change_password'])){
   
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];
  
  // sifreler uyusmuyorsa
  if($password !== $confirmPassword){
    header('location: account.php?error=Sifreler Uyusmuyor');
  

  //6 karakter
    }else if(strlen($password)< 6){
    header('location: account.php?error=Sifreniz En Az 6 Karakter Olmalı');

    //hata yoksa
    }else{
      
      try {
        $stmt = $conn->prepare("UPDATE users SET user_password = ? WHERE user_id = ?");
        $stmt->execute([password_hash($password, PASSWORD_BCRYPT), $_SESSION['user_id']]);
        header('location: account.php?message=Sifre Degistirme Basarili');
      } catch (PDOException $ex) {
        error_log($ex->getMessage());
        header('location: account.php?error=Sifre Degistirirken Bir Hata Oldu');
      }

    }
    exit;
}

//order getir
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<?php include('layouts/header.php'); ?>


 <!--Account-->
 <section class="my-5 py-5">
    <div class="row container mx-auto">
        <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
        <p class="text-center" style="color: green"><?php if(isset($_GET['register_success'])) {echo e($_GET['register_success']);} ?></p>
        <p class="text-center" style="color: green"><?php if(isset($_GET['login_success'])) {echo e($_GET['login_success']);} ?></p>
            <h3 class="font-weight-bold">Hesap Bilgileri</h3>
            <hr class="mx-auto">
            <div class="account-info">
                <p>İsim: <span><?php if(isset($_SESSION['user_name'])){ echo e($_SESSION['user_name']);} ?></span></p>
                <p>Email: <span><?php if(isset($_SESSION['user_email'])){ echo e($_SESSION['user_email']);} ?></span></p>
                <p><a href="favorites.php" id="orders-btn">İstek Listesi</a></p>
                <p><a href="#orders" id="orders-btn">Siparişlerim</a></p>
                <p><a href="account.php?logout=1" id="logout-btn">Çıkış</a></p> 
            </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
            <form id="account-form" method="POST" action="account.php">
               <p class="text-center" style="color: red"><?php if(isset($_GET['error'])) {echo e($_GET['error']);} ?></p>
               <p class="text-center" style="color: green"><?php if(isset($_GET['message'])) {echo e($_GET['message']);} ?></p>
                <h3>Şifre Değiştirme</h3>
                <hr class="mx-auto">
                <div class="form-group">
                    <label>Şifre</label>
                    <input type="password" class="form-control" id="account-password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label>Şifrenizi Doğrulayın</label>
                    <input type="password" class="form-control" id="account-password-confirm" name="confirmPassword" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="submit" value="Şifrenizi Değiştirin" name="change_password" class="btn" id="change-pass-btn">
                </div>
            </form>
        </div>
    </div>
 </section>

 <!--Orders-->
 <section id="orders" class="orders container my-5 py-3">
    <div class="container mt-2">
        <h2 class="font-weight-bold text-center">Siparişleriniz</h2>
        <hr class="mx-auto">
    </div>
    
    <table class="mt-5 pt-5">
        <tr>
            <th>Siparis id</th>
            <th>Tutar</th>
            <th>Sipariş Durumu</th>
            <th>Tarih</th>
            <th>Sipariş Detayları</th>
        </tr>
        <?php foreach($orders as $row){?>
        <tr>
            <td>
             <span><?php echo e($row['order_id']); ?></span>
            </td>
            <td>
             <span><?php echo e($row['order_cost']); ?></span>
            </td>
            <td>
             <span><?php echo e($row['order_status']); ?></span>
            </td>
            <td>
                <span><?php echo e($row['order_date']); ?></span>
            </td>
            <td>
               <form method="POST" action="order_details.php" >
                <input type="hidden" value="<?php echo e($row['order_id']);?>" name="order_id">
                <input class="btn order-details-btn" name="order_details_btn" type="submit" value="İncele">
               </form>
            </td>
        </tr>
        <?php } ?>
    </table>

 </section>

 <?php include('layouts/footer.php');?>