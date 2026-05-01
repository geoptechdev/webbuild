<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
        }
        
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .application-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .section-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px 25px;
            border-radius: 15px 15px 0 0;
        }
        
        .section-body {
            padding: 30px;
        }
        
        .form-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary);
        }
        
        .section-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(67, 97, 238, 0.1);
        }
        
        .required::after {
            content: " *";
            color: #dc3545;
        }
        
        .fee-badge {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 18px;
            text-align: center;
            margin: 20px 0;
        }
        
        .age-inputs {
            display: flex;
            gap: 15px;
        }
        
        .age-inputs .form-control {
            text-align: center;
        }
        
        .address-checkbox {
            margin-top: 10px;
            padding: 10px;
            background: #e9ecef;
            border-radius: 5px;
        }
        
        .terms-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="application-card">
            <!-- Header -->
            <div class="section-header">
                <h1 class="mb-0"><i class="fas fa-microphone-alt me-2"></i><?php echo $title; ?></h1>
                <p class="mb-0 opacity-75">Fill in your details to apply for the music audition</p>
            </div>
            
            <div class="section-body">
                <!-- Fee Info -->
           
                
                <!-- Application Form -->
                <form id="auditionForm" action="<?php echo base_url('user/music-audition/store'); ?>" method="POST">
                    
                    <!-- Section 1: Personal Information -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user me-2"></i>Personal Information</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Full Name</label>
                                <input type="text" name="full_name" class="form-control" required 
                                       placeholder="Enter your full name as per ID proof">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Father's Name</label>
                                <input type="text" name="father_name" class="form-control" required 
                                       placeholder="Enter father's full name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mother's Name</label>
                                <input type="text" name="mother_name" class="form-control" 
                                       placeholder="Enter mother's full name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" required>
                            </div>
                        </div>
                        
                        <!-- Age Fields -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label required">Age</label>
                                <div class="age-inputs">
                                    <div class="flex-grow-1">
                                        <input type="number" name="age_years" class="form-control" required 
                                               min="1" max="100" placeholder="Years">
                                        <small class="form-text text-muted">Years</small>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="number" name="age_months" class="form-control" 
                                               min="0" max="11" placeholder="Months">
                                        <small class="form-text text-muted">Months</small>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="number" name="age_days" class="form-control" 
                                               min="0" max="30" placeholder="Days">
                                        <small class="form-text text-muted">Days</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 2: Contact Information -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-address-book me-2"></i>Contact Information</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Email Address</label>
                                <input type="email" name="email" class="form-control" required 
                                       placeholder="Enter your active email address">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Mobile Number</label>
                                <input type="tel" name="mobile_number" class="form-control" required 
                                       placeholder="Enter 10-digit mobile number" pattern="[0-9]{10}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">WhatsApp Number</label>
                                <input type="tel" name="whatsapp_number" class="form-control" 
                                       placeholder="Enter WhatsApp number (if different)">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 3: Audition Details -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-music me-2"></i>Audition Details</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Audition Place</label>
                                <select name="audition_place" class="form-control" required>
                                    <option value="">Select audition city</option>
                                    <option value="Mumbai">Mumbai</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Bangalore">Bangalore</option>
                                    <option value="Chennai">Chennai</option>
                                    <option value="Kolkata">Kolkata</option>
                                    <option value="Hyderabad">Hyderabad</option>
                                    <option value="Pune">Pune</option>
                                    <option value="Ahmedabad">Ahmedabad</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Singing Experience</label>
                                <select name="singing_experience" class="form-control" required>
                                    <option value="">Select experience level</option>
                                    <option value="Beginner (0-1 years)">Beginner (0-1 years)</option>
                                    <option value="Intermediate (1-3 years)">Intermediate (1-3 years)</option>
                                    <option value="Advanced (3-5 years)">Advanced (3-5 years)</option>
                                    <option value="Professional (5+ years)">Professional (5+ years)</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Awards & Achievements</label>
                                <textarea name="awards" class="form-control" rows="3" 
                                          placeholder="List any awards, competitions won, certificates, or notable achievements"></textarea>
                                <small class="form-text text-muted">Optional - Mention if any</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 4: Language Details -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-language me-2"></i>Language Details</h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Mother Tongue</label>
                                <input type="text" name="mother_tongue" class="form-control" required 
                                       placeholder="e.g., Hindi, Tamil, Bengali, Marathi">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Other Languages Known</label>
                                <input type="text" name="other_languages" class="form-control" 
                                       placeholder="e.g., English, Gujarati, Telugu, Kannada">
                                <small class="form-text text-muted">Separate by commas</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 5: Address Details -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-home me-2"></i>Address Details</h3>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label required">Permanent Address</label>
                                <textarea name="permanent_address" class="form-control" required 
                                          rows="3" placeholder="Enter complete permanent address with PIN code"></textarea>
                            </div>
                            
                            <div class="col-12 mb-3 address-checkbox">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="sameAddress" name="same_address" value="1" checked>
                                    <label class="form-check-label" for="sameAddress">
                                        Correspondence address is same as permanent address
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12 mb-3" id="correspondenceAddress" style="display: none;">
                                <label class="form-label">Correspondence Address</label>
                                <textarea name="correspondence_address" class="form-control" 
                                          rows="3" placeholder="Enter correspondence address (if different)"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section 6: Terms & Conditions -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-file-contract me-2"></i>Terms & Conditions</h3>
                        <div class="terms-box">
                            <h6><strong>Terms and Conditions for Music Audition Application</strong></h6>
                            <ol>
                               
                                <li>All information provided must be accurate, true, and complete.</li>
                                <li>The audition committee's decision will be final and binding.</li>
                                <li>Applicants must bring original documents for verification at the audition venue.</li>
                                <li>The audition schedule and venue will be communicated via email/SMS/WhatsApp.</li>
                                <li>Management reserves the right to modify or cancel the audition without prior notice.</li>
                                <li>By submitting this form, you agree to receive communication regarding the audition.</li>
                                <li>Any false information will lead to immediate disqualification.</li>
                            </ol>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms_accepted" id="termsAccepted" value="1" required>
                            <label class="form-check-label required" for="termsAccepted">
                                I have read and agree to all the Terms and Conditions
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Submit Application
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a href="<?php echo base_url('user/Apply'); ?>" class="btn btn-outline-secondary btn-lg w-100">
                                <i class="fas fa-times me-2"></i>Cancel & Go Back
                            </a>
                        </div>
                    </div>
                    
                    <!-- Hidden fields for system -->
                    <!-- <input type="hidden" name="registration_fee" value="99.00"> -->
                    <input type="hidden" name="payment_status" value="UNPAID">
                    <input type="hidden" name="status" value="SUBMITTED">
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle correspondence address
        const sameAddressCheckbox = document.getElementById('sameAddress');
        const correspondenceAddressDiv = document.getElementById('correspondenceAddress');
        
        sameAddressCheckbox.addEventListener('change', function() {
            if (this.checked) {
                correspondenceAddressDiv.style.display = 'none';
            } else {
                correspondenceAddressDiv.style.display = 'block';
            }
        });
        
        // Set date limits for date of birth
        const dobInput = document.querySelector('input[name="date_of_birth"]');
        const today = new Date();
        const maxDate = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate());
        const minDate = new Date(today.getFullYear() - 80, today.getMonth(), today.getDate());
        
        dobInput.max = maxDate.toISOString().split('T')[0];
        dobInput.min = minDate.toISOString().split('T')[0];
        
        // Auto-calculate age from date of birth
        dobInput.addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            
            let years = today.getFullYear() - dob.getFullYear();
            let months = today.getMonth() - dob.getMonth();
            let days = today.getDate() - dob.getDate();
            
            // Adjust negative months/days
            if (days < 0) {
                months--;
                // Get days in previous month
                const lastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                days += lastMonth.getDate();
            }
            
            if (months < 0) {
                years--;
                months += 12;
            }
            
            // Update age fields
            document.querySelector('input[name="age_years"]').value = years;
            document.querySelector('input[name="age_months"]').value = months;
            document.querySelector('input[name="age_days"]').value = days;
        });
        
        // Function to show custom confirmation popup
        function showCustomConfirm(message) {
            return new Promise((resolve) => {
                // Create overlay
                const overlay = document.createElement('div');
                overlay.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 9999;
                `;
                
                // Create popup
                const popup = document.createElement('div');
                popup.style.cssText = `
                    background: white;
                    padding: 30px;
                    border-radius: 12px;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                    max-width: 400px;
                    width: 90%;
                    text-align: center;
                    animation: fadeIn 0.3s ease;
                `;
                
                // Add CSS animation
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes fadeIn {
                        from { opacity: 0; transform: scale(0.9); }
                        to { opacity: 1; transform: scale(1); }
                    }
                `;
                document.head.appendChild(style);
                
                // Warning icon
                const icon = document.createElement('div');
                icon.style.cssText = `
                    width: 70px;
                    height: 70px;
                    background: #ffc107;
                    border-radius: 50%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    margin: 0 auto 20px;
                    font-size: 35px;
                    color: white;
                `;
                icon.innerHTML = '⚠';
                
                // Message
                const messageDiv = document.createElement('div');
                messageDiv.style.cssText = `
                    font-size: 16px;
                    color: #333;
                    margin-bottom: 10px;
                    line-height: 1.5;
                `;
                messageDiv.innerHTML = message.replace(/\n/g, '<br>');
                
                // Fee highlight
                const feeHighlight = document.createElement('div');
                feeHighlight.style.cssText = `
                    background: #fff3cd;
                    border: 1px solid #ffeaa7;
                    padding: 10px;
                    border-radius: 6px;
                    margin: 15px 0;
                    font-weight: bold;
                    color: #856404;
                `;
                //feeHighlight.innerHTML = 'Registration Fee: ₹99.00 (Non-refundable)';
                
                // Buttons container
                const buttonsDiv = document.createElement('div');
                buttonsDiv.style.cssText = `
                    display: flex;
                    gap: 15px;
                    margin-top: 25px;
                `;
                
                // Cancel button
                const cancelBtn = document.createElement('button');
                cancelBtn.style.cssText = `
                    flex: 1;
                    padding: 12px;
                    background: #6c757d;
                    color: white;
                    border: none;
                    border-radius: 6px;
                    font-size: 16px;
                    cursor: pointer;
                    transition: background 0.3s;
                `;
                cancelBtn.innerHTML = 'Cancel';
                cancelBtn.onmouseover = () => cancelBtn.style.background = '#5a6268';
                cancelBtn.onmouseout = () => cancelBtn.style.background = '#6c757d';
                
                // Submit button
                const submitBtn = document.createElement('button');
                submitBtn.style.cssText = `
                    flex: 1;
                    padding: 12px;
                    background: #4361ee;
                    color: white;
                    border: none;
                    border-radius: 6px;
                    font-size: 16px;
                    cursor: pointer;
                    transition: background 0.3s;
                `;
                submitBtn.innerHTML = 'Confirm & Submit';
                submitBtn.onmouseover = () => submitBtn.style.background = '#3a56d4';
                submitBtn.onmouseout = () => submitBtn.style.background = '#4361ee';
                
                // Event listeners
                cancelBtn.onclick = () => {
                    document.body.removeChild(overlay);
                    resolve(false);
                };
                
                submitBtn.onclick = () => {
                    document.body.removeChild(overlay);
                    resolve(true);
                };
                
                // Close on overlay click (outside popup)
                overlay.onclick = (e) => {
                    if (e.target === overlay) {
                        document.body.removeChild(overlay);
                        resolve(false);
                    }
                };
                
                // Escape key to cancel
                const handleEscape = (e) => {
                    if (e.key === 'Escape') {
                        document.body.removeChild(overlay);
                        document.removeEventListener('keydown', handleEscape);
                        resolve(false);
                    }
                };
                document.addEventListener('keydown', handleEscape);
                
                // Assemble popup
                popup.appendChild(icon);
                popup.appendChild(messageDiv);
                popup.appendChild(feeHighlight);
                buttonsDiv.appendChild(cancelBtn);
                buttonsDiv.appendChild(submitBtn);
                popup.appendChild(buttonsDiv);
                overlay.appendChild(popup);
                document.body.appendChild(overlay);
                
                // Focus on submit button for better UX
                setTimeout(() => submitBtn.focus(), 100);
            });
        }
        
        // Function to show green tick success message
        function showSuccessMessage(message) {
            // Create success message overlay
            const overlay = document.createElement('div');
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
            `;
            
            const messageBox = document.createElement('div');
            messageBox.style.cssText = `
                background: white;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                max-width: 400px;
                animation: fadeIn 0.3s ease;
            `;
            
            // Green tick icon
            const tickIcon = document.createElement('div');
            tickIcon.style.cssText = `
                width: 80px;
                height: 80px;
                background: #28a745;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0 auto 20px;
                font-size: 40px;
                color: white;
                animation: tickAnimation 0.5s ease;
            `;
            tickIcon.innerHTML = '✓';
            
            const messageText = document.createElement('div');
            messageText.style.cssText = `
                font-size: 18px;
                color: #333;
                margin-bottom: 10px;
                line-height: 1.5;
            `;
            messageText.innerHTML = message;
            
            const redirectText = document.createElement('div');
            redirectText.style.cssText = `
                font-size: 14px;
                color: #666;
                margin-top: 15px;
            `;
            redirectText.innerHTML = 'Redirecting to applications page...';
            
            // Add CSS animation for tick
            const style = document.createElement('style');
            style.textContent = `
                @keyframes tickAnimation {
                    0% { transform: scale(0); }
                    70% { transform: scale(1.2); }
                    100% { transform: scale(1); }
                }
            `;
            document.head.appendChild(style);
            
            // Assemble the message box
            messageBox.appendChild(tickIcon);
            messageBox.appendChild(messageText);
            messageBox.appendChild(redirectText);
            overlay.appendChild(messageBox);
            document.body.appendChild(overlay);
            
            // Auto remove after 2 seconds and redirect
            setTimeout(() => {
                overlay.style.opacity = '0';
                overlay.style.transition = 'opacity 0.3s ease';
                setTimeout(() => {
                    if (overlay.parentNode) {
                        overlay.parentNode.removeChild(overlay);
                    }
                    window.location.href = '<?php echo base_url("user/Apply"); ?>';
                }, 300);
            }, 2000);
        }
        
        // Form submission with validation
        const form = document.getElementById('auditionForm');
        if (form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Validate age
                const ageYears = parseInt(document.querySelector('input[name="age_years"]').value);
                if (ageYears < 5 || ageYears > 80) {
                    alert('Age must be between 5 and 80 years.');
                    return;
                }
                
                // Validate mobile number
                const mobile = document.querySelector('input[name="mobile_number"]').value;
                if (!/^[0-9]{10}$/.test(mobile)) {
                    alert('Please enter a valid 10-digit mobile number.');
                    return;
                }
                
                // Show custom confirmation popup
                const isConfirmed = await showCustomConfirm('Are you sure you want to submit the application?');
                
                if (isConfirmed) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    // Show loading
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
                    submitBtn.disabled = true;
                    
                    // Get form data
                    const formData = new FormData(this);
                    
                    // Send AJAX request
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        
                        if (data.status) {
                            // Show green tick success message
                            showSuccessMessage(data.message + '<br>Application ID: ' + data.application_id);
                        } else {
                            alert('✗ ' + data.message);
                        }
                    })
                    .catch(error => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        alert('Network error. Please try again.');
                    });
                }
            });
        }
    });
</script>
</body>
</html>
