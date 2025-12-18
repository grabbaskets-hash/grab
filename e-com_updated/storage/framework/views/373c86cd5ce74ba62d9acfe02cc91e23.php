
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>grabbasket - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Dark mode toggle removed -->
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f3f4f6;
    }
    .navbar {
      background: #232f3e;
      box-shadow: 0 2px 8px rgba(35,47,62,0.10);
      border-radius: 0 0 16px 16px;
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 2rem;
      color: #ff9900;
      letter-spacing: 2px;
      text-shadow: 0 2px 8px rgba(255,153,0,0.12);
    }
    .nav-link {
      color: #fff !important;
      font-weight: 500;
      border-radius: 12px;
      transition: background 0.2s;
    }
    .nav-link:hover {
      background: rgba(255,153,0,0.15);
      color: #ff9900 !important;
    }
    .hero-section {
      background: linear-gradient(90deg, #232f3e 0%, #37475a 100%);
      color: #fff;
      padding: 60px 0 40px 0;
      border-radius: 0 0 24px 24px;
      box-shadow: 0 4px 16px 0 rgba(35,47,62,0.10);
    }
    .hero-section h1 {
      font-size: 2.8rem;
      font-weight: 700;
      text-shadow: 0 2px 16px rgba(35,47,62,0.18);
    }
    .hero-section p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.95;
    }
    .search-bar {
      max-width: 500px;
      margin: 30px auto 0 auto;
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 2px 8px rgba(35,47,62,0.08);
      padding: 8px 16px;
    }
    .search-bar input {
      border-radius: 18px;
      padding: 10px 20px;
      border: 1px solid #ddd;
      background: #f3f4f6;
      font-size: 1rem;
    }
    .search-bar button {
      border-radius: 18px;
      padding: 10px 30px;
      background: #ff9900;
      color: #232f3e;
      border: none;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(255,153,0,0.10);
    }
    /* Promo tiles */
    .promo-tiles .tile { background:#fff; border-radius:16px; box-shadow:0 2px 10px rgba(35,47,62,0.08); padding:18px; display:flex; gap:12px; align-items:center; transition:transform .2s, box-shadow .2s; }
    .promo-tiles .tile:hover { transform: translateY(-3px); box-shadow:0 6px 18px rgba(35,47,62,0.12); }
    .promo-tiles .icon { width:44px; height:44px; border-radius:50%; display:grid; place-items:center; background:#f3f4f6; color:#232f3e; }
    /* Product shelf */
    .shelf { background:#fff; border-radius:16px; padding:12px; position:relative; box-shadow:0 2px 8px rgba(35,47,62,0.08); }
    .shelf-track { display:grid; grid-auto-flow:column; grid-auto-columns:180px; gap:12px; overflow-x:auto; padding:8px 0; scroll-snap-type:x mandatory; }
    .shelf-track::-webkit-scrollbar { height:8px; }
    .shelf-track::-webkit-scrollbar-thumb { background: rgba(35,47,62,0.2); border-radius:8px; }
    .shelf-item { scroll-snap-align:start; }
    .shelf .nav-btn { position:absolute; top:50%; transform:translateY(-50%); width:36px; height:36px; border:none; border-radius:50%; background:#232f3e; color:#ff9900; display:grid; place-items:center; box-shadow:0 4px 12px rgba(35,47,62,0.2); }
    .shelf .nav-prev { left:-10px; }
    .shelf .nav-next { right:-10px; }
    /* Trust badges */
    .trust-badges .badge { background:#fff; border-radius:16px; padding:18px; text-align:center; box-shadow:0 2px 8px rgba(35,47,62,0.08); }
    .categories-section {
      background: #fff;
      padding: 40px 0;
      border-radius: 24px;
      margin-top: -24px;
      box-shadow: 0 2px 8px rgba(35,47,62,0.08);
    }
    .categories-section h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 30px;
      color: #232f3e;
    }
    .category-card {
      background: #f3f4f6;
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(35,47,62,0.04);
      transition: box-shadow 0.2s, transform 0.2s;
    }
    .category-card:hover {
      box-shadow: 0 4px 16px rgba(255,153,0,0.18);
      transform: translateY(-4px) scale(1.03);
    }
    .category-card img {
      height: 80px;
      object-fit: cover;
      margin-bottom: 10px;
      border-radius: 16px;
      box-shadow: 0 12px 32px rgba(35,47,62,0.22), 0 2px 0 #fff inset, 0 0 0 4px #ff990033;
      transform: perspective(600px) rotateY(-18deg) scale(1.12) rotateX(6deg);
      transition: transform 0.4s cubic-bezier(.25,.8,.25,1), box-shadow 0.4s;
    }
    .category-card:hover img {
      transform: perspective(600px) rotateY(18deg) scale(1.18) rotateX(-6deg);
      box-shadow: 0 24px 48px rgba(255,153,0,0.28), 0 4px 0 #fff inset, 0 0 0 6px #ff9900aa;
    }
    .products-section {
      padding: 40px 0;
    }
    .products-section h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 30px;
      color: #232f3e;
    }
    .product-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(35,47,62,0.04);
      transition: box-shadow 0.2s, transform 0.2s;
      background: #fff;
    }
    .product-card:hover {
      box-shadow: 0 4px 16px rgba(255,153,0,0.18);
      transform: translateY(-4px) scale(1.03);
    }
    .product-card img {
      height: 180px;
      object-fit: cover;
      border-radius: 24px 24px 0 0;
      box-shadow: 0 16px 40px rgba(35,47,62,0.18), 0 0 0 4px #ff9900aa;
      transform: perspective(800px) rotateY(-10deg) scale(1.08) rotateX(4deg);
      transition: transform 0.4s cubic-bezier(.25,.8,.25,1), box-shadow 0.4s;
    }
    .product-card:hover img {
      transform: perspective(800px) rotateY(10deg) scale(1.13) rotateX(-4deg);
      box-shadow: 0 32px 64px rgba(255,153,0,0.22), 0 0 0 8px #ff9900cc;
    }
    .product-card .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #232f3e;
    }
    .product-card .card-text {
      color: #555;
      font-size: 0.95rem;
    }
    .product-card .btn {
      border-radius: 18px;
      font-weight: 600;
      background: #ff9900;
      color: #232f3e;
      border: none;
      box-shadow: 0 2px 8px rgba(255,153,0,0.10);
    }
    .product-card .btn:hover {
      background: #232f3e;
      color: #ff9900;
    }
    footer {
      background: #232f3e;
      color: #fff;
      padding: 40px 0 20px 0;
      border-radius: 16px 16px 0 0;
      box-shadow: 0 -2px 8px rgba(35,47,62,0.10);
    }
    footer a {
      color: #ff9900;
      text-decoration: none;
    }
    footer a:hover {
      color: #232f3e;
    }
  </style>
</head>
<body>
  <?php echo $__env->make('components.chatbot-widget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php if(session('success')): ?>
    <div class="alert alert-success text-center mt-3 mb-0" role="alert">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand" href="/">grabbasket</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?php echo e(route('buyer.dashboard')); ?>">Shop</a></li>
          <?php if(auth()->guard()->check()): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(route('cart.index')); ?>">Cart</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(route('wishlist.index')); ?>">Wishlist</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo e(route('orders.track')); ?>">Orders</a></li>
          <li class="nav-item">
            <?php if (isset($component)) { $__componentOriginal6541145ad4a57bfb6e6f221ba77eb386 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notification-bell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('notification-bell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386)): ?>
<?php $attributes = $__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386; ?>
<?php unset($__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6541145ad4a57bfb6e6f221ba77eb386)): ?>
<?php $component = $__componentOriginal6541145ad4a57bfb6e6f221ba77eb386; ?>
<?php unset($__componentOriginal6541145ad4a57bfb6e6f221ba77eb386); ?>
<?php endif; ?>
          </li>
          <?php endif; ?>
          <?php if(session('success')): ?>
            <?php
                $user = Auth::user();
                $gender = $user ? ($user->sex ?? 'other') : 'other';
                $genderGreeting = match($gender) {
                    'male' => 'Mr. ' . $user->name,
                    'female' => 'Ms. ' . $user->name,
                    default => $user->name ?? 'User'
                };
            ?>
            <li class="nav-item"><span class="nav-link fw-bold text-success">Welcome, <?php echo e($genderGreeting); ?>!</span></li>
            <li class="nav-item">
              <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link btn btn-link p-0" style="color:inherit; text-decoration:none;">Logout</button>
              </form>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Floating Menu Button -->
  <button type="button" class="btn btn-lg btn-warning shadow position-fixed" style="bottom:32px;right:32px;z-index:1050;border-radius:50%;width:64px;height:64px;display:flex;align-items:center;justify-content:center;" data-bs-toggle="modal" data-bs-target="#categoryMenuModal" title="Open category menu">
    <span class="material-icons" style="font-size:2rem;">menu</span>
  </button>

  <!-- Category Menu Modal -->
  <div class="modal fade" id="categoryMenuModal" tabindex="-1" aria-labelledby="categoryMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-xl">
        <div class="modal-header bg-indigo-50 rounded-top-xl">
          <h5 class="modal-title text-indigo-700" id="categoryMenuModalLabel">Browse Categories</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php echo $__env->make('components.category-menu', ['categories' => $categories], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
      </div>
    </div>
  </div>
  <!-- Hero Section with Carousel -->
  <section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="py-5" style="background: linear-gradient(90deg,#232f3e,#37475a);">
            <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div class="text-white">
                <?php if(auth()->guard()->check()): ?>
                  <?php
                      $user = Auth::user();
                      $gender = $user->sex ?? 'other';
                      $personalGreeting = match($gender) {
                          'male' => "Welcome back, Mr. {$user->name}!",
                          'female' => "Welcome back, Ms. {$user->name}!",
                          default => "Welcome back, {$user->name}!"
                      };
                  ?>
                  <div class="alert alert-info mb-3" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;">
                    <?php echo e($personalGreeting); ?> Ready to shop today?
                  </div>
                <?php endif; ?>
                <h1 class="display-6 fw-bold mb-2">Big Savings Festival</h1>
                <p class="mb-3">Top deals across electronics, fashion, home & more</p>
                <form class="search-bar d-flex">
                  <input class="form-control me-2" type="search" placeholder="Search products, brands..." aria-label="Search">
                  <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
                </form>
              </div>
              <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80" class="rounded shadow hero-3d-img" alt="Cozy living room with a comfortable sofa and soft lighting creating a warm inviting atmosphere. The space is tidy and modern with decorative plants and a relaxed peaceful mood." style="height:220px;width:520px;object-fit:cover;border-radius:24px;box-shadow:0 16px 48px #232f3e44,0 0 0 8px #ff9900cc;transform:perspective(900px) rotateY(-12deg) scale(1.08) rotateX(6deg);transition:transform 0.4s,box-shadow 0.4s;">
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="py-5" style="background: linear-gradient(90deg,#232f3e,#2d3a4a);">
            <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div class="text-white">
                <h2 class="h1 fw-bold mb-2">Fashion Fiesta</h2>
                <p class="mb-3">Trendy picks with exciting offers</p>
                <a href="<?php echo e(route('buyer.dashboard')); ?>" class="btn btn-light text-dark">Shop Now</a>
              </div>
              <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=800&q=80" class="rounded shadow hero-3d-img" alt="Fashion Banner" style="height:220px;width:520px;object-fit:cover;border-radius:24px;box-shadow:0 16px 48px #232f3e44,0 0 0 8px #ff9900cc;transform:perspective(900px) rotateY(-12deg) scale(1.08) rotateX(6deg);transition:transform 0.4s,box-shadow 0.4s;">
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="py-5" style="background: linear-gradient(90deg,#232f3e,#1f2a35);">
            <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
              <div class="text-white">
                <h2 class="h1 fw-bold mb-2">Home Essentials</h2>
                <p class="mb-3">Upgrade your space with top-rated products</p>
                <a href="<?php echo e(route('buyer.dashboard')); ?>" class="btn btn-warning" style="background:#ff9900;color:#232f3e;">Explore</a>
              </div>
              <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=800&q=80" class="rounded shadow hero-3d-img" alt="Electronics Banner" style="height:220px;width:520px;object-fit:cover;border-radius:24px;box-shadow:0 16px 48px #232f3e44,0 0 0 8px #ff9900cc;transform:perspective(900px) rotateY(-12deg) scale(1.08) rotateX(6deg);transition:transform 0.4s,box-shadow 0.4s;">
            </div>
          </div>
        </div>
      </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" title="Previous slide">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" title="Next slide">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- Promo Highlights -->
  <section class="py-3">
    <div class="container promo-tiles">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="tile">
            <div class="icon"><i class="bi bi-lightning-charge-fill"></i></div>
            <div>
              <div class="fw-bold">Lightning Deals</div>
              <small>Grab them before they’re gone</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="tile">
            <div class="icon"><i class="bi bi-bag-check-fill"></i></div>
            <div>
              <div class="fw-bold">Assured Quality</div>
              <small>Trusted by millions</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="tile">
            <div class="icon"><i class="bi bi-truck"></i></div>
            <div>
              <div class="fw-bold">Fast Delivery</div>
              <small>Speedy doorstep service</small>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="tile">
            <div class="icon"><i class="bi bi-arrow-repeat"></i></div>
            <div>
              <div class="fw-bold">Easy Returns</div>
              <small>Hassle-free process</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Section -->
  <section class="categories-section">
    <div class="container">
      <h2 class="text-center mb-4" style="font-size:2.2rem;font-weight:800;letter-spacing:1px;text-shadow:0 2px 12px #232f3e22;">Shop by Category</h2>
      <?php
        $user = Auth::user();
        $filteredCategories = $categories;
        if ($user && isset($user->sex)) {
          $sex = strtolower($user->sex);
          $filteredCategories = $categories->filter(function($cat) use ($sex) {
            $name = strtolower($cat->name);
            if ($sex === 'female') {
              return str_contains($name, 'women') || str_contains($name, 'beauty') || str_contains($name, 'fashion');
            } elseif ($sex === 'male') {
              return str_contains($name, 'men') || str_contains($name, 'electronics') || str_contains($name, 'sports');
            }
            return true;
          });
        }
      ?>
      <?php $__currentLoopData = $filteredCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-3">
              <?php
                $modelImages = [
                  'FASHION & CLOTHING' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
                  'ELECTRONICS' => 'https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=400&q=80',
                  'HOME' => 'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=400&q=80',
                  'BEAUTY' => 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=400&q=80',
                  'SPORTS' => 'https://images.unsplash.com/photo-1519864600265-abb23847ef2c?auto=format&fit=crop&w=400&q=80',
                  'KIDS' => 'https://images.unsplash.com/photo-1503457574465-0ec62fae31a0?auto=format&fit=crop&w=400&q=80',
                  'FOOD' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80',
                  'BOOKS' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80',
                  'JEWELLERY' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=400&q=80',
                  'GROCERY' => 'https://images.unsplash.com/photo-1502741338009-cac2772e18bc?auto=format&fit=crop&w=400&q=80',
                  'TOYS' => 'https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=400&q=80',
                  'FURNITURE' => 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=400&q=80',
                  'MOBILE' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=400&q=80',
                  'LAPTOPS' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=400&q=80',
                  'SHOES' => 'https://images.unsplash.com/photo-1519864600265-abb23847ef2c?auto=format&fit=crop&w=400&q=80',
                  'WATCHES' => 'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=400&q=80',
                  'BAGS' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=400&q=80',
                  'ACCESSORIES' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
                  'HEALTH' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80',
                  'AUTOMOTIVE' => 'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=400&q=80',
                ];
                $catKey = strtoupper($category->name);
                $img = $category->image ?? ($modelImages[$catKey] ?? 'https://via.placeholder.com/80');
              ?>
              <img src="<?php echo e($img); ?>" alt="<?php echo e($category->name); ?>" class="rounded shadow" style="height:70px;width:70px;object-fit:cover;box-shadow:0 8px 32px #ff9900cc,0 0 0 4px #fff;">
              <h4 class="mb-0" style="font-weight:800;letter-spacing:1px;"><?php echo e($category->name); ?></h4>
              <a href="<?php echo e(route('buyer.productsByCategory', $category->id)); ?>" class="btn btn-outline-primary ms-auto">View All</a>
            </div>
          <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
            <?php
              $catProducts = $products->where('category_id', $category->id);
              if ($user && isset($user->sex)) {
                $sex = strtolower($user->sex);
                $catProducts = $catProducts->filter(function($prod) use ($sex) {
                  $cat = strtolower(optional($prod->category)->name ?? '');
                  if ($sex === 'female') {
                    return str_contains($cat, 'women') || str_contains($cat, 'beauty') || str_contains($cat, 'fashion');
                  } elseif ($sex === 'male') {
                    return str_contains($cat, 'men') || str_contains($cat, 'electronics') || str_contains($cat, 'sports');
                  }
                  return true;
                });
              }
            ?>
            <?php $__empty_1 = true; $__currentLoopData = $catProducts->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="col">
                <div class="card product-card h-100">
                  <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200'); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                  <div class="card-body d-flex flex-column">
                    <h6 class="card-title"><?php echo e($product->name); ?></h6>
                    <span class="fw-bold">₹<?php echo e($product->price); ?></span>
                    <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="mt-2 d-flex align-items-center">
                      <?php echo csrf_field(); ?>
                      <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                      <input type="number" name="quantity" min="1" value="1" class="form-control me-2" style="width:70px;" required>
                      <button type="submit" class="btn btn-primary flex-grow-1">Add</button>
                    </form>
                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mt-2">Login</a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <div class="col"><div class="text-muted">No products in this category.</div></div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>

  <!-- Products Section -->
  <section class="products-section">
    <div class="container">
      <?php
        $items = ($products instanceof \Illuminate\Pagination\LengthAwarePaginator) ? collect($products->items()) : collect($products);
        $flashSale = $items->where('is_flash_sale', true)->take(8);
        $deals = $items->sortByDesc('discount')->take(12);
        $trending = $items->take(12);
        $freeDelivery = $items->filter(fn($p) => (int)($p->delivery_charge ?? 0) === 0)->take(12);
      ?>

      <?php if($flashSale->count()): ?>
      <div class="mb-4">
        <h2 class="mb-3" style="color:#ff0033;"><i class="bi bi-lightning-charge-fill"></i> Flash Sale</h2>
        <div class="shelf" style="border:2px solid #ff0033;box-shadow:0 4px 24px rgba(255,0,51,0.08);">
          <button class="nav-btn nav-prev" onclick="scrollShelf('flash',-1)" style="background:#ff0033;color:#fff;" title="Scroll left"><i class="bi bi-chevron-left"></i></button>
          <div id="shelf-flash" class="shelf-track">
            <?php $__currentLoopData = $flashSale; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="shelf-item">
                <div class="card product-card h-100 border-danger">
                  <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200'); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                  <div class="card-body d-flex flex-column">
                    <div class="small text-danger">Flash Sale! <?php echo e((int)($product->discount ?? 0)); ?>% off</div>
                    <h6 class="card-title mt-1"><?php echo e(\Illuminate\Support\Str::limit($product->name, 40)); ?></h6>
                    <div class="mt-auto">
                      <span class="fw-bold">₹<?php echo e($product->price); ?></span>
                      <?php if(auth()->guard()->check()): ?>
                      <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="mt-2 d-flex align-items-center">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <input type="number" name="quantity" min="1" value="1" class="form-control me-2" style="width:70px;" required>
                        <button type="submit" class="btn btn-danger flex-grow-1">Add to Cart</button>
                      </form>
                      <?php else: ?>
                      <a href="<?php echo e(route('login')); ?>" class="btn btn-danger w-100 mt-2">Login</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <button class="nav-btn nav-next" onclick="scrollShelf('flash',1)" style="background:#ff0033;color:#fff;" title="Scroll right"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>
      <?php endif; ?>

      <div class="mb-4">
        <h2 class="mb-3">Deals of the Day</h2>
        <div class="shelf">
          <button class="nav-btn nav-prev" onclick="scrollShelf('deals',-1)" title="Scroll left"><i class="bi bi-chevron-left"></i></button>
          <div id="shelf-deals" class="shelf-track">
            <?php $__currentLoopData = $deals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="shelf-item">
                <div class="card product-card h-100">
                  <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200'); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                  <div class="card-body d-flex flex-column">
                    <div class="small text-muted">Up to <?php echo e((int)($product->discount ?? 0)); ?>% off</div>
                    <h6 class="card-title mt-1"><?php echo e(\Illuminate\Support\Str::limit($product->name, 40)); ?></h6>
                    <div class="mt-auto">
                      <span class="fw-bold">₹<?php echo e($product->price); ?></span>
                      <?php if(auth()->guard()->check()): ?>
                      <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="mt-2 d-flex align-items-center">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <input type="number" name="quantity" min="1" value="1" class="form-control me-2" style="width:70px;" required>
                        <button type="submit" class="btn btn-primary flex-grow-1">Add</button>
                      </form>
                      <?php else: ?>
                      <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mt-2">Login</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <button class="nav-btn nav-next" onclick="scrollShelf('deals',1)" title="Scroll right"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>

      <div class="mb-4">
        <h2 class="mb-3">Trending Now</h2>
        <div class="shelf">
          <button class="nav-btn nav-prev" onclick="scrollShelf('trend',-1)" title="Scroll left"><i class="bi bi-chevron-left"></i></button>
          <div id="shelf-trend" class="shelf-track">
            <?php $__currentLoopData = $trending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="shelf-item">
                <div class="card product-card h-100">
                  <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200'); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                  <div class="card-body d-flex flex-column">
                    <h6 class="card-title"><?php echo e(\Illuminate\Support\Str::limit($product->name, 40)); ?></h6>
                    <div class="mt-auto">
                      <span class="fw-bold">₹<?php echo e($product->price); ?></span>
                      <?php if(auth()->guard()->check()): ?>
                      <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="mt-2 d-flex align-items-center">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <input type="number" name="quantity" min="1" value="1" class="form-control me-2" style="width:70px;" required>
                        <button type="submit" class="btn btn-primary flex-grow-1">Add</button>
                      </form>
                      <?php else: ?>
                      <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mt-2">Login</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
          <button class="nav-btn nav-next" onclick="scrollShelf('trend',1)" title="Scroll right"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>

      <div class="mb-4">
        <h2 class="mb-3">Free Delivery Picks</h2>
        <div class="shelf">
          <button class="nav-btn nav-prev" onclick="scrollShelf('free',-1)" title="Scroll left"><i class="bi bi-chevron-left"></i></button>
          <div id="shelf-free" class="shelf-track">
            <?php $__empty_1 = true; $__currentLoopData = $freeDelivery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="shelf-item">
                <div class="card product-card h-100">
                  <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200'); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                  <div class="card-body d-flex flex-column">
                    <div class="small text-success">Free Delivery</div>
                    <h6 class="card-title"><?php echo e(\Illuminate\Support\Str::limit($product->name, 40)); ?></h6>
                    <div class="mt-auto">
                      <span class="fw-bold">₹<?php echo e($product->price); ?></span>
                      <?php if(auth()->guard()->check()): ?>
                      <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="mt-2 d-flex align-items-center">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                        <input type="number" name="quantity" min="1" value="1" class="form-control me-2" style="width:70px;" required>
                        <button type="submit" class="btn btn-primary flex-grow-1">Add</button>
                      </form>
                      <?php else: ?>
                      <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 mt-2">Login</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <div class="text-muted">No free delivery picks right now.</div>
            <?php endif; ?>
          </div>
          <button class="nav-btn nav-next" onclick="scrollShelf('free',1)" title="Scroll right"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust Badges & Brand Strip -->
  <section class="py-4">
    <div class="container">
      <div class="row g-3 trust-badges">
        <div class="col-6 col-md-3">
          <div class="badge">
            <div class="display-6 mb-2" style="color:#ff9900;"><i class="bi bi-shield-lock-fill"></i></div>
            <div class="fw-bold">Secure Payments</div>
            <small>Protected checkout</small>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="badge">
            <div class="display-6 mb-2" style="color:#ff9900;"><i class="bi bi-truck"></i></div>
            <div class="fw-bold">Fast Delivery</div>
            <small>Across the country</small>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="badge">
            <div class="display-6 mb-2" style="color:#ff9900;"><i class="bi bi-arrow-counterclockwise"></i></div>
            <div class="fw-bold">Easy Returns</div>
            <small>7-day return policy</small>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="badge">
            <div class="display-6 mb-2" style="color:#ff9900;"><i class="bi bi-headset"></i></div>
            <div class="fw-bold">24x7 Support</div>
            <small>We’re here to help</small>
          </div>
        </div>
      </div>
      <div class="mt-3 p-3 rounded" style="background:#fff; box-shadow: 0 2px 8px rgba(35,47,62,0.08);">
        <div class="d-flex flex-wrap justify-content-center gap-4 align-items-center">
          <span class="text-muted">Top Brands:</span>
          <span class="fw-semibold" style="color:#232f3e;">BrandOne</span>
          <span class="fw-semibold" style="color:#232f3e;">BrandTwo</span>
          <span class="fw-semibold" style="color:#232f3e;">BrandThree</span>
          <span class="fw-semibold" style="color:#232f3e;">BrandFour</span>
          <span class="fw-semibold" style="color:#232f3e;">BrandFive</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-3 mb-md-0">
          <h5>grabbasket</h5>
          <p>© <?php echo e(date('Y')); ?> grabbasket. All rights reserved.</p>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
          <h6>Quick Links</h6>
          <ul class="list-unstyled">
            <li><a href="/">Home</a></li>
            <li><a href="<?php echo e(route('buyer.dashboard')); ?>">Shop</a></li>
            <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
            <li>
              <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-link p-0" style="color:inherit; text-decoration:none;">Logout</button>
              </form>
            </li>
          </ul>
        </div>
        <div class="col-md-4">
          <h6>Follow Us</h6>
          <div class="d-flex gap-3">
            <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-light"><i class="bi bi-twitter"></i></a>
            <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-light"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function scrollShelf(key, dir) {
      const el = document.getElementById('shelf-'+key);
      if (!el) return;
      const amount = 300 * (dir || 1);
      el.scrollBy({ left: amount, behavior: 'smooth' });
    }
  </script>
</body>
</html>
                                                  <?php /**PATH E:\grab1\e-commerce project\resources\views/index.blade.php ENDPATH**/ ?>