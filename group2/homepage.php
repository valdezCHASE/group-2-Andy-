<?php
session_start();

// If user is NOT logged in → redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php?redirect=index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ANDY’S CLLXN — Official Store</title>
  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'Montserrat',sans-serif;
      color:#222;
      background: url('bg1.jpg') no-repeat center center fixed;
      background-size: cover;
      overflow-x:hidden;
    }
    a{text-decoration:none;color:inherit;}
    img{max-width:100%;display:block;border-radius:6px;}

    /* Promo */
    .promo{
      background:#c6a47e;
      color:#fff;
      text-align:center;
      font-size:13px;
      padding:8px 0;
      letter-spacing:0.5px;
    }

    /* Header */
    header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:10px 60px;
      border-bottom:1px solid #eee;
      background:#fff;
      position:sticky;
      top:0;
      z-index:999;
      transition: top 0.3s;
    }
    .logo{font-family:'Playfair Display',serif;font-size:20px;letter-spacing:0.8px;font-weight:500;}
    .logo a{text-decoration:none;color:inherit;}
    .logo a:hover{color:#c6a47e;}
    nav ul{display:flex;list-style:none;gap:30px;}
    nav a{
      font-size:12px;
      font-weight:500;
      color:#111;
      letter-spacing:2px;
      text-transform:uppercase;
      transition:color .3s;
    }
    nav a:hover{color:#c6a47e;}
    .icons{display:flex;align-items:center;gap:10px;}
    .icons i{font-size:16px;color:#111;cursor:pointer;transition:color .3s;}
    .icons i:hover{color:#c6a47e;}
    .cart-link{position:relative;display:inline-block;}
    .cart-count{
      position:absolute;
      top:-8px;
      right:-8px;
      background:red;
      color:white;
      border-radius:50%;
      padding:2px 6px;
      font-size:10px;
    }

    /* Dropdown */
    nav ul li.dropdown{position:relative;}
    nav ul li.dropdown .dropdown-menu{
      display:none;
      position:absolute;
      top:100%;
      left:0;
      background:#fff;
      border:1px solid #eee;
      list-style:none;
      padding:10px 0;
      min-width:180px;
      z-index:100;
      border-radius:6px;
      text-align:left;
    }
    nav ul li.dropdown .dropdown-menu li{padding:8px 20px;}
    nav ul li.dropdown .dropdown-menu li a{color:#111;font-size:12px;display:block;}
    nav ul li.dropdown .dropdown-menu li a:hover{color:#c6a47e;}
    nav ul li.dropdown:hover .dropdown-menu{display:block;}

    /* Hero */
    .hero{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:0;gap:40px;background:#fff;}
    .hero-img img{width:100%;max-width:none;height:auto;border-radius:0;box-shadow:none;}
    .hero-info{text-align:center;padding:40px 20px;}
    .hero-info h1{font-family:'Playfair Display',serif;font-size:60px;line-height:1.1;color:#111;}
    .hero-info p{margin-top:15px;font-size:18px;color:#555;}
    .hero-btn{margin-top:25px;background:#111;color:#fff;border:0;padding:14px 36px;font-weight:600;border-radius:4px;cursor:pointer;transition:.3s;}
    .hero-btn:hover{background:#444}

    /* Section Titles */
    h2.section-title{font-family:'Playfair Display',serif;text-align:center;margin-bottom:25px;font-size:30px;color:#111;}

    /* Product Grid */
    section{padding:40px 70px;}
    .product-grid{display:flex;gap:40px;animation:scrollLeft 25s linear infinite;}
    .product-card{
      background:#fff;
      border-radius:10px;
      overflow:hidden;
      text-align:center;
      padding-bottom:10px;
      display:flex;
      flex-direction:column;
      align-items:center;
      width:220px;
      flex-shrink:0;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .img-wrapper{display:block;overflow:hidden;border-radius:10px;width:100%;height:280px;}
    .product-card img{width:100%;height:100%;object-fit:cover;display:block;}
    .product-card:hover{transform: scale(1.08); box-shadow:0 12px 20px rgba(0,0,0,0.2);}
    .product-card h3{font-size:16px;margin:10px 0 0 0;color:#333;text-align:center;padding:0 5px;}
    @keyframes scrollLeft{0%{transform:translateX(0);}100%{transform:translateX(-30%);}}
    .sale-section .product-grid{animation:scrollRight 25s linear infinite;}
    @keyframes scrollRight{0%{transform:translateX(-30%);}100%{transform:translateX(0);}}

    /* Best Sellers Fix */
    #best-sellers h2 {
      font-family: 'Playfair Display', serif;
      text-align: center;
      margin-bottom: 25px;
      font-size: 30px;
      color: #111;
    }
    #best-sellers .product-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 16px;
      margin: 10px 0 0 0;
      color: #333;
      text-align: center;
      padding: 0 5px;
    }

    /* About Strip */
    .about-strip{background:#f7f4ef;text-align:center;padding:60px 20px;margin-top:60px;}
    .about-strip h3{font-family:'Playfair Display',serif;font-size:26px;margin-bottom:10px;color:#222;}
    .about-strip p{max-width:600px;margin:0 auto 20px;color:#555;line-height:1.6;}
    .learn-btn{background:#111;color:#fff;padding:10px 25px;border:0;border-radius:4px;cursor:pointer;font-weight:600;transition:.3s;}
    .learn-btn:hover{background:#444;}

    /* Footer */
    footer{background:#c6a47e;color:#fff;padding:60px 70px 40px;font-family:'Montserrat',sans-serif;}
    .footer-container{display:flex;justify-content:space-between;flex-wrap:wrap;gap:50px;}
    .footer-column h3,.footer-column h4{font-family:'Playfair Display',serif;margin-bottom:10px;}
    .footer-column p,.footer-column ul li a{font-size:14px;color:#fff;text-decoration:none;}
    .footer-column ul{list-style:none;padding:0;}
    .footer-column ul li{margin-bottom:8px;}
    .footer-column ul li a:hover{text-decoration:underline;}
    .social{display:flex;gap:12px;margin-top:15px;}
    .social a{width:35px;height:35px;display:flex;align-items:center;justify-content:center;border-radius:50%;color:#fff;font-size:16px;transition:.3s;}
    .social a.facebook{background:#1877F2;}
    .social a.instagram{background:linear-gradient(45deg,#f58529,#dd2a7b,#8134af,#515bd4);}
    .social a.tiktok{background:#000;}
    .social a:hover{transform:scale(1.1);}
    .payment{margin-top:20px;}
    .gcash-logo{width:80px;height:auto;filter: brightness(0) invert(1);}
    .footer-bottom{text-align:center;margin-top:40px;border-top:1px solid rgba(255,255,255,0.3);padding-top:20px;}
    .footer-copy,.footer-powered{font-size:13px;margin:4px 0;}
    .footer-powered{font-size:12px;color:#f0dcb8;}
    @media(max-width:900px){
      nav ul{flex-direction:column;gap:10px;}
      footer{padding:40px 20px;}
      .footer-container{flex-direction:column;text-align:center;gap:30px;}
    }
  </style>
</head>
<body>
  <div class="promo">GET FREE SHIPPING — Metro Manila min spend ₱1,500 | Provincial ₱3,000</div>

<header>
  <div class="logo">
    <a href="index.php">ANDY’S CLLXN</a>
  </div>

  <nav>
    <ul>
      <li><a href="index.php">HOME</a></li>
      <li class="dropdown"><a href="shop.php">SHOP ALL</a></li>
      <li><a href="locate.php">LOCATE US</a></li>
      <li><a href="about.php">ABOUT US</a></li>
    </ul>
  </nav>

    <a href="cart.php" class="icon-link">
      <i class="fa-solid fa-bag-shopping"></i>
    </a>
</header>


  <!-- HERO -->
  <section class="hero">
    <div class="hero-img">
      <img src="banner1.png" alt="Model Banner">
    </div>
    <div class="hero-info">
      <h1>New Season <br> Arrivals</h1>
      <p>Discover timeless silhouettes crafted for comfort and style.</p>
      <a href="shop.php"><button class="hero-btn">Shop Now</button></a>
    </div>
  </section>

  <!-- FEATURED PRODUCTS -->
  <section id="featured-collections">
    <h2 class="section-title">Featured Collections</h2>
    <div class="product-grid">
      <div class="product-card">
        <a href="shop.php?collection=Premium%20Sports%20Top/Bralette" class="img-wrapper">
          <img src="collSport2.jpg" alt="Premium Sports Top/Bralette">
        </a>
        <h3>Premium Sports Top/Bralette</h3>
      </div>
      <div class="product-card">
        <a href="shop.php?collection=Knitted%20Tops" class="img-wrapper">
          <img src="collKnit2.jpg" alt="Knitted Tops & Dress">
        </a>
        <h3>Knitted Tops</h3>
      </div>
      <div class="product-card">
        <a href="shop.php?collection=Dubai%20Tops" class="img-wrapper">
          <img src="collDubai2.jpg" alt="Dubai Tops">
        </a>
        <h3>Dubai Tops</h3>
      </div>
      <div class="product-card">
        <a href="shop.php?collection=Knitted%20Dress" class="img-wrapper">
          <img src="collDress.jpg" alt="Knitted Dress">
        </a>
        <h3>Knitted Dress</h3>
      </div>
      <div class="product-card">
        <a href="shop.php?collection=Dubai%20Men%20Tees" class="img-wrapper">
          <img src="collMen.jpg" alt="Dubai Men Tees">
        </a>
        <h3>Dubai Men Tees</h3>
      </div>
      <div class="product-card">
        <a href="shop.php?collection=Denim%20Pants" class="img-wrapper">
          <img src="collDenim.jpg" alt="Denim Pants">
        </a>
        <h3>Denim Pants</h3>
      </div>
    </div>
  </section>

  <!-- SALE / BESTSELLER SECTION -->
  <section id="best-sellers" class="sale-section">
    <h2>Best Sellers</h2>
    <div class="product-grid">
      <div class="product-card">
        <a href="prod1.php" class="img-wrapper">
          <img src="sports1.jpg" alt="Best Seller Top">
        </a>
        <h3>Best Seller Premium Sports Top/Bralette</h3>
      </div>
      <div class="product-card">
        <a href="prod4.php" class="img-wrapper">
          <img src="knit1.jpg" alt="Best Seller Dress">
        </a>
        <h3>Best Seller in Knitted Tops</h3>
      </div>
      <div class="product-card">
        <a href="prod7.php" class="img-wrapper">
          <img src="dub1.jpg" alt="Best Seller Knit">
        </a>
        <h3>Best Seller in Dubai Tops</h3>
      </div>
      <div class="product-card">
        <a href="prod11.php" class="img-wrapper">
          <img src="dress1.jpg" alt="Best Seller Dubai">
        </a>
        <h3>Best Seller in Knitted Dress</h3>
      </div>
      <div class="product-card">
        <a href="prod13.php" class="img-wrapper">
          <img src="men1.jpg" alt="Best Seller Men tees">
        </a>
        <h3>Best Seller in Dubai Men Tees</h3>
      </div>
      <div class="product-card">
        <a href="prod16.php" class="img-wrapper">
          <img src="den1.jpg" alt="Best Seller Denim">
        </a>
        <h3>Best Seller in Denim Pants</h3>
      </div>
    </div>
  </section>

  <!-- ABOUT STRIP -->
  <div class="about-strip">
    <h3>About ANDY’S CLLXN</h3>
    <p>We bring quality and style together for women who love modern classics. Effortlessly chic. Elegantly yours.</p>
    <button class="learn-btn">Learn More</button>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="footer-container">
      <div class="footer-column">
        <h3>ANDY’S CLLXN</h3>
        <p>Everyday Wear, Timeless Style.</p>
        <p>📞 0975 288 4561</p>
      </div>
      <div class="footer-column">
        <h4>Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="newarrivals.php">New Arrivals</a></li>
          <li><a href="bestseller.php">Sale</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <div class="social">
          <a href="https://www.facebook.com/anjwendycollections" class="facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com" class="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://www.tiktok.com" class="tiktok" target="_blank"><i class="fab fa-tiktok"></i></a>
        </div>
        <div class="payment">
          <a href="https://www.gcash.com/" target="_blank">
            <img src="gcash-logo.png" alt="GCash" class="gcash-logo">
          </a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p class="footer-copy">© 2025 ANDY’S CLLXN</p>
      <p class="footer-powered">Powered by Shopify</p>
    </div>
  </footer>

  <script>
    // Header hide/show on scroll
    let lastScroll = 0;
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;
      if(currentScroll > lastScroll) header.style.top = '-80px';
      else header.style.top = '0';
      lastScroll = currentScroll;
    });

    // Update cart count
    const cartCount = document.getElementById('cart-count');
    let cartItems = JSON.parse(localStorage.getItem('cart')) || [];
    cartCount.textContent = cartItems.length;
  </script>
</body>
</html>
