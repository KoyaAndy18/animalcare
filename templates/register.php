<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-container">
            <h2 class="text-center mb-4"><i class="fas fa-user-plus"></i> Join Animal Care</h2>
            
            <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success) && $success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="/register">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               placeholder="your@email.com" required>
                    </div>
                    <div class="form-text">
                        We'll never share your email with anyone else.
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="At least 8 characters" required>
                    </div>
                    <div class="form-text">
                        Password must be at least 8 characters long.
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               placeholder="Confirm your password" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="pet_type" class="form-label">What type of pet do you have? (Optional)</label>
                    <select class="form-select" id="pet_type" name="pet_type">
                        <option value="">Select pet type</option>
                        <option value="dog" <?= ($_POST['pet_type'] ?? '') === 'dog' ? 'selected' : '' ?>>Dog</option>
                        <option value="cat" <?= ($_POST['pet_type'] ?? '') === 'cat' ? 'selected' : '' ?>>Cat</option>
                        <option value="bird" <?= ($_POST['pet_type'] ?? '') === 'bird' ? 'selected' : '' ?>>Bird</option>
                        <option value="fish" <?= ($_POST['pet_type'] ?? '') === 'fish' ? 'selected' : '' ?>>Fish</option>
                        <option value="small_animal" <?= ($_POST['pet_type'] ?? '') === 'small_animal' ? 'selected' : '' ?>>Small Animal (Rabbit, Hamster, etc.)</option>
                        <option value="multiple" <?= ($_POST['pet_type'] ?? '') === 'multiple' ? 'selected' : '' ?>>Multiple Pets</option>
                        <option value="none" <?= ($_POST['pet_type'] ?? '') === 'none' ? 'selected' : '' ?>>No pet yet</option>
                        <option value="other" <?= ($_POST['pet_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" value="1" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="/terms" class="text-decoration-none">Terms of Service</a> and 
                        <a href="/privacy" class="text-decoration-none">Privacy Policy</a> *
                    </label>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter" value="1" checked>
                    <label class="form-check-label" for="newsletter">
                        Subscribe to our newsletter for pet care tips and special offers
                    </label>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="/login" class="text-decoration-none">Login here</a></p>
                </div>
            </form>
            
            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fas fa-star"></i> Benefits of Joining</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-check text-success"></i> Track your orders</li>
                            <li><i class="fas fa-check text-success"></i> Save favorite products</li>
                            <li><i class="fas fa-check text-success"></i> Get exclusive discounts</li>
                            <li><i class="fas fa-check text-success"></i> Receive pet care tips</li>
                            <li><i class="fas fa-check text-success"></i> Access to community forums</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>