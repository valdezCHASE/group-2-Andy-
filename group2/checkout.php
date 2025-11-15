<?php
session_start();

// Redirect to cart if empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

// Calculate grand total
$grandTotal = 0;
foreach($_SESSION['cart'] as $item){
    $grandTotal += $item['price'] * $item['qty'];
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Collect checkout info
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];

    // Here you would normally process payment and save order to database
    // For GCash manual payment, you can mark as pending

    // Clear cart after checkout
    $_SESSION['cart'] = [];
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout — ANDY’S CLLXN</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Montserrat',sans-serif;color:#222;background:#fff;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
img{max-width:100%;display:block;border-radius:6px;}
header{display:flex;justify-content:space-between;align-items:center;padding:10px 60px;border-bottom:1px solid #eee;background:#fff;position:sticky;top:0;z-index:999;transition:top 0.3s;}
.logo{font-family:'Playfair Display',serif;font-size:20px;letter-spacing:0.8px;font-weight:500;}
nav ul{display:flex;list-style:none;gap:30px;}
nav a{font-size:12px;font-weight:500;color:#111;letter-spacing:2px;text-transform:uppercase;transition:color .3s;}
nav a:hover{color:#c6a47e;}
.icons{display:flex;align-items:center;gap:10px;}
.icons i{font-size:16px;cursor:pointer;transition:color .3s;}
.icons i:hover{color:#c6a47e;}
main{padding:50px 70px; max-width:900px; margin:0 auto;}
h1{margin-bottom:30px;}
table{width:100%;border-collapse:collapse;margin-bottom:30px;}
th,td{border:1px solid #eee;padding:15px;text-align:center;}
th{background:#f5f5f5;}
td img{width:60px;border-radius:4px;}
form label{display:block;margin-top:15px;margin-bottom:5px;font-weight:600;}
form input, form textarea{width:100%;padding:10px;border:1px solid #ccc;border-radius:4px;margin-bottom:15px;}
button{padding:12px 25px;background:#c6a47e;color:#fff;border:none;cursor:pointer;font-weight:600;font-size:16px;border-radius:4px;transition:background .3s;}
button:hover{background:#b18f6f;}
.success{padding:20px;background:#d4edda;color:#155724;border:1px solid #c3e6cb;margin-bottom:20px;border-radius:6px;}
.payment-option{margin-bottom:20px; padding:15px; border:1px solid #eee; border-radius:6px; display:flex; align-items:center; gap:15px;}
.payment-option img{width:120px; height:auto; border-radius:6px; border:1px solid #ccc;}
.payment-option p{margin:0;}
.footer{margin-top:50px;background:#c6a47e;color:#fff;padding:60px 70px;}
.footer-container{display:flex;justify-content:space-between;flex-wrap:wrap;gap:50px;}
.footer-column h3,.footer-column h4{font-family:'Playfair Display',serif;margin-bottom:10px;}
.footer-column p,.footer-column ul li a{font-size:14px;color:#fff;text-decoration:none;}
.footer-column ul{list-style:none;padding:0;}
.footer-column ul li{margin-bottom:8px;}
.footer-column ul li a:hover{text-decoration:underline;}
.social{display:flex;gap:12px;margin-top:15px;}
.social a.facebook { background:#1877F2; }
.social a.instagram { background: linear-gradient(45deg,#f58529,#dd2a7b,#8134af,#515bd4); }
.social a.tiktok { background:#000; }
.social a { width:35px; height:35px; display:flex; align-items:center; justify-content:center; border-radius:50%; color:#fff; font-size:16px; transition:.3s; }
.social a:hover { transform: scale(1.1); }
.footer-bottom{text-align:center;margin-top:40px;border-top:1px solid rgba(255,255,255,0.3);padding-top:20px;}
.footer-copy,.footer-powered{font-size:13px;margin:4px 0;}
.footer-powered{font-size:12px;color:#f0dcb8;}
</style>
</head>
<body>
<header>
  <div class="logo"><a href="index.php">ANDY’S CLLXN</a></div>
  <nav>
    <ul>
      <li><a href="index.php">HOME</a></li>
      <li><a href="shop.php">SHOP</a></li>
      <li><a href="sale.php">SALE</a></li>
      <li><a href="about.php">ABOUT US</a></li>
    </ul>
  </nav>
  <div class="icons">
    <i class="fa-solid fa-user"></i>
    <i class="fa-solid fa-bag-shopping"></i>
  </div>
</header>

<main>
  <h1>Checkout</h1>

  <?php if(isset($success)): ?>
    <div class="success">
      <p>Thank you! Your order has been placed successfully.</p>
      <p><a href="shop.php">Continue Shopping</a></p>
    </div>
  <?php else: ?>

    <h2>Order Summary</h2>
    <table>
      <tr>
        <th>Product</th>
        <th>Size</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
      </tr>
      <?php foreach($_SESSION['cart'] as $item):
        $total = $item['price'] * $item['qty']; ?>
      <tr>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= htmlspecialchars($item['size']) ?></td>
        <td><?= intval($item['qty']) ?></td>
        <td>₱<?= number_format($item['price'],2) ?></td>
        <td>₱<?= number_format($total,2) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
    <p style="text-align:right;font-weight:600;font-size:18px;">Grand Total: ₱<?= number_format($grandTotal,2) ?></p>

    <h2>Billing & Shipping Information</h2>
    <form method="POST" action="checkout.php">
      <label for="name">Full Name:</label>
      <input type="text" name="name" id="name" required>

      <label for="email">Email:</label>
      <input type="email" name="email" id="email" required>

      <label for="phone">Phone Number:</label>
      <input type="text" name="phone" id="phone" required>

      <label for="address">Shipping Address:</label>
      <textarea name="address" id="address" rows="4" required></textarea>

      <h2>Payment Method</h2>
      <label class="payment-option">
        <input type="radio" name="payment_method" value="gcash" checked>
        <div>
          <p>Pay via GCash</p>
          <img src="gcash-qr.png" alt="GCash QR Code">
          <p>GCash Number: 0912 345 6789</p>
        </div>
      </label>

      <label class="payment-option">
        <input type="radio" name="payment_method" value="cod">
        <div>
          <p>Cash on Delivery (COD)</p>
        </div>
      </label>

      <button type="submit">Confirm Order</button>
    </form>
  <?php endif; ?>
</main>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-column">
      <h3>ANDY’S CLLXN</h3>
      <p>Everyday Wear, Timeless Style.</p>
      <p>📞 0975 288 4561</p>
    </div>
    <div class="footer-column">
      <h4>Links</h4>
      <ul>
        <li><a href="homepage.php">Home</a></li>
        <li><a href="newarrivals.php">New Arrivals</a></li>
        <li><a href="sale.php">Sale</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
      <div class="social">
        <a href="https://www.facebook.com/anjwendycollections" class="facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com" class="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.tiktok.com" class="tiktok" target="_blank"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p class="footer-copy">© 2025 ANDY’S CLLXN</p>
    <p class="footer-powered">Powered by Shopify</p>
  </div>
</footer>
</body>
</html>
