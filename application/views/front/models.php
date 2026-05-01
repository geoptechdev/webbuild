
<?php include('layouts/front.php'); ?>

<!-- Models Page Content -->
<section class="hero fade-in" style="background: linear-gradient(135deg, #4a00e0, #8e2de2);">
    <div class="container">
        <div class="hero-content text-center">
            <h1>All Models</h1>
            <p>Browse through our extensive collection of professional models from various categories</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filter Section -->
        <div class="search-box mb-5">
            <div class="row">
                <div class="col col-md-3">
                    <select class="form-control">
                        <option value="">All Categories</option>
                        <option value="fashion">Fashion</option>
                        <option value="commercial">Commercial</option>
                        <option value="fitness">Fitness</option>
                        <option value="actor">Actor/Actress</option>
                    </select>
                </div>
                <div class="col col-md-3">
                    <select class="form-control">
                        <option value="">Experience Level</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="professional">Professional</option>
                    </select>
                </div>
                <div class="col col-md-3">
                    <select class="form-control">
                        <option value="">Location</option>
                        <option value="usa">USA</option>
                        <option value="europe">Europe</option>
                        <option value="asia">Asia</option>
                    </select>
                </div>
                <div class="col col-md-3">
                    <button class="btn-search">
                        <i class="fas fa-filter"></i> Filter Models
                    </button>
                </div>
            </div>
        </div>

        <!-- Models Grid -->
        <div class="row">
            <?php for($i=1; $i<=12; $i++): ?>
            <div class="col col-md-4 col-lg-3 mb-4">
                <div class="model-card">
                    <div class="model-img">
                        <i class="fas fa-user-circle"></i>
                        <div style="position: absolute; top: 15px; right: 15px; background: var(--accent-color); color: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem;">
                            Featured
                        </div>
                    </div>
                    <div class="model-content">
                        <h3>Model Name <?php echo $i; ?></h3>
                        <p><i class="fas fa-map-marker-alt"></i> New York, USA</p>
                        <p class="mb-2">Specializes in fashion and commercial modeling</p>
                        <div class="model-meta">
                            <div class="model-rating">
                                <i class="fas fa-star"></i> 4.8
                            </div>
                            <div class="model-price">$<?php echo (150 + $i*20); ?>/hr</div>
                        </div>
                        <button class="mybtn1 mt-3" style="width: 100%; padding: 8px;">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</section>

<!-- Note: The rest of the HTML is in the layout file -->
<!-- This file just sets the $content variable -->
