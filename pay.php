<?php
session_start();
require_once 'server/connection.php';
require_once 'server/orders.php';

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit;
}

$order_id = (int) ($_POST['order_id'] ?? $_GET['order_id'] ?? 0);
$order_items = getOrderWithItems($conn, $order_id, $_SESSION['user_id']);

if (!$order_items) {
    echo "<script>alert('Geçersiz sipariş ID\'si.'); window.location.href = 'account.php';</script>";
    exit;
}

if (isset($_POST['payment'])) {
    // Yalnızca kullanıcının kendi, henüz ödenmemiş siparişini 'ödendi' olarak güncelle
    $stmt = $conn->prepare("UPDATE orders SET order_status = 'ödendi' WHERE order_id = ? AND user_id = ? AND order_status = 'ödenmedi'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);

    if ($stmt->rowCount() === 1) {
        echo "<script>alert('Ödeme başarıyla tamamlandı!'); window.location.href = 'account.php';</script>";
    } else {
        echo "<script>alert('Ödeme işlemi başarısız oldu. Lütfen tekrar deneyin.'); window.location.href = 'account.php';</script>";
    }
    exit;
}
?>
<?php include('layouts/header.php'); ?>

<!--Ödeme Formu-->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Kart Bilgileri</h2>
    </div>
    <div class="mx-auto container">
        <form id="payment-form" method="POST" action="pay.php">
            <input type="hidden" name="order_id" value="<?php echo e($order_id); ?>">
            <div class="form-group">
                <label>Kart Sahibinin Adı Soyadı</label>
                <input type="text" class="form-control" id="payment-name" name="name" placeholder="İsim" required>
            </div>
            <div class="form-group">
                <label>Kart Numarası</label>
                <input type="text" class="form-control" id="card-number" name="cardNumber" placeholder="Kart No" required>
            </div>
            <div class="form-group">
                <label>Son Kullanma Tarihi (AA/YY)</label>
                <input type="text" class="form-control" id="expiry-date" name="expiryDate" placeholder="AA/YY" required>
            </div>
            <div class="form-group">
                <label>CVV</label>
                <input type="text" class="form-control" id="cvv" name="cvv" placeholder="CVV" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" id="payment-btn" name="payment" value="Öde">
            </div>
        </form>
    </div>
</section>

<?php include('layouts/footer.php'); ?>
