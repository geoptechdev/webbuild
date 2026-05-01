<!-- Blog Content -->
<section class="hero fade-in" style="background: linear-gradient(135deg, #8A2BE2, #4B0082);">
    <div class="container">
        <div class="hero-content text-center">
            <h1>Blog & Insights</h1>
            <p>Latest news, tips, and industry insights from the modeling world</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            <!-- Blog Posts -->
            <div class="col col-md-8">
                <h2 style="margin-bottom: 30px; color: var(--dark-color);">Latest Articles</h2>
                
                <?php 
                $blogPosts = [
                    [
                        'title' => 'The Future of Virtual Modeling in 2024',
                        'excerpt' => 'How technology is transforming the modeling industry and what to expect in the coming year.',
                        'date' => 'Dec 15, 2023',
                        'category' => 'Industry News',
                        'read_time' => '5 min read'
                    ],
                    [
                        'title' => 'Building Your Modeling Portfolio: A Complete Guide',
                        'excerpt' => 'Essential tips for creating a portfolio that stands out to agencies and clients.',
                        'date' => 'Dec 10, 2023',
                        'category' => 'Tips & Advice',
                        'read_time' => '8 min read'
                    ],
                    [
                        'title' => 'Top 10 Modeling Trends for the Next Season',
                        'excerpt' => 'Discover the latest trends that will dominate fashion runways and campaigns.',
                        'date' => 'Dec 5, 2023',
                        'category' => 'Fashion',
                        'read_time' => '6 min read'
                    ],
                    [
                        'title' => 'How to Stay Marketable in a Competitive Industry',
                        'excerpt' => 'Strategies for models to maintain relevance and attract consistent work.',
                        'date' => 'Nov 28, 2023',
                        'category' => 'Career Growth',
                        'read_time' => '7 min read'
                    ],
                ];
                
                foreach($blogPosts as $index => $post): 
                ?>
                <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <span style="background: <?php echo $index % 2 == 0 ? '#6a11cb' : '#ff6b6b'; ?>; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                            <?php echo $post['category']; ?>
                        </span>
                        <span style="color: var(--gray-color);">
                            <?php echo $post['date']; ?> • <?php echo $post['read_time']; ?>
                        </span>
                    </div>
                    
                    <h3 style="margin-bottom: 15px; color: var(--dark-color);">
                        <a href="#" style="color: inherit; text-decoration: none;"><?php echo $post['title']; ?></a>
                    </h3>
                    
                    <p style="color: var(--gray-color); margin-bottom: 20px;"><?php echo $post['excerpt']; ?></p>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; margin-right: 10px;"></div>
                            <div>
                                <p style="margin: 0; font-weight: 500;">Author Name</p>
                                <p style="margin: 0; color: var(--gray-color); font-size: 0.9rem;">Senior Editor</p>
                            </div>
                        </div>
                        <a href="#" class="mybtn1" style="padding: 8px 20px;">Read More</a>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Pagination -->
                <nav aria-label="Blog pagination" class="mt-4">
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
            
            <!-- Sidebar -->
            <div class="col col-md-4">
                <!-- Search Widget -->
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <h4 style="margin-bottom: 20px; color: var(--primary-color);">Search Blog</h4>
                    <div style="display: flex;">
                        <input type="text" class="form-control" placeholder="Search articles..." style="border-radius: 10px 0 0 10px;">
                        <button class="mybtn1" style="border-radius: 0 10px 10px 0; padding: 0 20px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Categories Widget -->
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 30px;">
                    <h4 style="margin-bottom: 20px; color: var(--primary-color);">Categories</h4>
                    <ul style="list-style: none; padding: 0;">
                        <?php 
                        $categories = ['Industry News', 'Tips & Advice', 'Fashion', 'Career Growth', 'Technology', 'Success Stories'];
                        foreach($categories as $cat): 
                        ?>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: flex; justify-content: space-between;">
                                <span><?php echo $cat; ?></span>
                                <span style="background: #f8f9fa; padding: 2px 10px; border-radius: 10px; font-size: 0.9rem;">12</span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Popular Posts -->
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: var(--shadow);">
                    <h4 style="margin-bottom: 20px; color: var(--primary-color);">Popular Posts</h4>
                    <?php for($i=1; $i<=3; $i++): ?>
                    <div style="display: flex; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #e9ecef;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(45deg, #6a11cb, #2575fc); border-radius: 10px; margin-right: 15px;"></div>
                        <div>
                            <h5 style="margin: 0; font-size: 1rem;">
                                <a href="#" style="color: var(--dark-color); text-decoration: none;">Popular Article Title <?php echo $i; ?></a>
                            </h5>
                            <p style="color: var(--gray-color); font-size: 0.9rem; margin-top: 5px;">Dec <?php echo $i; ?>, 2023</p>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</section>
