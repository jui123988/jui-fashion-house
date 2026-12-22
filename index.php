<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUI FASHION HOUSE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body { background: #fffafa; }
        .navbar-brand { font-weight: bold; color: #c2185b; }
        .hero { background: #fce4ec; padding: 45px 15px; text-align: center; }
        .product-card { height: 100%; }
        .product-card img { height: 220px; object-fit: cover; }
        .product-card .card-body { display: flex; flex-direction: column; }
        .product-card .btn { margin-top: 6px; }
        .section-title { text-align: center; margin: 35px 0 25px; }
        .price { color: #c2185b; font-weight: bold; }
        #backToTop { position: fixed; bottom: 20px; right: 20px; display: none; z-index: 1000; }
        .wishlist-active { background: #c2185b !important; color: white !important; }
        footer { background: #222; color: white; padding: 25px; text-align: center; margin-top: 40px; }

        #cartModal .modal-footer {
    display: flex !important;
    justify-content: space-between;
}

#cartModal .modal-footer a {
    display: inline-block !important;
    visibility: visible !important;
}
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">JUI FASHION HOUSE</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#shop">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>

            <button class="btn btn-outline-danger ms-lg-3 mt-2 mt-lg-0" data-bs-toggle="modal" data-bs-target="#cartModal">
                Cart (<span id="cartCount">0</span>)
            </button>

            <button class="btn btn-outline-dark ms-lg-2 mt-2 mt-lg-0" data-bs-toggle="modal" data-bs-target="#wishlistModal">
                Wishlist (<span id="wishlistCount">0</span>)
            </button>
        </div>
    </div>
</nav>

<!-- IMAGE SLIDER -->
<section id="home">
    <div id="fashionSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#fashionSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#fashionSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#fashionSlider" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero">
                    <h1>Welcome to JUI FASHION HOUSE</h1>
                    <h4>Wear Your Happiness ❤️</h4>
                    <p>Discover Your Favourite Fashion</p>
                    <a href="#shop" class="btn btn-danger">Shop Now</a>
                </div>
            </div>

            <div class="carousel-item">
                <div class="hero">
                    <h1>New Fashion Collection</h1>
                    <h4>Style That Makes You Special</h4>
                    <a href="#shop" class="btn btn-danger">Explore Now</a>
                </div>
            </div>

            <div class="carousel-item">
                <div class="hero">
                    <h1>Special Offers</h1>
                    <h4>Find Your Favourite Products</h4>
                    <a href="#shop" class="btn btn-danger">Shop Now</a>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#fashionSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#fashionSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- SHOP -->
<section class="container" id="shop">
    <h2 class="section-title">Our Fashion Collection</h2>

    <!-- SEARCH AND FILTER -->
    <div class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" id="searchInput" class="form-control" placeholder="Search Dress, Shoes, Bags...">
        </div>

        <div class="col-md-4">
            <select id="categoryFilter" class="form-select">
                <option value="all">All Categories</option>
                <option value="dress">Dress</option>
                <option value="three-piece">Three Piece</option>
                <option value="bag">Bags</option>
                <option value="shoes">Shoes</option>
            </select>
        </div>

        <div class="col-md-3">
            <select id="priceFilter" class="form-select">
                <option value="all">All Prices</option>
                <option value="500">Under ৳500</option>
                <option value="1000">Under ৳1000</option>
                <option value="2000">Under ৳2000</option>
            </select>
        </div>
    </div>

    <!-- PRODUCTS -->
    <div class="row g-4" id="productList">

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="women dress" data-category="dress" data-price="850">
                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500" class="card-img-top" alt="Women Dress">
                <div class="card-body">
                    <h5>Women Dress</h5>
                    <p class="price">৳850</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="party dress" data-category="dress" data-price="1200">
                <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=500" class="card-img-top" alt="Party Dress">
                <div class="card-body">
                    <h5>Party Dress</h5>
                    <p class="price">৳1200</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="three piece" data-category="three-piece" data-price="1500">
                <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500" class="card-img-top" alt="Three Piece">
                <div class="card-body">
                    <h5>Three Piece</h5>
                    <p class="price">৳1500</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="cotton three piece" data-category="three-piece" data-price="950">
                <img src="https://images.unsplash.com/photo-1742800788220-1e42256d6022?auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="Cotton Three Piece">
                <div class="card-body">
                    <h5>Cotton Three Piece</h5>
                    <p class="price">৳950</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="ladies handbag" data-category="bag" data-price="650">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=500" class="card-img-top" alt="Ladies Handbag">
                <div class="card-body">
                    <h5>Ladies Handbag</h5>
                    <p class="price">৳650</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="fashion bag" data-category="bag" data-price="450">
                <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=500" class="card-img-top" alt="Fashion Bag">
                <div class="card-body">
                    <h5>Fashion Bag</h5>
                    <p class="price">৳450</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="ladies shoes" data-category="shoes" data-price="1100">
                <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=500" class="card-img-top" alt="Ladies Shoes">
                <div class="card-body">
                    <h5>Ladies Shoes</h5>
                    <p class="price">৳1100</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 product-item">
            <div class="card product-card" data-name="fashion shoes" data-category="shoes" data-price="800">
                <img src="https://images.unsplash.com/photo-1515347619252-60a4bf4fff4f?w=500" class="card-img-top" alt="Fashion Shoes">
                <div class="card-body">
                    <h5>Fashion Shoes</h5>
                    <p class="price">৳800</p>
                    <button class="btn btn-danger cart-btn">Add to Cart</button>
                    <button class="btn btn-outline-danger wishlist-btn">♡ Wishlist</button>
                    <button class="btn btn-outline-dark details-btn">View Details</button>
                </div>
            </div>
        </div>

    </div>

    <p id="noProducts" class="text-center text-danger mt-4" style="display:none;">
        No Products Found!
    </p>
</section>
   
<!-- CONTACT FORM -->
<section class="container my-5" id="contact">
    <h2 class="section-title">Contact Us</h2>

    <form id="contactForm" action="save_message.php" method="POST" class="mx-auto" style="max-width:600px;">

        <input type="text" name="customer_name" id="customerName" class="form-control mb-3" placeholder="Enter Your Name" required>

        <input type="email" name="email" id="customerEmail" class="form-control mb-3" placeholder="Enter Your Email" required>

        <textarea name="message" id="customerMessage" class="form-control mb-3" rows="4" placeholder="Write Your Message" required></textarea>

        <button type="submit" class="btn btn-danger w-100">Send Message</button>

    </form>
</section>


<!-- CART MODAL -->
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Your Cart</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul id="cartItems" class="list-group"></ul>
                <h5 class="mt-3">Total: ৳<span id="cartTotal">0</span></h5>
            </div>
                <div class="modal-footer">
    <button class="btn btn-danger" id="clearCartBtn"> Clear Cart </button>

            <button type="button" id="checkoutBtn" class="btn btn-success">
             Proceed to Checkout
            </button>
        </div>
     </div>
    </div>
</div>

<!-- WISHLIST MODAL -->
<div class="modal fade" id="wishlistModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">My Wishlist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul id="wishlistItems" class="list-group"></ul>
            </div>
        </div>
    </div>
</div>

<!-- PRODUCT DETAILS MODAL -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsTitle">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img id="detailsImage" src="" alt="Product" class="img-fluid mb-3">
                <h5 id="detailsPrice"></h5>
                <p>Beautiful fashion collection from JUI FASHION HOUSE.</p>
            </div>
        </div>
    </div>
</div>

<footer>
    <h5>JUI FASHION HOUSE</h5>
    <p>Wear Your Happiness ❤️</p>
    <p>© 2026 JUI FASHION HOUSE. All Rights Reserved.</p>
</footer>

<button id="backToTop" class="btn btn-danger">↑ Top</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>