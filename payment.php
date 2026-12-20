<?php
session_start();
require_once 'server/connection.php';
require_once 'server/orders.php';

if(!isset($_SESSION['logged_in'])){
    header('location: login.php');
    exit;
}

// sipariş verildikten sonra GET, sipariş detayından POST ile gelir
$order_id = (int) ($_POST['order_id'] ?? $_GET['order_id'] ?? 0);
$order_items = getOrderWithItems($conn, $order_id, $_SESSION['user_id']);

if(!$order_items){
    header('location: account.php?error=Siparis detayi bulunamadi');
    exit;
}

$order = $order_items[0];
?>

<?php include('layouts/header.php'); ?>

<!-- Payment -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Ödeme Noktası</h2>
        <hr>
    </div>
    <div class="mx-auto container text-center">
        <?php if($order['order_status'] == "ödenmedi") { ?>
            <?php foreach($order_items as $row) { ?>
                <p><?php echo e($row['product_name']); ?> x <?php echo e($row['product_quantity']); ?> - <?php echo e($row['product_price']); ?> TL</p>
            <?php } ?>
            <p>Toplam Ödenecek Tutar: <?php echo e($order['order_cost']); ?> TL</p>
            <form action="pay.php" method="GET">
                <input type="hidden" name="order_id" value="<?php echo e($order_id); ?>">
                <input class="btn btn-primary" style="color: white; background-color: #fb774b; border:none;" type="submit" value="Şimdi Ödeyin">
            </form>
        <?php } else { ?>
            <p>Bu sipariş zaten ödendi</p>
        <?php } ?>
    </div>
</section>

<?php include('layouts/footer.php'); ?>
