<?php
session_start();

// Redirect if cart is empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    $emptyCart = true;
}

// Handle remove item
if(isset($_GET['remove'])){
    $removeId = intval($_GET['remove']);
    if(isset($_SESSION['cart'][$removeId])){
        unset($_SESSION['cart'][$removeId]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
        header("Location: cart.php");
        exit;
    }
}

// Handle update quantities
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])){
    foreach($_POST['qty'] as $index => $qty){
        if(isset($_SESSION['cart'][$index])){
            $_SESSION['cart'][$index]['qty'] = max(1, intval($qty)); // Ensure minimum 1
        }
    }
    header("Location: cart.php");
    exit;
}

// Calculate totals
$grandTotal = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $qty = isset($item['qty']) ? $item['qty'] : 1;
        $grandTotal += $item['price'] * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart — ANDY’S CLLXN</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Montserrat',sans-serif;color:#222;background:#fff;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
header{display:flex;justify-content:space-between;align-items:center;padding:10px 60px;border-bottom:1px solid #eee;background:#fff;position:sticky;top:0;z-index:999;}
.logo{font-family:'Playfair Display',serif;font-size:20px;font-weight:500;}
nav ul{display:flex;list-style:none;gap:30px;}
nav a{font-size:12px;font-weight:500;color:#111;letter-spacing:2px;text-transform:uppercase;transition:color .3s;}
nav a:hover{color:#c6a47e;}
.icons{display:flex;align-items:center;gap:10px;}
.icons i{font-size:16px;cursor:pointer;transition:color .3s;}
.icons i:hover{color:#c6a47e;}
main{padding:50px 70px; max-width:1000px; margin:0 auto;}
h1{margin-bottom:30px;font-family:'Playfair Display',serif;}
table{width:100%;border-collapse:collapse;margin-bottom:30px;box-shadow:0 0 15px rgba(0,0,0,0.05);}
th,td{text-align:center;padding:15px;border-bottom:1px solid #eee;}
th{background:#f5f5f5;font-weight:600;}
td img{width:80px;border-radius:6px;}
input.qty-input{width:60px;text-align:center;padding:5px;border:1px solid #ccc;border-radius:4px;}
button{padding:12px 25px;background:#c6a47e;color:#fff;border:none;cursor:pointer;font-weight:600;font-size:16px;border-radius:6px;transition:0.3s;}
button:hover{opacity:0.9;}
.empty-cart{text-align:center;padding:50px;font-size:18px;color:#555;}
.total-container{display:flex;justify-content:flex-end;align-items:center;gap:20px;margin-top:20px;font-size:18px;font-weight:600;}
.checkout-link{background:#111;color:#fff;padding:12px 25px;border-radius:6px;transition:0.3s;}
.checkout-link:hover{opacity:0.9;}
.remove-link{color:#c00;text-decoration:none;font-weight:600;}
.remove-link:hover{text-decoration:underline;}
</style>
</head>
<body>
<header>
  <div class="logo"><a href="index.php">ANDY’S CLLXN</a></div>
  <nav>
    <ul>
      <li><a href="homepage.php">HOME</a></li>
      <li><a href="shop.php">SHOP</a></li>
      <li><a href="sale.php">SALE</a></li>
      <li><a href="about.php">ABOUT US</a></li>
    </ul>
  </nav>
  <div class="icons">
    <a href="cart.php"><i class="fa-solid fa-bag-shopping"></i></a>
  </div>
</header>

<main>
<h1>Your Cart</h1>

<?php if(isset($emptyCart)): ?>
  <div class="empty-cart">
    <p>Your cart is empty.</p>
    <p><a href="shop.php"><button>Shop Now</button></a></p>
  </div>
<?php else: ?>
<form method="POST" action="cart.php">
<table>
  <tr>
    <th>Product</th>
    <th>Size</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Total</th>
    <th>Remove</th>
  </tr>
  <?php foreach($_SESSION['cart'] as $index => $item): 
      $qty = isset($item['qty']) ? $item['qty'] : 1;
      $total = $item['price'] * $qty;
  ?>
  <tr>
    <td><img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"><br><?= htmlspecialchars($item['name']) ?></td>
    <td><?= htmlspecialchars($item['size']) ?></td>
    <td><input type="number" name="qty[<?= $index ?>]" value="<?= $qty ?>" min="1" class="qty-input"></td>
    <td>₱<?= number_format($item['price'],2) ?></td>
    <td>₱<?= number_format($total,2) ?></td>
    <td><a href="cart.php?remove=<?= $index ?>" class="remove-link">Remove</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<div class="total-container">
  <span>Grand Total: ₱<?= number_format($grandTotal,2) ?></span>
  <button type="submit" name="update_cart">Update Cart</button>
  <a href="checkout.php" class="checkout-link">Checkout</a>
</div>
</form>
<?php endif; ?>
</main>
</body>
</html>
