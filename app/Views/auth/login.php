<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Registration - StockEase</title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div class="copyright-text">© Code by Enri </div>
    <div class="container" id="container">
        <!-- Sign In Form -->
        <div class="form-container sign-in">
            <form id="loginForm">
                <div class="logo">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h1>Welcome Back!</h1>
                <p class="subtitle">Please login to your inventory</p>
                
                <div id="loginMessage" class="message"></div>
                
                <div class="input-group">
                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                </div>

                <div class="extra-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot">Forgot Password?</a>
                </div>

                <input type="hidden" name="action" value="login">
                <button type="submit" class="form-btn">Sign In</button>
            </form>
        </div>

        <!-- Sign Up Form -->
        <div class="form-container sign-up">
            <form id="registerForm">
                <div class="logo">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Create Account</h1>
                <p class="subtitle">Start your journey with us</p>

                <div id="registerMessage" class="message"></div>

                <div class="input-group">
                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                    <div class="input-field">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Password" required>
                    </div>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" placeholder="Re-enter Password" required>
                    </div>
                </div>

                <input type="hidden" name="action" value="register">
                <button type="submit" class="form-btn">Confirm Registration</button>
            </form>
        </div>

        <!-- Overlay Container -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>Already have an account? Sign in to open your inventory</p>
                    <button class="ghost" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, There!</h1>
                    <p>Don't have an account? Sign up and start your own inventory</p>
                    <button class="ghost" id="signUp"> Sign Up </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Background -->
    <div class="video-container">
        <video autoplay muted loop id="myVideo">
            <source src="/images1/loginbg.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <span class="copyright">© 2025 StockEase. All rights reserved.</span>
        </div>
    </footer>

    <style>
        .copyright-text {
            position: fixed;
            top: 20px;
            left: 20px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
            padding: 8px 15px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1000;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: glowPulse 2s infinite, slideIn 1s ease-out;
        }

        @keyframes glowPulse {
            0% {
                text-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
                box-shadow: 0 0 5px rgba(255, 255, 255, 0.1);
            }
            50% {
                text-shadow: 0 0 15px rgba(255, 255, 255, 0.5),
                             0 0 25px rgba(255, 255, 255, 0.3);
                box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
            }
            100% {
                text-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
                box-shadow: 0 0 5px rgba(255, 255, 255, 0.1);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: none;
        }
        .message.error {
            background: #ffe6e6;
            border: 1px solid #ffcccc;
            color: #dc3545;
        }
        .message.success {
            background: #e6ffe6;
            border: 1px solid #ccffcc;
            color: #28a745;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 1000;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            padding: 15px 0;
            text-align: center;
        }

        .copyright {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        @media (max-width: 480px) {
            .copyright {
                font-size: 0.8rem;
            }
        }
    </style>

    <script>
        const container = document.getElementById('container');
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');

        signUpButton.addEventListener('click', () => {
            container.classList.add('right-panel-active');
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove('right-panel-active');
        });

        // Forgot password handler
        const forgotLink = document.querySelector('.forgot');
        if (forgotLink) {
            forgotLink.addEventListener('click', function(e) {
                e.preventDefault();
                showMessage('login', 'Contact administrator');
            });
        }

        function showMessage(formId, message, isError = false) {
            const messageDiv = document.getElementById(formId + 'Message');
            messageDiv.textContent = message;
            messageDiv.style.display = 'block';
            messageDiv.className = 'message ' + (isError ? 'error' : 'success');
        }

        // Handle form submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Password confirmation check for registration
                if (this.id === 'registerForm') {
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('confirm_password').value;
                    
                    if (password !== confirmPassword) {
                        showMessage('register', 'Passwords do not match', true);
                        return;
                    }
                }
                
                const formData = new FormData(this);
                const formId = this.id.replace('Form', '');
                
                // Determine the endpoint based on form
                const endpoint = formId === 'login' 
                    ? '/auth/login' 
                    : '/auth/register';
                
                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams(formData).toString()
                })
                .then(response => {
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.includes('application/json')) {
                        return response.json();
                    } else {
                        return response.text().then(text => {
                            console.error('Server returned HTML instead of JSON:', text.substring(0, 500));
                            throw new Error('Server returned HTML instead of JSON. Check server logs.');
                        });
                    }
                })
                .then(data => {
                    if (data.success) {
                        if (formId === 'register') {
                            showMessage(formId, data.message || 'Account created. Please wait for admin approval.');
                            setTimeout(() => {
                                container.classList.remove('right-panel-active');
                                document.getElementById('registerForm').reset();
                            }, 2000);
                        } else {
                            // Use the exact redirect URL from the server
                            if (data.redirect) {
                                // If redirect is full URL, use it; otherwise use relative path
                                if (data.redirect.startsWith('http')) {
                                    window.location.href = data.redirect;
                                } else {
                                    // Use relative path - browser will resolve correctly
                                    window.location.href = data.redirect.startsWith('/') ? data.redirect : '/' + data.redirect;
                                }
                            } else {
                                window.location.href = '/';
                            }
                        }
                    } else {
                        showMessage(formId, data.message || 'An error occurred. Please try again.', true);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showMessage(formId, 'An error occurred. Please check the browser console and server logs.', true);
                });
            });
        });
    </script>
</body>
</html>
