<?php
session_start();
require_once 'server/connection.php';
require_once 'server/orders.php';

if(!isset($_SESSION['logged_in'])){
    header('location: login.php');
    exit;
}

$order_id = (int) ($_POST['order_id'] ?? 0);
$order_details = getOrderWithItems($conn, $order_id, $_SESSION['user_id']);

if(!$order_details){
    header('location: account.php?error=Siparis detayi bulunamadi');
    exit;
}

$order_status = $order_details[0]['order_status'];
?>

<?php include('layouts/header.php'); ?>

<!-- Order Detay -->
<section id="orders" class="orders container my-5 py-3">
    <div class="container mt-5">
        <h2 class="font-weight-bold text-center">Sipariş Detayı</h2>
        <hr class="mx-auto">
    </div>

    <table class="mt-5 pt-5 mx-auto">
        <tr>
            <th>Ürün</th>
            <th>Fiyat</th>
            <th>Adet</th>
        </tr>
        <?php foreach($order_details as $row) { ?>
        <tr>
            <td>
                <div class="product-info">
                    <img src="assets/img/<?php echo e($row['product_image']); ?>">
                    <div>
                        <p class="mt-3"><?php echo e($row['product_name']); ?></p>
                        <small><?php echo e($row['product_category']); ?></small>
                    </div>
                </div>
            </td>
            <td>
                <span><?php echo e($row['product_price']); ?> TL</span>
            </td>
            <td>
                <span><?php echo e($row['product_quantity']); ?></span>
            </td>
        </tr>
        <?php } ?>
    </table>

    <?php if($order_status == "ödenmedi") { ?>
    <form style="float: right;" method="POST" action="payment.php">
        <input type="hidden" name="order_id" value="<?php echo e($order_id); ?>">
        <input type="submit" name="order_pay_btn" class="btn btn-primary" style="color: white;background-color: #fb774b;border:none;" value="Şimdi Ödeyin">
    </form>
    <?php } ?>
</section>

<?php include('layouts/footer.php'); ?>
