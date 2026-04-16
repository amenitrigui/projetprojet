<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section id="mobile-products" class="product-store position-relative padding-large no-padding-top">
    <div class="container">
      <div class="row">
        <div class="display-header d-flex justify-content-between pb-3">
          <h2 class="display-7 text-dark text-uppercase">Mobile Products</h2>
          <div class="btn-right">
            <a href="admin.php" class="btn btn-medium btn-normal text-uppercase">gerer products</a>
          </div>
        </div>
        <?php
        function afficher(){
          if  (require_once ('config.php'))
            {
              $db = (new connexion())->CNXbase();
              $req=$db->prepare("SELECT * from produits");
              $req->execute();
              $data = $req->fetchALL(PDO::FETCH_OBJ);
              return $data;
              $req->closeCursor();

              
            }
        }
        ?>
        <?php
        $produits=afficher();
         ?>
        <div class="swiper product-swiper">
          <div class="swiper-wrapper">

            <?php foreach ($produits as $produit) { ?>

              <div class="swiper-slide">
                <div class="product-card position-relative">

                  <div class="image-holder">
                    <img src="images/<?= $produit->img ?>" class="img-fluid">
                  </div>

                  <div class="cart-concern position-absolute">
                    <div class="cart-button d-flex">
                      <a href="#" class="btn btn-medium btn-black">
                        Add to Cart
                      </a>
                    </div>
                  </div>

                  <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                    <h3 class="card-title text-uppercase">
                    <span class="item-price text-primary"><?= $produit->proName ?></span>
                    <span class="item-price text-primary"><?= $produit->descrip ?></span>

                     </h3>
                    <span class="item-price text-primary"><?= $produit->prix ?></span>

                  </div>
                  <div class="boutons">
                   <a href="detaills.php?id=<?= $produit->id ?>" class="btn btn-info">
    Details
</a>
                    <button class="ajouter">ajouter au panier</button>
                  </div>

                </div>
              </div>

            <?php } ?>

          </div>
        </div>
      </div>
    </div>
    <div class="swiper-pagination position-absolute text-center"></div>
  </section>
  <section id="smart-watches" class="product-store padding-large position-relative">
    <div class="container">
      <div class="row">
        <div class="display-header d-flex justify-content-between pb-3">
          <h2 class="display-7 text-dark text-uppercase">Smart Watches</h2>
          <div class="btn-right">
            <a href="shop.html" class="btn btn-medium btn-normal text-uppercase">Go to Shop</a>
          </div>
        </div>
        <div class="swiper product-watch-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="product-card position-relative">
                <div class="image-holder">
                  <img src="images/product-item6.jpg" alt="product-item" class="img-fluid">
                </div>
                <div class="cart-concern position-absolute">
                  <div class="cart-button d-flex">
                    <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline">
                        <use xlink:href="#cart-outline"></use>
                      </svg></a>
                  </div>
                </div>
                <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                  <h3 class="card-title text-uppercase">
                    <a href="#">Pink watch</a>
                  </h3>
                  <span class="item-price text-primary">$870</span>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-card position-relative">
                <div class="image-holder">
                  <img src="images/product-item7.jpg" alt="product-item" class="img-fluid">
                </div>
                <div class="cart-concern position-absolute">
                  <div class="cart-button d-flex">
                    <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline">
                        <use xlink:href="#cart-outline"></use>
                      </svg></a>
                  </div>
                </div>
                <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                  <h3 class="card-title text-uppercase">
                    <a href="#">Heavy watch</a>
                  </h3>
                  <span class="item-price text-primary">$680</span>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-card position-relative">
                <div class="image-holder">
                  <img src="images/product-item8.jpg" alt="product-item" class="img-fluid">
                </div>
                <div class="cart-concern position-absolute">
                  <div class="cart-button d-flex">
                    <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline">
                        <use xlink:href="#cart-outline"></use>
                      </svg></a>
                  </div>
                </div>
                <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                  <h3 class="card-title text-uppercase">
                    <a href="#">spotted watch</a>
                  </h3>
                  <span class="item-price text-primary">$750</span>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-card position-relative">
                <div class="image-holder">
                  <img src="images/product-item9.jpg" alt="product-item" class="img-fluid">
                </div>
                <div class="cart-concern position-absolute">
                  <div class="cart-button d-flex">
                    <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline">
                        <use xlink:href="#cart-outline"></use>
                      </svg></a>
                  </div>
                </div>
                <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                  <h3 class="card-title text-uppercase">
                    <a href="#">black watch</a>
                  </h3>
                  <span class="item-price text-primary">$650</span>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-card position-relative">
                <div class="image-holder">
                  <img src="images/product-item10.jpg" alt="product-item" class="img-fluid">
                </div>
                <div class="cart-concern position-absolute">
                  <div class="cart-button d-flex">
                    <a href="#" class="btn btn-medium btn-black">Add to Cart<svg class="cart-outline">
                        <use xlink:href="#cart-outline"></use>
                      </svg></a>
                  </div>
                </div>
                <div class="card-detail d-flex justify-content-between pt-3">
                  <h3 class="card-title text-uppercase">
                    <a href="#">black watch</a>
                  </h3>
                  <span class="item-price text-primary">$750</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-pagination position-absolute text-center"></div>
  </section>

</body>
</html>