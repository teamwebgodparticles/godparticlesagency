<div id="contact" class="tp-contact-me-interest-ptb p-relative">
    <div class="container container-1230">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tp-contact-me-interest-form">
                    <h3 class="tp-contact-me-interest-title">Request a Quote</h3>
                    <div class="tp-contact-me-interest-form-wrap pb-50">
                        <form id="contact-form" action="mail.php" method="POST">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="tp-contact-form-input mb-20">
                                        <label>Full name*</label>
                                        <input name="name" type="text" id="name">
                                        <p id="name-error" class="error-message"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="tp-contact-form-input mb-20">
                                        <label>Email address*</label>
                                        <input name="email" type="email" id="email">
                                        <p id="email-error" class="error-message"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="tp-contact-form-input mb-20">
                                        <label>Phone Number*</label>
                                        <input name="phone" type="tel" id="phone">
                                        <p id="phone-error" class="error-message"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="tp-contact-form-input mb-20">
                                        <label>Company Name</label>
                                        <input name="company" type="text" id="company">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="tp-contact-form-input mb-20">
                                        <label>How Can We Help You
                                        </label>
                                        <textarea name="message" id="message"></textarea>
                                        <p id="message-error" class="error-message"></p>
                                    </div>
                                    <div class="tp-contact-form-btn">
                                        <button class="w-100" type="submit" id="submit-btn"><span>
                                                <span class="text-1">Send Message</span>
                                                <span class="text-2">Send Message</span>
                                            </span>
                                        </button>
                                        <p id="form-response" class="ajax-response mt-5" style="display: none;"></p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .tp-contact-me-interest-title {
        margin-bottom: 40px !important;
    }
    .agntix-light .tp-contact-me-interest-form-wrap .tp-contact-form-input input,
    .agntix-light .tp-contact-me-interest-form-wrap .tp-contact-form-input textarea {
        border: 1px solid rgb(223 223 223);
    }
    .error-message {
        color: #ef4444; /* Red color for error messages */
        font-size: 0.875rem; /* Small font size */
        margin-top: 4px;
    }
    #submit-btn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('contact-form');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const companyInput = document.getElementById('company');
        const messageInput = document.getElementById('message');
        const submitBtn = document.getElementById('submit-btn');
        const formResponse = document.getElementById('form-response');

        // Regex for validation
        const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        // Updated regex for a strict 10-digit Indian phone number starting with 6, 7, 8, or 9
        const phoneRegex = /^[6-9]\d{9}$/;

        // Object to track validation state of required fields
        const validationState = {
            name: false,
            email: false,
            phone: false
        };
        
        function showValidationError(input, message) {
            const errorElement = document.getElementById(`${input.id}-error`);
            if (errorElement) {
                errorElement.textContent = message;
            }
            if (validationState.hasOwnProperty(input.id)) {
                validationState[input.id] = false;
            }
        }
        
        function clearValidationError(input) {
            const errorElement = document.getElementById(`${input.id}-error`);
            if (errorElement) {
                errorElement.textContent = '';
            }
            if (validationState.hasOwnProperty(input.id)) {
                validationState[input.id] = true;
            }
        }

        function validateField(input) {
            const value = input.value.trim();
            const id = input.id;
            
            // Only validate required fields
            if (!validationState.hasOwnProperty(id)) {
                return;
            }

            clearValidationError(input);
            
            switch (id) {
                case 'name':
                    if (value === '') {
                        showValidationError(input, 'Full name is required.');
                    } else if (value.length < 3) {
                        showValidationError(input, 'Name must be at least 3 characters.');
                    } else {
                        clearValidationError(input);
                    }
                    break;
                case 'email':
                    if (value === '') {
                        showValidationError(input, 'Email address is required.');
                    } else if (!emailRegex.test(value)) {
                        showValidationError(input, 'Please enter a valid email address.');
                    } else {
                        clearValidationError(input);
                    }
                    break;
                case 'phone':
                    if (value === '') {
                        showValidationError(input, 'Phone number is required.');
                    } else if (!phoneRegex.test(value)) {
                        showValidationError(input, 'Please enter a valid 10-digit Indian phone number.');
                    } else {
                        clearValidationError(input);
                    }
                    break;
            }
        }

        function checkFormValidity() {
            const isFormValid = Object.values(validationState).every(isValid => isValid);
            if (isFormValid) {
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
            }
        }

        const requiredFormInputs = [nameInput, emailInput, phoneInput];
        requiredFormInputs.forEach(input => {
            input.addEventListener('input', () => {
                validateField(input);
                checkFormValidity();
            });
        });
        
        checkFormValidity();

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            requiredFormInputs.forEach(validateField);

            if (Object.values(validationState).every(isValid => isValid)) {
                const formData = new FormData(form);
                const formObject = {};
                formData.forEach((value, key) => {
                    formObject[key] = value;
                });
                
                formResponse.textContent = 'Sending message...';
                submitBtn.setAttribute('disabled', 'disabled');

                try {
                    const response = await fetch('mail.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formObject),
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        // Check for the redirect URL and navigate if it exists
                        if (result.redirect) {
                            window.location.href = result.redirect;
                        } else {
                            formResponse.textContent = 'Message sent successfully!';
                            formResponse.style.color = '#10B981';
                            form.reset();
                        }
                    } else {
                        const errorMessage = (typeof result.message === 'string') ? result.message : 'An unexpected error occurred.';
                        formResponse.textContent = `Error: ${errorMessage}`;
                        formResponse.style.color = '#EF4444';
                    }

                } catch (error) {
                    formResponse.textContent = 'An unexpected error occurred. Please try again.';
                    formResponse.style.color = '#EF4444';
                } finally {
                    submitBtn.removeAttribute('disabled');
                }
            }
        });
    });
</script>
