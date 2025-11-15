<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ANDY’S CLLXN — Collection 1</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ===== RESET ===== */
    * {margin: 0; padding: 0; box-sizing: border-box;}
    body {font-family: 'Montserrat', sans-serif; background: #fff; color: #222; overflow-x: hidden;}
    a {text-decoration: none; color: inherit;}

    /* ===== TOP BAR ===== */
    .promo {
      background: #b68c63;
      color: #fff;
      font-size: 13px;
      text-align: center;
      padding: 8px 0;
      letter-spacing: .5px;
    }

    /* ===== HEADER ===== */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 60px;
      background: #fff;
      border-bottom: 1px solid #eee;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .logo {font-family: 'Playfair Display', serif; font-size: 22px; letter-spacing: 1px;}
    .logo a {text-decoration: none; color: inherit;}
    .logo a:hover {color: #b68c63;}
    nav ul {display: flex; list-style: none; gap: 28px;}
    nav a {font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 500; transition: color .3s;}
    nav a:hover { color: #b68c63; }
    .icons {display: flex; gap: 16px; align-items: center;}
    .icons i {cursor: pointer; transition: color .3s;}
    .icons i:hover { color: #b68c63; }

    /* ===== MAIN LAYOUT ===== */
    main {display: flex; padding: 50px 70px; gap: 60px;}

    /* ===== SIDEBAR FILTER ===== */
    .sidebar {width: 180px;}
    .sidebar h4 {font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #444; margin-bottom: 10px;}
    .filter-group ul {list-style: none;}
    .filter-group li {font-size: 14px; color: #666; margin-bottom: 8px; cursor: pointer; transition: color .2s;}
    .filter-group li:hover {color: #000;}

    /* ===== PRODUCT GRID ===== */
    .product-section {flex: 1;}
    .sort-bar {display: flex; justify-content: flex-end; margin-bottom: 25px;}
    .sort-bar select {border: 1px solid #ccc; padding: 6px 10px; font-size: 13px; border-radius: 3px; color: #444; background: #fff;}
    .product-grid {display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;}
    .product-card {text-align: center;}
    .product-card img {width: 100%; border-radius: 5px; border: 1px solid #eee; transition: transform .3s ease;}
    .product-card img:hover {transform: scale(1.02);}
    .product-card h3 {font-family: 'Playfair Display', serif; font-size: 15px; margin-top: 12px; color: #333;}
    .product-card p {font-size: 14px; color: #000; font-weight: 600; margin-top: 3px;}

    /* ===== PAGINATION ===== */
    .pagination {text-align: center; margin-top: 40px;}
    .pagination a {color: #444; margin: 0 8px; font-size: 14px; transition: color .2s;}
    .pagination a.active {color: #b68c63; font-weight: 600;}
    .pagination a:hover {color: #b68c63;}

    /* ===== FOOTER ===== */
    footer {background: #111; color: #eee; padding: 50px 70px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 40px;}
    footer .brand h3 {font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 10px;}
    footer .links ul {list-style: none;}
    footer .links a {color: #ccc; font-size: 14px; display: block; margin-bottom: 6px;}
    footer .links a:hover {color: #fff;}
    .social {display: flex; gap: 10px; margin-top: 10px;}
    .social a {background: #fff; color: #111; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: .3s;}
    .social a:hover {transform: scale(1.1);}
    .copy {text-align: center; width: 100%; margin-top: 30px; font-size: 13px; color: #bbb;}

    /* ===== RESPONSIVE ===== */
    @media(max-width: 900px) {
      main {flex-direction: column; padding: 30px 25px;}
      .sidebar {width: 100%; display: flex; justify-content: space-around; margin-bottom: 30px;}
      .product-grid {gap: 25px;}
      header {flex-direction: column; padding: 10px 25px; gap: 10px;}
    }
  </style>
</head>
<body>
  <div class="promo">GET FREE SHIPPING — Metro Manila ₱1,500 | Provincial ₱3,000</div>

  <header>
    <div class="logo">
      <a href="index.php">ANDY’S CLLXN</a>
    </div>
    <nav>
      <ul>
        <li><a href="#">SHOP ALL</a></li>
        <li><a href="#">SALE</a></li>
        <li><a href="#">LADIES</a></li>
        <li><a href="#">PLUS SIZE</a></li>
        <li><a href="#">KIDS</a></li>
        <li><a href="#">STORIES</a></li>
      </ul>
    </nav>
    <div class="icons">
      <i class="fa-regular fa-user"></i>
      <i class="fa-solid fa-magnifying-glass"></i>
      <i class="fa-solid fa-bag-shopping"></i>
    </div>
  </header>

  <main>
    <aside class="sidebar">
      <div class="filter-group">
        <h4>Color</h4>
        <ul>
          <li>Beige</li>
          <li>Blue</li>
          <li>Green</li>
          <li>Navy</li>
        </ul>
      </div>
    </aside>

    <section class="product-section">
      <div class="sort-bar">
        <select>
          <option>Alphabetically, A-Z</option>
          <option>Alphabetically, Z-A</option>
          <option>Price, low to high</option>
          <option>Price, high to low</option>
        </select>
      </div>

      <div class="product-grid">
        <!-- Collection 1 products -->
        <div class="product-card">
          <img src="coll1-prod1.jpg" alt="">
          <h3>Collection 1 Product 1</h3>
          <p>₱2,199.00</p>
        </div>
        <div class="product-card">
          <img src="coll1-prod2.jpg" alt="">
          <h3>Collection 1 Product 2</h3>
          <p>₱1,799.00</p>
        </div>
        <div class="product-card">
          <img src="coll1-prod3.jpg" alt="">
          <h3>Collection 1 Product 3</h3>
          <p>₱2,499.00</p>
        </div>
        <div class="product-card">
          <img src="coll1-prod4.jpg" alt="">
          <h3>Collection 1 Product 4</h3>
          <p>₱1,999.00</p>
        </div>
      </div>

      <div class="pagination">
        <a href="#">1</a>
        <a href="#" class="active">2</a>
        <a href="#">3</a>
        <a href="#">...</a>
        <a href="#">10</a>
      </div>
    </section>
  </main>

  <footer>
    <div class="brand">
      <h3>ANDY’S CLLXN</h3>
      <p>Everyday Wear, Timeless Style.</p>
      <p>📞 0975 288 4561</p>
    </div>
    <div class="links">
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">New Arrivals</a></li>
        <li><a href="#">Sale</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
      <div class="social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
    <p class="copy">© 2025 ANDY’S CLLXN. All Rights Reserved.</p>
  </footer>
</body>
</html>