<div class="hero-section text-center rounded mb-4">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Welcome to Animal Care</h1>
        <p class="lead mb-4">Providing the best care for your beloved pets with quality products and expert advice.</p>
        <?php if (!($isLoggedIn ?? false)): ?>
            <a href="/register" class="btn btn-primary btn-lg px-4 me-2">
                <i class="fas fa-user-plus"></i> Join Now
            </a>
            <a href="/products" class="btn btn-outline-light btn-lg px-4">
                <i class="fas fa-shopping-cart"></i> Shop Products
            </a>
        <?php else: ?>
            <a href="/products" class="btn btn-primary btn-lg px-4 me-2">
                <i class="fas fa-shopping-cart"></i> Browse Products
            </a>
            <a href="/dashboard" class="btn btn-outline-light btn-lg px-4">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (isset($success) && $success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($error) && $error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Animal Care Tips -->
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-lightbulb animal-icon"></i> Animal Care Tips</h2>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-dog text-primary"></i> Dog Care</h5>
                <p class="card-text">Regular exercise, proper nutrition, and regular vet checkups are essential for your dog's health.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Daily walks and playtime</li>
                    <li><i class="fas fa-check text-success"></i> High-quality dog food</li>
                    <li><i class="fas fa-check text-success"></i> Regular grooming</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-cat text-primary"></i> Cat Care</h5>
                <p class="card-text">Cats need mental stimulation, proper litter box maintenance, and regular veterinary care.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Clean litter box daily</li>
                    <li><i class="fas fa-check text-success"></i> Interactive toys</li>
                    <li><i class="fas fa-check text-success"></i> Annual vet visits</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-dove text-primary"></i> Bird Care</h5>
                <p class="card-text">Birds require spacious cages, varied diets, and social interaction for their well-being.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Clean water daily</li>
                    <li><i class="fas fa-check text-success"></i> Regular cage cleaning</li>
                    <li><i class="fas fa-check text-success"></i> Social interaction</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Products Section (only shown on products page) -->
<?php if (($page ?? '') === 'products' && isset($products)): ?>
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-shopping-cart animal-icon"></i> Our Products</h2>
        <p class="lead mb-4">High-quality products for all your pet care needs.</p>
    </div>
    
    <?php foreach ($products as $product): ?>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h4 text-primary"><?= htmlspecialchars($product['price']) ?></span>
                        <?php if ($isLoggedIn ?? false): ?>
                            <button class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        <?php else: ?>
                            <a href="/login" class="btn btn-outline-primary">
                                <i class="fas fa-sign-in-alt"></i> Login to Buy
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php elseif (($page ?? '') === 'home'): ?>
<!-- Featured Products -->
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-star animal-icon"></i> Featured Products</h2>
        <p class="lead mb-4">Check out some of our most popular pet care products.</p>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=300&h=200&fit=crop" class="card-img-top" alt="Premium Dog Food">
            <div class="card-body">
                <h5 class="card-title">Premium Dog Food</h5>
                <p class="card-text">High-quality nutrition for your furry friend with all essential nutrients.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 text-primary">$29.99</span>
                    <a href="/products" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=300&h=200&fit=crop" class="card-img-top" alt="Cat Toys Set">
            <div class="card-body">
                <h5 class="card-title">Cat Toys Set</h5>
                <p class="card-text">Interactive toys to keep your cat entertained and mentally stimulated.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 text-primary">$19.99</span>
                    <a href="/products" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?w=300&h=200&fit=crop" class="card-img-top" alt="Pet Grooming Kit">
            <div class="card-body">
                <h5 class="card-title">Pet Grooming Kit</h5>
                <p class="card-text">Complete grooming tools for all pet types to keep them looking their best.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 text-primary">$34.99</span>
                    <a href="/products" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us -->
<div class="row mb-5">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-heart animal-icon"></i> Why Choose Animal Care?</h2>
    </div>
    <div class="col-md-3">
        <div class="text-center p-3">
            <i class="fas fa-award fa-3x text-primary mb-3"></i>
            <h5>Quality Products</h5>
            <p>All our products are carefully selected for quality and safety.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-3">
            <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
            <h5>Fast Shipping</h5>
            <p>Get your pet supplies delivered quickly to your doorstep.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-3">
            <i class="fas fa-headset fa-3x text-primary mb-3"></i>
            <h5>Expert Support</h5>
            <p>Our team is always ready to help with pet care advice.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="text-center p-3">
            <i class="fas fa-hand-holding-usd fa-3x text-primary mb-3"></i>
            <h5>Best Prices</h5>
            <p>Competitive prices without compromising on quality.</p>
        </div>
    </div>
</div>
<?php endif; ?>