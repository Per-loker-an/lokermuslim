<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/g36.png') }}">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --primary-blue: #36a2d0;
            --teal-accent: #68d54f;
            --blue-secondary: #207a95;
            --green-accent: #4abb2a;
            --sage-green: #5da241;
            --muted-teal: #45848e;
            --light-green: #85c06c;
            --pale-green: #68c08c;
            --soft-blue: #76a8c0;
            --deep-teal: #0c7cac;
        }

        body {
            background: linear-gradient(135deg, #ffffff 0%, #f8fffe 25%, #eefaf8 50%, #e8f8f5 75%, #ffffff 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(54, 162, 208, 0.1);
            box-shadow:
                0 20px 40px rgba(54, 162, 208, 0.08),
                0 1px 3px rgba(12, 124, 172, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .custom-input {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(54, 162, 208, 0.2);
            color: #1a1a1a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-input:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--primary-blue);
            box-shadow:
                0 0 0 3px rgba(54, 162, 208, 0.1),
                0 4px 12px rgba(54, 162, 208, 0.15);
            transform: translateY(-1px);
        }

        .custom-input.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .custom-input.success {
            border-color: var(--green-accent);
            box-shadow: 0 0 0 3px rgba(74, 187, 42, 0.1);
        }

        .custom-input::placeholder {
            color: rgba(69, 132, 142, 0.7);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--deep-teal) 100%);
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--teal-accent) 0%, var(--green-accent) 100%);
            transition: left 0.3s ease;
            z-index: 0;
        }

        .btn-primary:hover::before {
            left: 0;
        }

        .btn-primary span {
            position: relative;
            z-index: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(54, 162, 208, 0.3);
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 3px rgba(54, 162, 208, 0.3);
        }

        .logo-gradient {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--teal-accent) 50%, var(--green-accent) 100%);
            animation: gradientShift 3s ease-in-out infinite alternate;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.03;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            width: 120px;
            height: 120px;
            background: var(--primary-blue);
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 80px;
            height: 80px;
            background: var(--teal-accent);
            top: 60%;
            right: 20%;
            animation-delay: -5s;
        }

        .shape:nth-child(3) {
            width: 200px;
            height: 200px;
            background: var(--green-accent);
            bottom: 10%;
            left: 20%;
            animation-delay: -10s;
        }

        .shape:nth-child(4) {
            width: 60px;
            height: 60px;
            background: var(--deep-teal);
            top: 40%;
            right: 10%;
            animation-delay: -15s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            50% { transform: translateY(10px) rotate(-5deg); }
            75% { transform: translateY(-15px) rotate(3deg); }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(74, 187, 42, 0.1) 0%, rgba(133, 192, 108, 0.1) 100%);
            border: 1px solid rgba(74, 187, 42, 0.2);
            color: var(--green-accent);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(252, 165, 165, 0.1) 100%);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        .text-primary-brand {
            color: var(--primary-blue);
        }

        .text-secondary-brand {
            color: var(--muted-teal);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(54, 162, 208, 0.2);
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: rgba(54, 162, 208, 0.05);
            border-color: var(--primary-blue);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(54, 162, 208, 0.15);
        }

        .divider-gradient {
            background: linear-gradient(90deg, transparent 0%, var(--primary-blue) 50%, transparent 100%);
            height: 1px;
        }

        .checkbox-custom {
            accent-color: var(--primary-blue);
        }

        .link-brand {
            color: var(--primary-blue);
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
        }

        .link-brand::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(90deg, var(--primary-blue), var(--teal-accent));
            transition: width 0.3s ease;
        }

        .link-brand:hover::after {
            width: 100%;
        }

        .link-brand:hover {
            color: var(--deep-teal);
        }

        .validation-icon {
            width: 1rem;
            height: 1rem;
            margin-right: 0.25rem;
        }

        .error-message {
            font-size: 0.875rem;
            color: #ef4444;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-label {
            color: var(--primary-blue);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }

        .password-toggle {
            color: var(--muted-teal);
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary-blue);
            transform: scale(1.1);
        }

        @media (max-width: 640px) {
            .glass-card {
                margin: 1rem;
                border-radius: 1rem;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="text-center">
            <div class="mx-auto h-16 w-16 logo-gradient rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="text-4xl font-bold text-primary-brand mb-3">
                Welcome Back
            </h2>
            <p class="text-lg text-secondary-brand">
                Sign in to continue your journey
            </p>
        </div>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="glass-card py-10 px-6 shadow-2xl rounded-2xl sm:px-12">
            <!-- Alert Messages -->
            <div id="alertContainer" class="mb-6"></div>

            <form id="loginForm" class="space-y-6" method="POST">
                @csrf

                <!-- Email Field -->
                <div class="input-group">
                    <label for="email" class="input-label">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="custom-input appearance-none block w-full px-4 py-3 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Enter your email address">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="emailSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="emailErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="emailError" class="error-message hidden"></div>
                </div>

                <!-- Password Field -->
                <div class="input-group">
                    <label for="password" class="input-label">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Enter your password">
                        <div class="absolute inset-y-0 right-0 flex items-center">
                            <div class="pr-1">
                                <svg id="passwordSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <svg id="passwordErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <button type="button" id="togglePassword" class="password-toggle pr-4 focus:outline-none">
                                <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg id="eyeOffIcon" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div id="passwordError" class="error-message hidden"></div>
                </div>

                <!-- Remember me & Forgot password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember_me" type="checkbox"
                               class="checkbox-custom h-4 w-4 rounded">
                        <label for="remember_me" class="ml-3 text-sm text-secondary-brand">
                            Remember me
                        </label>
                    </div>

                    <div>
                        <a href="#" class="link-brand text-sm font-medium">
                            Forgot password?
                        </a>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-primary group relative w-full flex justify-center py-3 px-4 text-base font-semibold rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-4">
                            <svg id="lockIcon" class="h-5 w-5 text-white opacity-70" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            <svg id="loadingIcon" class="hidden h-5 w-5 text-white opacity-70 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        <span id="btnText">Sign In</span>
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full divider-gradient"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-secondary-brand font-medium">Don't have an account?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('register') }}"
                       class="btn-secondary w-full flex justify-center py-3 px-4 border rounded-xl text-base font-semibold focus:outline-none focus:ring-2 focus:ring-offset-2">
                        Create New Account
                    </a>
                </div>
            </div>
        </div>

        <!-- Role Badge -->
        <div id="roleBadge" class="hidden mt-6 text-center">
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-gradient-to-r from-green-50 to-blue-50 border border-green-200">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span id="roleText" class="text-primary-brand">Logged in successfully</span>
            </span>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Validation functions
            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email) && email.length <= 255;
            }

            function validatePassword(password) {
                return password.length >= 8;
            }

            function showFieldError(fieldId, message) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('success').addClass('error');
                errorDiv.html(`
                    <svg class="validation-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    ${message}
                `).removeClass('hidden');

                successIcon.addClass('hidden');
                errorIcon.removeClass('hidden');
            }

            function showFieldSuccess(fieldId) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('error').addClass('success');
                errorDiv.addClass('hidden');

                successIcon.removeClass('hidden');
                errorIcon.addClass('hidden');
            }

            function clearFieldValidation(fieldId) {
                const field = $(`#${fieldId}`);
                const errorDiv = $(`#${fieldId}Error`);
                const successIcon = $(`#${fieldId}SuccessIcon`);
                const errorIcon = $(`#${fieldId}ErrorIcon`);

                field.removeClass('error success');
                errorDiv.addClass('hidden');
                successIcon.addClass('hidden');
                errorIcon.addClass('hidden');
            }

            // Real-time validation
            $('#email').on('input blur', function() {
                const email = $(this).val().trim();

                if (email === '') {
                    clearFieldValidation('email');
                    return;
                }

                if (!validateEmail(email)) {
                    showFieldError('email', 'Please enter a valid email address (max 255 characters)');
                } else {
                    showFieldSuccess('email');
                }
            });

            $('#password').on('input blur', function() {
                const password = $(this).val();

                if (password === '') {
                    clearFieldValidation('password');
                    return;
                }

                if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                } else {
                    showFieldSuccess('password');
                }
            });

            // Toggle password visibility
            $('#togglePassword').click(function() {
                const passwordField = $('#password');
                const eyeIcon = $('#eyeIcon');
                const eyeOffIcon = $('#eyeOffIcon');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    eyeIcon.addClass('hidden');
                    eyeOffIcon.removeClass('hidden');
                } else {
                    passwordField.attr('type', 'password');
                    eyeIcon.removeClass('hidden');
                    eyeOffIcon.addClass('hidden');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const email = $('#email').val().trim();
                const password = $('#password').val();

                // Email validation
                if (!email) {
                    showFieldError('email', 'Email address is required');
                    isValid = false;
                } else if (!validateEmail(email)) {
                    showFieldError('email', 'Please enter a valid email address (max 255 characters)');
                    isValid = false;
                }

                // Password validation
                if (!password) {
                    showFieldError('password', 'Password is required');
                    isValid = false;
                } else if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                    isValid = false;
                }

                return isValid;
            }

            // Handle form submission
            $('#loginForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const lockIcon = $('#lockIcon');
                const loadingIcon = $('#loadingIcon');
                const alertContainer = $('#alertContainer');
                const roleBadge = $('#roleBadge');

                // Show loading state
                submitBtn.attr('disabled', true);
                lockIcon.addClass('hidden');
                loadingIcon.removeClass('hidden');
                btnText.text('Signing in...');
                alertContainer.empty();
                roleBadge.addClass('hidden');

                // Prepare form data
                const formData = {
                    email: $('#email').val().trim(),
                    password: $('#password').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                $.ajax({
                    url: '/api/v1/login',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Show success message
                        alertContainer.html(`
                            <div class="alert-success border rounded-xl p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium">
                                            Login successful! Welcome back, ${response.user}
                                        </p>
                                        <p class="text-sm opacity-80 mt-1">
                                            Role: ${response.role.charAt(0).toUpperCase() + response.role.slice(1)}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Show role badge
                        $('#roleText').text(`Logged in as ${response.role.charAt(0).toUpperCase() + response.role.slice(1)}`);
                        roleBadge.removeClass('hidden');

                        // Store token
                        localStorage.setItem('auth_token', response.token);

                        // Redirect based on role after a short delay
                        setTimeout(function() {
                            if (response.role === 'employee') {
                                window.location.href = '/'; // Redirect to homepage for employee
                            } else if (response.role === 'company') {
                                window.location.href = '/dashboard'; // Redirect to dashboard for company
                            } else if (response.role === 'admin') {
                                window.location.href = response.redirect || '/admin/dashboard'; // Admin dashboard
                            }
                        }, 1500);
                    },
                    error: function(xhr) {
                        let errorMessage = 'Login failed. Please try again.';
                        let errorDetails = '';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            if (xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                errorDetails = '<ul class="mt-2 text-sm opacity-80 space-y-1">';
                                Object.keys(errors).forEach(function(key) {
                                    errors[key].forEach(function(error) {
                                        errorDetails += `<li>• ${error}</li>`;
                                    });
                                });
                                errorDetails += '</ul>';
                            }
                        } else if (xhr.status === 401) {
                            errorMessage = 'Invalid credentials. Please check your email and password.';
                        } else if (xhr.status === 403) {
                            errorMessage = 'Account access restricted. Please contact support.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please try again later.';
                        }

                        alertContainer.html(`
                            <div class="alert-error border rounded-xl p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium">
                                            ${errorMessage}
                                        </p>
                                        ${errorDetails}
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear password field on error
                        $('#password').val('');
                        clearFieldValidation('password');
                    },
                    complete: function() {
                        // Reset loading state
                        submitBtn.attr('disabled', false);
                        lockIcon.removeClass('hidden');
                        loadingIcon.addClass('hidden');
                        btnText.text('Sign In');
                    }
                });
            });

            // Auto-focus email field
            $('#email').focus();

            // Handle Enter key in password field
            $('#password').keypress(function(e) {
                if (e.which == 13) {
                    $('#loginForm').submit();
                }
            });

            // Clear validation when form is reset
            $('#loginForm')[0].addEventListener('reset', function() {
                clearFieldValidation('email');
                clearFieldValidation('password');
                $('#alertContainer').empty();
            });
        });
    </script>
</body>
</html>
