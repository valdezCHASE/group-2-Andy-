<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ANDY’S CLLXN — Shop</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Montserrat',sans-serif;color:#222;background:#fff;overflow-x:hidden;}
    a{text-decoration:none;color:inherit;}
    img{max-width:100%;display:block;border-radius:6px;}

    /* PROMO BAR */
    .promo{background:#c6a47e;color:#fff;text-align:center;font-size:13px;padding:8px 0;letter-spacing:0.5px;}

    /* HEADER */
    header{display:flex;justify-content:space-between;align-items:center;padding:10px 60px;border-bottom:1px solid #eee;background:#fff;position:sticky;top:0;z-index:999;transition:top 0.3s;}
    .logo{font-family:'Playfair Display',serif;font-size:20px;letter-spacing:0.8px;font-weight:500;}
    .logo a{text-decoration:none;color:inherit}
    .logo a:hover{color:#c6a47e;}
    nav ul{display:flex;list-style:none;gap:30px;}
    nav a{font-size:12px;font-weight:500;color:#111;letter-spacing:2px;text-transform:uppercase;transition:color .3s;}
    nav a:hover{color:#c6a47e;}
    .icons{display:flex;align-items:center;gap:10px;}
    .icons i{font-size:16px;cursor:pointer;transition:color .3s;}
    .icons i:hover{color:#c6a47e;}
    #headerSearch{padding:6px 10px;border:1px solid #ccc;border-radius:4px;width:180px;}

    nav ul li.dropdown{position:relative;}
    nav ul li.dropdown .dropdown-menu{display:none;position:absolute;top:100%;left:0;background:#fff;border:1px solid #eee;list-style:none;padding:10px 0;min-width:180px;z-index:100;border-radius:6px;}
    nav ul li.dropdown:hover .dropdown-menu{display:block;}
    nav ul li.dropdown .dropdown-menu li a:hover{color:#c6a47e;}

    /* MAIN */
    main{display:flex;padding:50px 70px;gap:50px;}
    .sidebar{width:200px;}
    .sidebar h4{font-size:13px;font-weight:600;text-transform:uppercase;color:#444;margin-bottom:10px;}
    .sidebar ul{list-style:none;padding:0;}
    .sidebar li{font-size:14px;color:#666;margin-bottom:8px;cursor:pointer;transition:color .2s;}
    .sidebar li:hover{color:#000;}

    .product-section{flex:1;}
    .product-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
      gap:30px;
      transition:opacity 0.3s ease;
      opacity:1;
      visibility:visible;
      position:relative;
    }
    .product-grid.hidden{
      opacity:0;
      visibility:hidden;
      position:absolute;
      top:0;
      left:0;
      width:100%;
    }
    .product-card{text-align:center;cursor:pointer;}
    .product-card img{width:100%;border-radius:5px;border:1px solid #eee;transition:transform .3s;}
    .product-card img:hover{transform:scale(1.02);}
    .product-card h3{font-family:'Playfair Display',serif;font-size:15px;margin-top:10px;color:#333;}
    .product-card p{font-size:14px;color:#000;font-weight:600;margin-top:3px;}

    /* FOOTER */
    footer{background:#c6a47e;color:#fff;padding:60px 70px;font-family:'Montserrat',sans-serif;}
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

    @media(max-width:900px){
      main{flex-direction:column;padding:30px 25px;}
      .sidebar{width:100%;display:flex;justify-content:space-around;margin-bottom:30px;}
      .product-grid{gap:25px;}
      header{flex-direction:column; padding:10px 25px; gap:10px;}
      #headerSearch{width:100%;}
    }
  </style>
</head>
<body>
  <div class="promo">GET FREE SHIPPING — Metro Manila min spend ₱1,500 | Provincial ₱3,000</div>

  <!-- HEADER -->
  <header>
    <div class="logo"><a href="index.php">ANDY’S CLLXN</a></div>
    <nav>
      <ul>
        <li><a href="homepage.php">HOME</a></li>
        <li class="dropdown">
          <a href="shop.php">SHOP ALL</a>
          <ul class="dropdown-menu">
            <li><a href="#all-products">All Products</a></li>
          </ul>
        </li>
       <li><a href="locate.php">LOCATE US</a></li>
        <li><a href="about.php">ABOUT US</a></li>
      </ul>
    </nav>
   <div class="icons">
    
      <input type="text" id="headerSearch" placeholder="Search Products…">
      <a href="cart.php" class="cart-link">
        <i class="fa-solid fa-bag-shopping"></i>
        <span id="cart-count" class="cart-count">0</span>
      </a>
    </div>
  </header>

  <!-- MAIN -->
  <main>
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <h4>Collections</h4>
      <ul>
        <li data-collection="all">All Products</li>
        <li data-collection="Premium Sports Top/Bralette">Premium Sports Top/Bralette</li>
        <li data-collection="Knitted Tops">Knitted Tops</li>
        <li data-collection="Dubai Tops">Dubai Tops</li>
        <li data-collection="Knitted Dress">Knitted Dress</li>
        <li data-collection="Dubai Men Tees">Dubai Men Tees</li>
        <li data-collection="Denim Pants">Denim Pants</li>
      </ul>
    </aside>

    <!-- PRODUCTS -->
    <section class="product-section">
      <!-- PREMIUM SPORTS TOP/BRALLETES -->
      <div class="product-grid" data-collection-group="Premium Sports Top/Bralette">
        <a href="prod1.php?id=1" class="product-card"><img src="sports1.jpg"><h3>Double Criss-Cross Strap Sports Bra</h3><p>₱1,000.00</p></a>
        <a href="prod2.php?id=2" class="product-card"><img src="sports2.jpg"><h3>Racerback Paded Sports Bra</h3><p>₱2,099.00</p></a>
        <a href="prod3.php?id=3" class="product-card"><img src="sports3.jpg"><h3>Paded Bralette Sports Bra</h3><p>₱2,199.00</p></a>
      </div>

      <!-- KNITTED TOPS -->
      <div class="product-grid" data-collection-group="Knitted Tops">
        <a href="prod4.php?id=4" class="product-card"><img src="knit1.jpg"><h3>Cardigan Knitted with Sleeves</h3><p>₱1,599.00</p></a>
        <a href="prod5.php?id=5" class="product-card"><img src="knit2.jpg"><h3>Sleveless Knitted Tank Top</h3><p>₱1,699.00</p></a>
        <a href="prod6.php?id=6" class="product-card"><img src="knit3.jpg"><h3>Knitted Halter Top</h3><p>₱1,799.00</p></a>
      </div>

      <!-- DUBAI TOPS -->
      <div class="product-grid" data-collection-group="Dubai Tops">
        <a href="prod7.php?id=7" class="product-card"><img src="dub1.jpg"><h3>Tie-Front Croptop</h3><p>₱100.00</p></a>
        <a href="prod8.php?id=8" class="product-card"><img src="dub2.jpg"><h3>Open Back-Tie Croptop</h3><p>₱100.00</p></a>
        <a href="prod9.php?id=9" class="product-card"><img src="dub3.jpg"><h3>Asymmetric Neckline Crop Top</h3><p>₱100.00</p></a>
      </div>

      <!-- KNITTED DRESS -->
      <div class="product-grid" data-collection-group="Knitted Dress">
        <a href="prod10.php?id=10" class="product-card"><img src="dress1.jpg"><h3>Sleeveless Midi Dress</h3><p>₱200.00</p></a>
        <a href="prod11.php?id=11" class="product-card"><img src="dress2.jpg"><h3>Knit Spaghetti Strap Dress</h3><p>₱200.00</p></a>
        <a href="prod12.php?id=12" class="product-card"><img src="dress3.jpg"><h3>Knit Shift Dress</h3><p>₱200.00</p></a>
      </div>

      <!-- DUBAI MEN TEES -->
      <div class="product-grid" data-collection-group="Dubai Men Tees">
        <a href="prod13.php?id=13" class="product-card"><img src="men1.jpg"><h3>Adidas Casual Crew Neck</h3><p>₱100.00</p></a>
        <a href="prod14.php?id=14" class="product-card"><img src="men2.jpg"><h3>Vans Classic Logo Tees</h3><p>₱100.00</p></a>
        <a href="prod15.php?id=15" class="product-card"><img src="men3.jpg"><h3>Nike V-neck T-Shirt</h3><p>₱100.00</p></a>
      </div>

      <!-- DENIM PANTS -->
      <div class="product-grid" data-collection-group="Denim Pants">
        <a href="prod16.php?id=16" class="product-card"><img src="den1.jpg"><h3>Wide Leg Jeans</h3><p>₱250.00</p></a>
        <a href="prod17.php?id=17" class="product-card"><img src="den2.jpg"><h3>Skinny Jeans</h3><p>₱250.00</p></a>
        <a href="prod18.php?id=18" class="product-card"><img src="den3.jpg"><h3>Straight Leg Jeans</h3><p>₱250.00</p></a>
      </div>
    </section>
  </main>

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

 <script>
  // Header hide/show
  let lastScroll = 0;
  const header = document.querySelector('header');
  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    if(currentScroll > lastScroll) header.style.top = '-80px';
    else header.style.top = '0';
    lastScroll = currentScroll;
  });

  // Collection filter & sidebar highlight
  const sidebarLinks = document.querySelectorAll('.sidebar li');
  const allGrids = document.querySelectorAll('[data-collection-group]');

  function showCollection(collection) {
    allGrids.forEach(grid => {
      if (collection === 'all' || grid.dataset.collectionGroup === collection) {
        grid.classList.remove('hidden');
      } else {
        grid.classList.add('hidden');
      }
    });

    // Highlight sidebar
    sidebarLinks.forEach(link => {
      if(link.getAttribute('data-collection') === collection){
        link.style.color = '#c6a47e';  // Highlight color
        link.style.fontWeight = '600';
      } else {
        link.style.color = '#666';     // Default color
        link.style.fontWeight = '400';
      }
    });
  }

  sidebarLinks.forEach(link => {
    link.addEventListener('click', () => {
      const collection = link.getAttribute('data-collection');
      showCollection(collection);
    });
  });

  // Search filter (FIXED: do not hide the grid, only hide individual cards)
  const searchInput = document.getElementById('headerSearch');
  searchInput.addEventListener('input', () => {
    const filter = searchInput.value.toLowerCase();
    allGrids.forEach(grid => {
      grid.querySelectorAll('.product-card').forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        card.style.display = title.includes(filter) ? '' : 'none';
      });
    });
  });

  // URL parameter collection selector
  const urlParams = new URLSearchParams(window.location.search);
  const collectionParam = urlParams.get('collection');
  if(collectionParam) {
    showCollection(collectionParam);
  } else {
    showCollection('all'); // default
  }
</script>
</body>
</html>
