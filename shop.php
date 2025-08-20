<?php
// shop.php
session_start();
if (!isset($_SESSION['sid'])) {
  $_SESSION['sid'] = session_id();
}
require __DIR__ . '/db.php';

// fetch products
$products = $pdo->query("SELECT id, name, price, image_url FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shop</title>
  <link rel="stylesheet" href="shop.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Emilys+Candy&family=Lilita+One&display=swap" rel="stylesheet">
</head>
<body>
        <nav class="navbar">
        <div class="navdiv">
            <div class="logo"><a href="#"> Shop</a></div>
            <input type="text" placeholder="Search" class="search">
            <ul>
                <li><a href="homepage.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contactus.html">Contact us</a></li>
                <button class="login" onclick="document.location='login.html'"><a href="#">Login</a></button>
                <button class="login" onclick="document.location='signup.html'"><a href="#">Sign up</a></button>
            </ul>
        </div>
    </nav>
    <section id="featured">
        <div class="container_text">
            <h3>Our Featured</h3>
            <hr>
            <p>These are the products You definitely gonna like it</p>
        </div>
        <div class="rowa">
            <?php foreach ($products as $p): ?>
        <div class="product">
          <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="" height="300" width="300">
          <div class="star">
            <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
          </div>
          <h5><?= htmlspecialchars($p['name']) ?></h5>
          <h4><?= number_format($p['price'], 2) ?>৳</h4>
          <form action="cart.php" method="post" style="text-align:center; margin-top:10px;">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <input type="number" name="qty" min="1" value="1" style="width:80px; padding:6px; border-radius:5px; border:1px solid #ccc;">
            <button type="submit" style="margin-left:10px;" class="buy-btn">Add to Cart</button>
          </form>
        </div>
            <?php endforeach; ?>
        </div>
    </section>
        <div class="rowb">
            <div class="product">
                <img src="https://www.theodosiadismens.gr/wp-content/uploads/2025/02/J30J327473-yaf-1.png" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Calvin Klein T-shirt</h5>
                <h4>1500৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://www.chanel.com/images/w_0.51,h_0.51,c_crop/q_auto:good,f_auto,fl_lossy,dpr_1.1/w_1920/n-5-eau-de-parfum-spray-3-4fl-oz--packshot-default-125530-9564912943134.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Chanel EAU DE PARFUM SPRAY</h5>
                <h4>25,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://www.woolworths.co.za/images/elasticera/products/hero/2023-08-22/506259534_125ML_hero.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Chanel PARIS - PARIS LES EAUX</h5>
                <h4>28,000৳</h4>
                <button>Buy Now</button>
            </div>
        </div>
        <div class="rowc">
            <div class="product">
                <img src="https://img2.ans-media.com/i/840x1260/SS23-OBU0KM-99X_F1.webp?v=1732045578" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Adidas Sports Shoe</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://www.golfposer.com/media/catalog/product/p/u/puma-golf-shoes-gs-x-efekt-black-2024-37920702-1-front.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Puma Sports Shoe</h5>
                <h4>20,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://img.drz.lazcdn.com/static/bd/p/e209c63614c4fb71ac68df20eaf1d47a.jpg_720x720q80.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Woodland boots</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
        </div>
        <div class="rowd">
            <div class="product">
                <img src="https://img2.ans-media.com/i/840x1260/SS23-OBU0KM-99X_F1.webp?v=1732045578" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Adidas Sports Shoe</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://www.golfposer.com/media/catalog/product/p/u/puma-golf-shoes-gs-x-efekt-black-2024-37920702-1-front.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Puma Sports Shoe</h5>
                <h4>20,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://img.drz.lazcdn.com/static/bd/p/e209c63614c4fb71ac68df20eaf1d47a.jpg_720x720q80.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Woodland boots</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
        </div>
        <div class="rowe">
            <div class="product">
                <img src="https://img2.ans-media.com/i/840x1260/SS23-OBU0KM-99X_F1.webp?v=1732045578" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Adidas Sports Shoe</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://www.golfposer.com/media/catalog/product/p/u/puma-golf-shoes-gs-x-efekt-black-2024-37920702-1-front.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Puma Sports Shoe</h5>
                <h4>20,000৳</h4>
                <button>Buy Now</button>
            </div>
            <div class="product">
                <img src="https://img.drz.lazcdn.com/static/bd/p/e209c63614c4fb71ac68df20eaf1d47a.jpg_720x720q80.jpg" alt="" height="300px" width="300px">
                <div class="star">
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                    <i class='bx  bxs-star'  ></i> 
                </div>
                <h5>Woodland boots</h5>
                <h4>15,000৳</h4>
                <button>Buy Now</button>
            </div>
        </div>
    </section>
    <section>
        <div class="pages">
            <a href="#" class="activeone"> < Previous</a>
            <a href="shop1.html">1</a>
            <a href="shop2.html">2</a>
            <a href="shop3.html">3</a>
            <a href="shop1.html" class="activetwo">Next ></a>
        </div>
    </section>
    <footer>
        <div class="base">
            <div class="col1"> 
                <h3>About us</h3>
                <p>At ShopEase, we believe shopping should be simple,<br> secure, and satisfying. Our mission is to bring <br>you the latest trends, 
                    quality products, and unbeatable <br> prices — all in one place. Whether you're <br> looking for fashion, electronics, or everyday 
                    essentials, we've <br> got something for everyone. We are a team of <br> passionate people working to give you the best <br> online 
                    shopping experience with fast delivery, easy returns,<br> and friendly customer support. <br> Shop smart. Shop easy. Shop with ShopEase.</p> 
                    <div class="icons">
                        <span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/Facebook_Logo_2023.png/250px-Facebook_Logo_2023.png" alt="" height="50px" class="facebook"></span>
                        <span></span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Instagram_icon.png/500px-Instagram_icon.png" alt="" height="50px" class="insta"></span>
                        <span></span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/WhatsApp.svg/512px-WhatsApp.svg.png" alt="" height="50px" class="wp"></span>
                    </div>  
             </div>
            <div class="col2">
                <h3>Contact us</h3>
                <div class="email"><input type="text" placeholder="E-mail"></div>
                <div class="quarry"><input type="text" placeholder="Give us you're quarry"></div>

            </div>
            <div class="col3">
                
            </div>
        </div>
    </footer>
</body>
</html>