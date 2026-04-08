<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="form-container">
            <h2 class="text-center mb-4"><i class="fas fa-sign-in-alt"></i> Login to Animal Care</h2>
            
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
            
            <form method="POST" action="/login">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               placeholder="your@email.com" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Enter your password" required>
                    </div>
                    <div class="form-text">
                        <a href="/forgot-password" class="text-decoration-none">Forgot password?</a>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="/register" class="text-decoration-none">Register here</a></p>
                </div>
            </form>
            
            <div class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fas fa-lightbulb"></i> Demo Accounts</h6>
                        <p class="card-text small">For testing purposes, you can use:</p>
                        <ul class="list-unstyled small">
                            <li><strong>Email:</strong> test@example.com</li>
                            <li><strong>Password:</strong> password123</li>
                        </ul>
                        <p class="card-text small text-muted">Or create your own account using the registration form.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>