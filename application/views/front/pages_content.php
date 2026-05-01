<!-- Pages Content -->
<section class="hero fade-in" style="background: linear-gradient(135deg, #ff6b6b, #ff8e53);">
    <div class="container">
        <div class="hero-content text-center">
            <h1>Information Pages</h1>
            <p>Learn more about our platform and services</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col col-md-3">
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: var(--shadow); position: sticky; top: 100px;">
                    <h4 style="margin-bottom: 20px; color: var(--primary-color);">All Pages</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px; background: #f8f9fa;">
                                <i class="fas fa-info-circle"></i> About Us
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-handshake"></i> How It Works
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-shield-alt"></i> Safety & Trust
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-dollar-sign"></i> Pricing
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-question-circle"></i> FAQ
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-file-contract"></i> Terms & Conditions
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-user-shield"></i> Privacy Policy
                            </a>
                        </li>
                        <li style="margin-bottom: 15px;">
                            <a href="#" style="color: var(--dark-color); text-decoration: none; display: block; padding: 10px; border-radius: 8px;">
                                <i class="fas fa-phone-alt"></i> Contact Us
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col col-md-9">
                <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: var(--shadow);">
                    <h2 style="color: var(--primary-color); margin-bottom: 20px;">About Virtual Talent</h2>
                    <p>Welcome to Virtual Talent, your premier platform for connecting with professional models from around the world. Our mission is to bridge the gap between talented individuals and opportunities in the modeling industry.</p>
                    
                    <h4 style="margin-top: 30px; margin-bottom: 15px;">Our Vision</h4>
                    <p>To create a global network where talent meets opportunity, fostering growth and success for models and clients alike.</p>
                    
                    <h4 style="margin-top: 30px; margin-bottom: 15px;">What We Offer</h4>
                    <div class="row mt-3">
                        <?php 
                        $features = [
                            ['icon' => 'fas fa-search', 'title' => 'Easy Discovery', 'desc' => 'Find the perfect talent with advanced search filters'],
                            ['icon' => 'fas fa-shield-alt', 'title' => 'Verified Profiles', 'desc' => 'All models are thoroughly vetted and verified'],
                            ['icon' => 'fas fa-handshake', 'title' => 'Secure Booking', 'desc' => 'Safe and secure booking process with payment protection'],
                            ['icon' => 'fas fa-star', 'title' => 'Quality Assurance', 'desc' => 'Top-rated talent with proven track records'],
                        ];
                        
                        foreach($features as $feature): 
                        ?>
                        <div class="col col-md-6 mb-3">
                            <div style="display: flex; align-items: flex-start;">
                                <div style="background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="<?php echo $feature['icon']; ?>"></i>
                                </div>
                                <div>
                                    <h5 style="margin: 0;"><?php echo $feature['title']; ?></h5>
                                    <p style="color: var(--gray-color); margin-top: 5px;"><?php echo $feature['desc']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <h4 style="margin-top: 30px; margin-bottom: 15px;">Our Team</h4>
                    <p>We are a team of industry professionals with decades of experience in talent management, technology, and creative services.</p>
                    
                    <div class="text-center mt-4">
                        <a href="#" class="mybtn1">
                            <i class="fas fa-download"></i> Download Brochure
                        </a>
                        <a href="#" style="margin-left: 15px; padding: 10px 25px; border: 2px solid var(--primary-color); color: var(--primary-color); border-radius: 50px; text-decoration: none;">
                            <i class="fas fa-phone-alt"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
