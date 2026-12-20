<?php

session_start();
require_once 'server/connection.php';


if(isset($_POST['add_to_cart'])){

    $product_id = (int) ($_POST['product_id'] ?? 0);

    //ürün zaten varsa
    if(isset($_SESSION['cart'][$product_id])){
        echo '<script>alert("Product was already added to cart")</script>';
    } else {
        // ad ve fiyat formdan değil db'den okunur, kullanıcı fiyatı değiştiremez
        $stmt = $conn->prepare("SELECT product_id, product_name, product_price, product_image FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        $product_array = $stmt->fetch();

        if($product_array){
            $product_array['product_quantity'] = max(1, (int) ($_POST['product_quantity'] ?? 1));
            $_SESSION['cart'][$product_id] = $product_array;
        }
    }
    calculateTotalCart();

} else if(isset($_POST['remove_product'])){

    $product_id = (int) ($_POST['product_id'] ?? 0);

    // sepette ürün var mı ?
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        calculateTotalCart();
    } else {
        echo '<script>alert("Product not found in cart")</script>';
    }

} elseif (isset($_POST['edit_quantity'])) {
    // quantity mantık
    $product_id = (int) ($_POST['product_id'] ?? 0);

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['product_quantity'] = max(1, (int) ($_POST['product_quantity'] ?? 1));
        calculateTotalCart();
    }
}

function calculateTotalCart(){
   $total_price = 0;
   $total_quantity = 0;

   foreach($_SESSION['cart'] ?? [] as $product){
     $price = $product['product_price'];
     $quantity = $product['product_quantity'];
     $total_price = $total_price + ($price * $quantity);
     $total_quantity = $total_quantity + $quantity; 
   }
   $_SESSION['total'] = $total_price;
   $_SESSION['quantity'] = $total_quantity;
   
}

?>

<?php include('layouts/header.php'); ?>

 
 <!--Cart-->
 <section class="cart container my-5 py-5">
    <div class="container mt-5">
        <h2 class="font-weight-bolde">Sepetiniz</h2>
        <hr>
    </div>

    <table class="mt-5 pt-5">
        <tr>
            <th>Ürün</th>
            <th>Adet</th>
            <th>Ücret</th>
        </tr>


        <?php  
            // sepet bos mu kontrol et
            if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                foreach($_SESSION['cart'] as $key => $value) { 
        ?>


        <tr>
            <td>
                <div class="product-info">
                    <img src="assets/img/<?php echo e($value['product_image']); ?>" alt="">
                    <div>
                        <p><?php echo e($value['product_name']);?></p>
                        <small><span>TL</span><?php echo e($value['product_price']); ?></small>
                        <br>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo e($value['product_id']); ?>">
                            <input type="submit" name="remove_product" class="remove-btn" value="Sil">
                        </form>
                    </div>
                </div>
            </td>
            <td>
                <form method="POST" action="cart.php">
                  <input type="hidden" name="product_id" value="<?php echo e($value['product_id']); ?>">
                  <input type="number" min="1" name="product_quantity" value="<?php echo e($value['product_quantity']); ?>">
                  <input type="submit" class="edit-btn" value="Ekle" name="edit_quantity">
                </form>
            </td>
            <td>
                <span>TL</span>
                <span class="product-price"><?php echo e($value['product_quantity'] * $value['product_price']); ?></span>
            </td>
        </tr>
        <?php 
                } // foreach döngüsü sonu
            } else {
                echo "<tr><td colspan='3'>Sepetiniz boş.</td></tr>";
              }
          ?>
      </table>
  
       <div class="cart-total">
          <table>
           <tr>
              <td>Toplam Ücret</td>
              <td><?php echo e($_SESSION['total'] ?? 0);?>TL</td>
           </tr>
          </table>
       </div>
      
       <div class="checkout-container">
          <form method="POST" action="checkout.php">
           <input type="submit" class="btn checkout-btn" value="Checkout" name="checkout">
          </form>
       </div>
  
   </section>
  
<?php include('layouts/footer.php');?>
