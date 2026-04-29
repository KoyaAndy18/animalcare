<?php
// Determine which page content to show
if (($page ?? '') === 'contact') {
    $title = $title ?? 'Contact Us - Animal Care';
    $pageTitle = 'Contact Us';
    $pageIcon = 'fas fa-envelope';
} else {
    $title = $title ?? 'About Us - Animal Care';
    $pageTitle = 'About Us';
    $pageIcon = 'fas fa-info-circle';
}
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="mb-4"><i class="<?= $pageIcon ?> animal-icon"></i> <?= $pageTitle ?></h1>
    </div>
</div>

<?php if (($page ?? '') === 'contact'): ?>
<!-- Contact Page Content -->
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title mb-4">Get in Touch</h3>
                <p class="card-text">Have questions about our products or need pet care advice? We're here to help!</p>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/contact" class="mt-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="pet_type" class="form-label">Pet Type (Optional)</label>
                        <select class="form-select" id="pet_type" name="pet_type">
                            <option value="">Select pet type</option>
                            <option value="dog">Dog</option>
                            <option value="cat">Cat</option>
                            <option value="bird">Bird</option>
                            <option value="fish">Fish</option>
                            <option value="small_animal">Small Animal</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-map-marker-alt"></i> Visit Us</h5>
                <p class="card-text">
                    <strong>Animal Care Headquarters</strong><br>
                    123 Pet Street<br>
                    Animal City, AC 12345<br>
                    United States
                </p>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-phone"></i> Contact Info</h5>
                <p class="card-text">
                    <strong>Phone:</strong> (123) 456-7890<br>
                    <strong>Email:</strong> info@animalcare.com<br>
                    <strong>Support:</strong> support@animalcare.com
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-clock"></i> Business Hours</h5>
                <p class="card-text">
                    <strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM<br>
                    <strong>Saturday:</strong> 10:00 AM - 4:00 PM<br>
                    <strong>Sunday:</strong> 12:00 PM - 4:00 PM
                </p>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- About Page Content -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-4">Our Story</h3>
                <p class="card-text lead">
                    Animal Care was founded in 2023 with a simple mission: to provide the highest quality products 
                    and expert advice for pet owners who want the best for their animal companions.
                </p>
                <p class="card-text">
                    What started as a small local pet store has grown into a trusted online destination for pet lovers 
                    across the country. Our team of animal care experts, veterinarians, and pet enthusiasts work 
                    tirelessly to curate the best products and provide reliable information to help you care for your pets.
                </p>
                <p class="card-text">
                    We believe that every animal deserves love, care, and the highest quality products. That's why we 
                    rigorously test every product we sell and only offer items that meet our strict standards for 
                    safety, quality, and effectiveness.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h4 class="card-title"><i class="fas fa-bullseye"></i> Our Mission</h4>
                <p class="card-text">
                    To enhance the lives of pets and their owners by providing exceptional products, 
                    expert advice, and outstanding customer service that fosters the human-animal bond.
                </p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Promote responsible pet ownership</li>
                    <li><i class="fas fa-check text-success"></i> Provide educational resources</li>
                    <li><i class="fas fa-check text-success"></i> Support animal welfare organizations</li>
                    <li><i class="fas fa-check text-success"></i> Offer eco-friendly products</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h4 class="card-title"><i class="fas fa-eye"></i> Our Vision</h4>
                <p class="card-text">
                    To become the most trusted resource for pet care, where every pet owner feels supported 
                    and confident in providing the best possible care for their animal companions.
                </p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> Expand our educational programs</li>
                    <li><i class="fas fa-check text-success"></i> Develop innovative pet care solutions</li>
                    <li><i class="fas fa-check text-success"></i> Build a community of pet lovers</li>
                    <li><i class="fas fa-check text-success"></i> Reduce our environmental footprint</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h3 class="mb-4"><i class="fas fa-users animal-icon"></i> Our Team</h3>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-user-md fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Dr. Sarah Johnson</h5>
                <p class="card-text text-muted">Chief Veterinary Officer</p>
                <p class="card-text">With 15 years of veterinary experience, Dr. Johnson ensures all our products meet the highest standards.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-shopping-basket fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Michael Chen</h5>
                <p class="card-text text-muted">Product Curator</p>
                <p class="card-text">Michael tests and selects every product to ensure quality, safety, and value for our customers.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Jessica Williams</h5>
                <p class="card-text text-muted">Education Director</p>
                <p class="card-text">Jessica develops educational content and resources to help pet owners make informed decisions.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
