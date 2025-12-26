<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>MK Luxury Bags</title>

  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>

<body>

<!-- ================= HEADER ================= -->
<header class="header">
  <div class="container header-content">
    
    <!-- Logo -->
    <div class="logo">MK</div>

    <!-- Navigation -->
    <nav class="nav">
      <a href="#">Home</a>
      <a href="#products-container">Bags</a>
      <a href="#">Collections</a>
      <a href="#">Contact</a>
    </nav>

    <!-- Right Buttons -->
    <div class="buttonss">

      <a href="{{ route('orders.index') }}" class="btn-orders">
        <i class="fa-solid fa-receipt"></i>
        My Orders
      </a>

      <!-- Cart -->
      <a href="{{ route('cart.view') }}" class="icon-link" aria-label="Cart">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="badge-count" id="cart-count">
          {{ \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity') ?? 0 }}
        </span>
      </a>

      <!-- Wishlist -->
      <a href="{{ route('wishlist.view') }}" class="icon-link" aria-label="Wishlist">
        <i class="fa-regular fa-heart"></i>
        <span class="badge-count" id="wishlist-count">
          {{ \App\Models\Wishlist::where('user_id', Auth::id())->count() ?? 0 }}
        </span>
      </a>

      @guest
        <a href="{{ route('login') }}" class="btn-gradient">Login</a>
      @endguest

      @auth
      <div class="user-greet">
        @if (Auth::user()->image)
        <a href="{{ route('user.page') }}">
          <img src="{{ asset('storage/' . Auth::user()->image) }}" class="profile-img">
        </a>
        @endif
        <span class="username-first_name">
          <a href="{{ route('user.page') }}">
            <strong>{{ Auth::user()->first_name ?? 'User' }}</strong>
          </a>
        </span>
      </div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-gradient">Logout</button>
      </form>
      @endauth

    </div>
  </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <p class="hero-eyebrow">
      <i class="fa-solid fa-bag-shopping"></i>
      Premium • Timeless • Crafted Elegance
    </p>

    <h1>Discover Your Signature Bag</h1>
    <p>
      From classic silhouettes to statement designs — crafted to elevate every look.
    </p>

    <div class="hero-actions">
      <a href="#products-container" class="btn-primary">
        <i class="fa-solid fa-bag-shopping"></i>
        Shop Bags
      </a>
      <a href="#products-container" class="btn-secondary">
        View Collection
      </a>
    </div>
  </div>
</section>

<!-- ================= FILTER BAR ================= -->
<div class="filter-sort-container">
  <div class="filter-group">
    <label class="filter-label" for="filter-category">Category</label>
    <select id="filter-category" class="filter-select">
      <option value="all">All</option>
      @foreach($categories as $cat)
        <option value="{{ strtolower($cat->category_name) }}">
          {{ $cat->category_name }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="filter-group">
    <label class="filter-label" for="sort-products">Sort</label>
    <select id="sort-products" class="filter-select">
      <option value="featured">Featured</option>
      <option value="newest">Newest</option>
      <option value="highlow">Price: High–Low</option>
      <option value="lowhigh">Price: Low–High</option>
    </select>
  </div>
</div>

<!-- ================= PRODUCT GRID ================= -->
<div id="products-container" class="product-grid"></div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <p>&copy; 2025 MK Luxury</p>
  <div class="social-icons">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('JS/user/loadproduct.js') }}"></script>

</body>
</html>
