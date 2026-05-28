<head>
    <link href="assetss/css/yyestate_login.css" rel="stylesheet">
</head>

<div class="container">
    <div class="login-card" id="loginCard">
        <h1 id="formTitle">Welcome Back</h1>
        <p class="subtitle" id="formSubtitle">Please enter your credentials to continue</p>

        <form id="loginForm" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        id="username" 
                        name="username"
                        placeholder="Enter your username"
                        autocomplete="username"
                    >
                </div>
                <div class="error-message" id="usernameError"></div>
            </div>

            <div class="form-group" id="emailGroup" style="display: none;">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <input 
                        type="email" 
                        id="email" 
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                    >
                </div>
                <div class="error-message" id="emailError"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-password" id="togglePassword">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <div class="error-message" id="passwordError"></div>
            </div>

            <div class="form-group" id="confirmPasswordGroup" style="display: none;">
                <label for="confirmPassword">Confirm Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        name="confirmPassword"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                    >
                    <button type="button" class="toggle-password" id="toggleConfirmPassword">
                        <svg id="eyeIcon2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <div class="error-message" id="confirmPasswordError"></div>
            </div>

            <div class="forgot-password" id="forgotPasswordLink">
                <a href="#forgot">Forgot password?</a>
            </div>

            <button type="button" class="btn btn-primary" id="submitBtn" onclick="location.href='dashboard'">
                Login
            </button>

            <button type="button" class="btn btn-secondary" id="googleLogin">
                <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span id="googleBtnText">Login with Google</span>
            </button>

            <div class="switch-form">
                <p id="switchText">Don't have an account? <a href="#" id="switchFormLink">Create account</a></p>
            </div>
        </form>
    </div>
</div>

<script src="assetss/js/helper.js"></script>
<script>
    const form = document.getElementById('loginForm');
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeIcon2 = document.getElementById('eyeIcon2');
    const usernameError = document.getElementById('usernameError');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    const switchFormLink = document.getElementById('switchFormLink');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.getElementById('formSubtitle');
    const submitBtn = document.getElementById('submitBtn');
    const switchText = document.getElementById('switchText');
    const emailGroup = document.getElementById('emailGroup');
    const confirmPasswordGroup = document.getElementById('confirmPasswordGroup');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const googleBtnText = document.getElementById('googleBtnText');
    const loginCard = document.getElementById('loginCard');

    let isLoginMode = true;

    // Switch between login and create account
    function switchForm(e) {
        e.preventDefault();
        isLoginMode = !isLoginMode;
        
        // Trigger animation
        loginCard.style.animation = 'none';
        setTimeout(() => {
            loginCard.style.animation = 'fadeSlideUp 0.6s ease-out';
        }, 10);

        if (isLoginMode) {
            // Switch to login mode
            formTitle.textContent = 'Welcome Back';
            formSubtitle.textContent = 'Please enter your credentials to continue';
            submitBtn.textContent = 'Login';
            switchText.innerHTML = 'Don\'t have an account? <a href="#" id="switchFormLink">Create account</a>';
            googleBtnText.textContent = 'Login with Google';
            emailGroup.style.display = 'none';
            confirmPasswordGroup.style.display = 'none';
            forgotPasswordLink.style.display = 'block';
            password.setAttribute('autocomplete', 'current-password');
        } else {
            // Switch to create account mode
            formTitle.textContent = 'Create Account';
            formSubtitle.textContent = 'Join us today and get started';
            submitBtn.textContent = 'Create Account';
            switchText.innerHTML = 'Already have an account? <a href="#" id="switchFormLink">Login</a>';
            googleBtnText.textContent = 'Sign up with Google';
            emailGroup.style.display = 'block';
            confirmPasswordGroup.style.display = 'block';
            forgotPasswordLink.style.display = 'none';
            password.setAttribute('autocomplete', 'new-password');
        }

        // Clear form and errors
        form.reset();
        clearAllErrors();

        // Reattach event listener to new link
        const newLink = document.getElementById('switchFormLink');
        newLink.addEventListener('click', switchForm);
    }

    switchFormLink.addEventListener('click', switchForm);

    // Password visibility toggle
    function setupPasswordToggle(toggleBtn, passwordField, iconElement) {
        toggleBtn.addEventListener('click', () => {
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
            
            if (type === 'text') {
                iconElement.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                iconElement.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        });
    }

    setupPasswordToggle(togglePassword, password, eyeIcon);
    setupPasswordToggle(toggleConfirmPassword, confirmPassword, eyeIcon2);

    // Clear error on input
    username.addEventListener('input', () => {
        username.classList.remove('error');
        usernameError.classList.remove('show');
    });

    email.addEventListener('input', () => {
        email.classList.remove('error');
        emailError.classList.remove('show');
    });

    password.addEventListener('input', () => {
        password.classList.remove('error');
        passwordError.classList.remove('show');
    });

    confirmPassword.addEventListener('input', () => {
        confirmPassword.classList.remove('error');
        confirmPasswordError.classList.remove('show');
    });

    function clearAllErrors() {
        username.classList.remove('error');
        email.classList.remove('error');
        password.classList.remove('error');
        confirmPassword.classList.remove('error');
        usernameError.classList.remove('show');
        emailError.classList.remove('show');
        passwordError.classList.remove('show');
        confirmPasswordError.classList.remove('show');
    }

    // Form validation
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        let isValid = true;

        // Validate username
        if (username.value.trim() === '') {
            showError(username, usernameError, 'Username is required');
            isValid = false;
        } else if (username.value.length < 3) {
            showError(username, usernameError, 'Username must be at least 3 characters');
            isValid = false;
        }

        // Validate email (only in create account mode)
        if (!isLoginMode) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email.value.trim() === '') {
                showError(email, emailError, 'Email is required');
                isValid = false;
            } else if (!emailRegex.test(email.value)) {
                showError(email, emailError, 'Please enter a valid email address');
                isValid = false;
            }
        }

        // Validate password
        if (password.value === '') {
            showError(password, passwordError, 'Password is required');
            isValid = false;
        } else if (password.value.length < 6) {
            showError(password, passwordError, 'Password must be at least 6 characters');
            isValid = false;
        }

        // Validate confirm password (only in create account mode)
        if (!isLoginMode) {
            if (confirmPassword.value === '') {
                showError(confirmPassword, confirmPasswordError, 'Please confirm your password');
                isValid = false;
            } else if (password.value !== confirmPassword.value) {
                showError(confirmPassword, confirmPasswordError, 'Passwords do not match');
                isValid = false;
            }
        }

        if (isValid) {
            // Simulate successful submission
            if (isLoginMode) {
                alert('Login successful! (This is a demo)');
            } else {
                alert('Account created successfully! (This is a demo)');
            }
            form.reset();
        }
    });

    function showError(input, errorElement, message) {
        input.classList.add('error');
        errorElement.textContent = message;
        errorElement.classList.add('show');
    }

    // Google login/signup button
    document.getElementById('googleLogin').addEventListener('click', () => {
        if (isLoginMode) {
            alert('Google login would be initiated here (This is a demo)');
        } else {
            alert('Google sign up would be initiated here (This is a demo)');
        }
    });
    const encrypted_data = encrypt('justine', 'justonce');
    console.log(encrypted_data);
    const decrypted_data = decrypt(encrypted_data, 'justonce');
    console.log(decrypted_data);
</script>
