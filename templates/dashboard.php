<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4"><i class="fas fa-tachometer-alt animal-icon"></i> Dashboard</h1>
        <p class="lead">Welcome back, <?= htmlspecialchars($email ?? 'User') ?>!</p>
    </div>
</div>

<?php if (isset($success) && $success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-5">
    <div class="col-md-3">
        <div class="card text-center bg-primary text-white">
            <div class="card-body">
                <i class="fas fa-user fa-3x mb-3"></i>
                <h5 class="card-title">Your Profile</h5>
                <p class="card-text">Manage your account settings</p>
                <a href="#" class="btn btn-light">Edit Profile</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <h5 class="card-title">My Orders</h5>
                <p class="card-text">View order history</p>
                <a href="#" class="btn btn-light">View Orders</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-info text-white">
            <div class="card-body">
                <i class="fas fa-heart fa-3x mb-3"></i>
                <h5 class="card-title">Wishlist</h5>
                <p class="card-text">Saved products</p>
                <a href="#" class="btn btn-light">View Wishlist</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-warning text-dark">
            <div class="card-body">
                <i class="fas fa-cog fa-3x mb-3"></i>
                <h5 class="card-title">Settings</h5>
                <p class="card-text">Account preferences</p>
                <a href="#" class="btn btn-dark">Settings</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-user-circle"></i> Account Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th scope="row">User ID</th>
                            <td><?= htmlspecialchars($userId ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td><?= htmlspecialchars($email ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Username</th>
                            <td><?= htmlspecialchars($username ?? 'Not set') ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Account Status</th>
                            <td><span class="badge bg-success">Active</span></td>
                        </tr>
                        <tr>
                            <th scope="row">Member Since</th>
                            <td><?= date('F j, Y') ?></td>
                        </tr>
                    </tbody>
                </table>
                <div class="d-grid gap-2">
                    <a href="/logout" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-paw"></i> Pet Care Resources</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="/products" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart text-primary"></i>
                        <span class="ms-2">Browse Products</span>
                    </a>
                    <a href="/about" class="list-group-item list-group-item-action">
                        <i class="fas fa-info-circle text-primary"></i>
                        <span class="ms-2">Pet Care Tips</span>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-book text-primary"></i>
                        <span class="ms-2">Care Guides</span>
                    </a>
                    <a href="/contact" class="list-group-item list-group-item-action">
                        <i class="fas fa-question-circle text-primary"></i>
                        <span class="ms-2">Ask an Expert</span>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-calendar text-primary"></i>
                        <span class="ms-2">Vet Appointment Reminder</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-history"></i> Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Account Created</h6>
                            <p class="text-muted small mb-0"><?= date('F j, Y') ?></p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Logged in</h6>
                            <p class="text-muted small mb-0">Today at <?= date('g:i A') ?></p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Viewed Products</h6>
                            <p class="text-muted small mb-0">Browse our pet care collection</p>
                        </div>
                    </div>
                </div>
                <style>
                    .timeline {
                        position: relative;
                        padding-left: 30px;
                    }
                    .timeline-item {
                        position: relative;
                        margin-bottom: 20px;
                    }
                    .timeline-marker {
                        position: absolute;
                        left: -30px;
                        top: 5px;
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                    }
                    .timeline-content {
                        padding-left: 10px;
                    }
                </style>
            </div>
        </div>
    </div>
</div>