<!-- Featured Models Content -->
<section class="hero fade-in" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
    <div class="container">
        <div class="hero-content text-center">
            <h1>Featured Models</h1>
            <p>Our top-rated and most sought-after talent in the industry</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Premium Talent</h2>
            <p>Handpicked models with exceptional ratings and client feedback</p>
        </div>

        <div class="row">
            <?php 
            $featuredModels = [
                ['name' => 'Emma Johnson', 'category' => 'Fashion', 'rate' => 300, 'rating' => 4.9],
                ['name' => 'Michael Chen', 'category' => 'Commercial', 'rate' => 250, 'rating' => 4.8],
                ['name' => 'Sophia Williams', 'category' => 'Fitness', 'rate' => 280, 'rating' => 5.0],
                ['name' => 'David Miller', 'category' => 'Actor', 'rate' => 350, 'rating' => 4.9],
                ['name' => 'Olivia Brown', 'category' => 'Fashion', 'rate' => 320, 'rating' => 4.7],
                ['name' => 'James Wilson', 'category' => 'Commercial', 'rate' => 270, 'rating' => 4.8],
            ];
            
            foreach($featuredModels as $model): 
            ?>
            <div class="col col-md-4 mb-4">
                <div class="model-card">
                    <div class="model-img" style="background: linear-gradient(45deg, #667eea, #764ba2);">
                        <i class="fas fa-crown" style="color: gold; font-size: 3rem;"></i>
                    </div>
                    <div class="model-content">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h3><?php echo $model['name']; ?></h3>
                            <span style="background: #ff6b6b; color: white; padding: 3px 10px; border-radius: 15px; font-size: 0.8rem;">
                                Featured
                            </span>
                        </div>
                        <p><strong>Category:</strong> <?php echo $model['category']; ?></p>
                        <p>Top-rated professional with extensive industry experience and excellent client reviews.</p>
                        <div class="model-meta">
                            <div class="model-rating">
                                <i class="fas fa-star"></i> <?php echo $model['rating']; ?>
                                <span style="color: var(--gray-color); font-size: 0.9rem;"> (50+ reviews)</span>
                            </div>
                            <div class="model-price">$<?php echo $model['rate']; ?>/hr</div>
                        </div>
                        <div class="mt-3" style="display: flex; gap: 10px;">
                            <button class="mybtn1" style="flex: 1; padding: 10px;">
                                Book Now
                            </button>
                            <button style="flex: 1; padding: 10px; border: 2px solid var(--primary-color); color: var(--primary-color); border-radius: 50px; background: white;">
                                View Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section" style="background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2>Client Testimonials</h2>
            <p>What our clients say about our featured models</p>
        </div>
        
        <div class="row">
            <?php for($i=1; $i<=3; $i++): ?>
            <div class="col col-md-4">
                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: var(--shadow);">
                    <div style="display: flex; align-items: center; margin-bottom: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; margin-right: 15px;"></div>
                        <div>
                            <h4 style="margin: 0;">Client <?php echo $i; ?></h4>
                            <p style="color: var(--gray-color); margin: 0;">Creative Director</p>
                        </div>
                    </div>
                    <p>"The featured models provided exceptional professionalism and talent. Highly recommended!"</p>
                    <div class="model-rating">
                        <?php for($j=1; $j<=5; $j++): ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
