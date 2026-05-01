<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - Virtual Talent</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url('assets/front/css/bootstrap.min.css'); ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Include your main CSS -->
    <style>
        /* Copy all your existing CSS styles here or link to your main CSS file */
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
            --accent-color: #ff6b6b;
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
            --gray-color: #6c757d;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: var(--light-color);
        }

        /* Navigation Styles - Same as main page */
        .navbar {
            background: white;
            box-shadow: var(--shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            margin: 0 15px;
            padding: 8px 0;
            position: relative;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            transition: var(--transition);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active {
            color: var(--primary-color);
        }

        .nav-link.active::after {
            width: 100%;
        }

        .mybtn1 {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(106, 17, 203, 0.3);
        }

        .mybtn1:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(106, 17, 203, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Privacy Policy Content */
        .privacy-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .privacy-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .privacy-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .privacy-content {
            padding: 80px 0;
            background-color: white;
        }

        .privacy-section {
            margin-bottom: 50px;
        }

        .privacy-section h2 {
            color: var(--dark-color);
            font-size: 1.8rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }

        .privacy-section h3 {
            color: var(--secondary-color);
            font-size: 1.4rem;
            margin: 25px 0 15px;
        }

        .privacy-section p {
            margin-bottom: 15px;
            color: var(--gray-color);
        }

        .privacy-section ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .privacy-section li {
            margin-bottom: 10px;
            color: var(--gray-color);
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.05), rgba(37, 117, 252, 0.05));
            border-left: 4px solid var(--primary-color);
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }

        .last-updated {
            text-align: center;
            color: var(--gray-color);
            font-style: italic;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        /* Footer Styles - Same as main page */
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-content {
            text-align: center;
            margin-bottom: 40px;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            text-decoration: none;
            display: inline-block;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-social {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-social a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #adb5bd;
            font-size: 0.9rem;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .privacy-header h1 {
                font-size: 2.2rem;
            }
            
            .privacy-content {
                padding: 40px 0;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Privacy Policy Header -->
    <header class="privacy-header">
        <div class="container">
            <h1>Privacy Policy</h1>
            <p>Your privacy is important to us. This policy explains how we collect, use, and protect your information.</p>
        </div>
    </header>

    <main class="privacy-content">
        <div class="container">
            <div class="privacy-section">
                <h2>1. Information We Collect</h2>
                <p>We collect information to provide better services to all our users. The types of information we collect include:</p>
                
                <h3>Personal Information</h3>
                <ul>
                    <li>Name, email address, and contact information</li>
                    <li>Profile information (photos, bio, skills)</li>
                    <li>Payment and billing information</li>
                    <li>Communication preferences</li>
                </ul>
                
                <h3>Usage Information</h3>
                <ul>
                    <li>IP addresses and device information</li>
                    <li>Browser type and operating system</li>
                    <li>Pages visited and time spent on site</li>
                    <li>Referring URLs and search terms</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>2. How We Use Your Information</h2>
                <p>We use the information we collect for various purposes, including:</p>
                
                <ul>
                    <li>Providing and maintaining our services</li>
                    <li>Processing transactions and bookings</li>
                    <li>Personalizing user experience</li>
                    <li>Communicating with users about updates and offers</li>
                    <li>Improving our website and services</li>
                    <li>Ensuring security and preventing fraud</li>
                    <li>Complying with legal obligations</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>3. Information Sharing</h2>
                <p>We do not sell, trade, or rent your personal information to third parties. We may share information in the following circumstances:</p>
                
                <ul>
                    <li>With service providers who assist in our operations</li>
                    <li>When required by law or legal process</li>
                    <li>To protect the rights, property, or safety of Virtual Talent</li>
                    <li>With your consent or at your direction</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>4. Data Security</h2>
                <p>We implement appropriate technical and organizational security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                
                <div class="highlight-box">
                    <p><strong>Security Measures Include:</strong></p>
                    <ul>
                        <li>SSL/TLS encryption for data transmission</li>
                        <li>Secure server infrastructure</li>
                        <li>Regular security assessments</li>
                        <li>Access controls and authentication</li>
                        <li>Data backup and recovery procedures</li>
                    </ul>
                </div>
            </div>

            <div class="privacy-section">
                <h2>5. Cookies and Tracking Technologies</h2>
                <p>We use cookies and similar tracking technologies to track activity on our website and hold certain information. Cookies are files with small amounts of data that may include an anonymous unique identifier.</p>
                
                <p>You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent. However, if you do not accept cookies, you may not be able to use some portions of our service.</p>
            </div>

            <div class="privacy-section">
                <h2>6. Your Rights</h2>
                <p>Depending on your location, you may have the following rights regarding your personal information:</p>
                
                <ul>
                    <li><strong>Access:</strong> Request access to your personal information</li>
                    <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                    <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                    <li><strong>Restriction:</strong> Request restriction of processing</li>
                    <li><strong>Objection:</strong> Object to processing of your information</li>
                    <li><strong>Portability:</strong> Request transfer of your information</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>7. Third-Party Links</h2>
                <p>Our website may contain links to other sites that are not operated by us. If you click on a third-party link, you will be directed to that third party's site. We strongly advise you to review the privacy policy of every site you visit.</p>
            </div>

            <div class="privacy-section">
                <h2>8. Children's Privacy</h2>
                <p>Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children under 18. If we become aware that we have collected personal information from a child under 18, we will take steps to delete that information.</p>
            </div>

            <div class="privacy-section">
                <h2>9. Changes to This Privacy Policy</h2>
                <p>We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date.</p>
                
                <p>You are advised to review this Privacy Policy periodically for any changes. Changes to this Privacy Policy are effective when they are posted on this page.</p>
            </div>

            <div class="privacy-section">
                <h2>10. Contact Us</h2>
                <p>If you have any questions about this Privacy Policy, please contact us:</p>
                
                <ul>
                    <li><strong>Email:</strong> privacy@virtualtalent.com</li>
                    <li><strong>Address:</strong> 123 Talent Street, Creative City, CC 10101</li>
                    <li><strong>Phone:</strong> (123) 456-7890</li>
                </ul>
            </div>

            <div class="last-updated">
                <p><strong>Last Updated:</strong> <?php echo date('F d, Y'); ?></p>
            </div>
        </div>
    </main>


   