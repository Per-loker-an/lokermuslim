<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/g36.png') }}">
    <title>Verify OTP - {{ config('app.name') }}</title>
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
            color: #1a1a1a;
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
            transform: translateY(-1px) scale(1.02);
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

        .btn-secondary:focus {
            box-shadow: 0 0 0 3px rgba(54, 162, 208, 0.3);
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

        .text-accent-brand {
            color: var(--teal-accent);
        }

        .divider-gradient {
            background: linear-gradient(90deg, transparent 0%, var(--primary-blue) 50%, transparent 100%);
            height: 1px;
        }

        .otp-input {
            font-family: 'SF Mono', Monaco, 'Inconsolata', 'Roboto Mono', 'Consolas', 'Courier New', monospace;
            letter-spacing: 0.5em;
            font-size: 1.75rem;
            text-align: center;
            padding: 1.5rem;
            font-weight: 600;
        }

        .otp-input:focus {
            letter-spacing: 0.6em;
        }

        .error-message {
            font-size: 0.875rem;
            color: #ef4444;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
        }

        .validation-icon {
            width: 1rem;
            height: 1rem;
            margin-right: 0.25rem;
        }

        .resend-timer {
            color: var(--muted-teal);
            font-size: 0.875rem;
        }

        .countdown {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .email-highlight {
            background: linear-gradient(135deg, rgba(54, 162, 208, 0.1), rgba(104, 213, 79, 0.1));
            border: 1px solid rgba(54, 162, 208, 0.2);
            color: var(--primary-blue);
            padding: 0.25rem 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        .logo-gradient {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--teal-accent) 50%, var(--green-accent) 100%);
            animation: gradientShift 3s ease-in-out infinite alternate;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .pulse-ring {
            animation: pulseRing 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
        }

        @keyframes pulseRing {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(2.4); opacity: 0; }
        }

        .help-link {
            color: var(--primary-blue);
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .help-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(90deg, var(--primary-blue), var(--teal-accent));
            transition: width 0.3s ease;
        }

        .help-link:hover::after {
            width: 100%;
        }

        .help-link:hover {
            color: var(--deep-teal);
        }

        @media (max-width: 640px) {
            .glass-card {
                margin: 1rem;
                border-radius: 1rem;
            }

            .otp-input {
                font-size: 1.5rem;
                letter-spacing: 0.3em;
                padding: 1.25rem;
            }

            .otp-input:focus {
                letter-spacing: 0.4em;
            }
        }
    </style>
</head>
<body class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="max-w-md mx-auto space-y-8">
        <div class="text-center">
            <!-- Logo with pulse animation -->
            <div class="relative mx-auto h-16 w-16 mb-6">
                <div class="absolute inset-0 logo-gradient rounded-2xl opacity-20 pulse-ring"></div>
                <div class="relative logo-gradient rounded-2xl h-full w-full flex items-center justify-center shadow-lg">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl font-bold text-primary-brand mb-3">
                Check Your Email
            </h2>
            <p class="text-lg text-secondary-brand mb-4">
                Enter the verification code sent to
            </p>
            <div class="email-highlight inline-block">
                <span id="userEmail">{{ $email ?? '' }}</span>
            </div>
        </div>

        <div class="glass-card py-10 px-6 shadow-2xl rounded-2xl sm:px-12">
            <!-- Alert Messages -->
            <div id="alertContainer" class="mb-6"></div>

            <!-- OTP Verification Form -->
            <form id="verifyOtpForm" class="space-y-6">
                @csrf
                <input type="hidden" id="email" name="email" value="{{ $email ?? '' }}">

                <!-- OTP Input -->
                <div>
                    <label for="otp" class="block text-sm font-medium text-primary-brand mb-3 text-center">
                        Verification Code <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="otp" name="otp" type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" required
                               class="custom-input otp-input appearance-none block w-full border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0"
                               placeholder="000000">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="otpSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="otpErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="otpError" class="error-message hidden"></div>
                    <p class="mt-2 text-xs text-secondary-brand text-center">Enter the 6-digit code from your email</p>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-primary group relative w-full flex justify-center py-4 px-4 border border-transparent text-base font-semibold rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-4">
                            <svg id="verifyIcon" class="h-5 w-5 text-white opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </span>
                        <span id="btnText">Verify Code</span>
                        <span id="btnLoader" class="hidden ml-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full divider-gradient"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-secondary-brand font-medium">Didn't receive the code?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <button id="resendOtpBtn" type="button" class="btn-secondary w-full flex justify-center py-3 px-4 border rounded-xl shadow-sm text-base font-semibold focus:outline-none focus:ring-2 focus:ring-offset-2">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span id="resendBtnText">Resend Code</span>
                    </button>
                    <div id="resendTimer" class="text-center mt-3 resend-timer hidden">
                        Resend available in <span id="countdown" class="countdown">60</span> seconds
                    </div>
                </div>
            </div>

            <!-- Additional Help -->
            <div class="mt-10 text-center space-y-4">
                <div class="bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl p-4 border border-blue-100">
                    <p class="text-sm text-secondary-brand mb-2">
                        <svg class="h-4 w-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        Check your spam folder if you don't see the email
                    </p>
                </div>

                <a href="/register" class="help-link text-sm font-medium">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Registration
                </a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const email = $('#email').val();
            let resendCountdown = 0;
            let countdownTimer;

            // Validation functions
            function validateOTP(otp) {
                const otpRegex = /^\d{6}$/;
                return otpRegex.test(otp);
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

            function startResendTimer() {
                resendCountdown = 60;
                $('#resendOtpBtn').attr('disabled', true);
                $('#resendTimer').removeClass('hidden');
                $('#resendBtnText').text('Resending...');

                countdownTimer = setInterval(function() {
                    resendCountdown--;
                    $('#countdown').text(resendCountdown);

                    if (resendCountdown <= 0) {
                        clearInterval(countdownTimer);
                        $('#resendOtpBtn').attr('disabled', false);
                        $('#resendTimer').addClass('hidden');
                        $('#resendBtnText').text('Resend Code');
                    }
                }, 1000);
            }

            // Auto-focus OTP input
            $('#otp').focus();

            // Handle OTP input formatting and validation
            $('#otp').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(value);

                if (value === '') {
                    clearFieldValidation('otp');
                    return;
                }

                if (value.length < 6) {
                    showFieldError('otp', 'Code must be exactly 6 digits');
                } else if (!validateOTP(value)) {
                    showFieldError('otp', 'Please enter a valid 6-digit code');
                } else {
                    showFieldSuccess('otp');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const otp = $('#otp').val().trim();
                const email = $('#email').val().trim();

                // Email validation (basic check since it's pre-filled)
                if (!email) {
                    showFieldError('otp', 'Email is missing. Please go back to registration.');
                    isValid = false;
                }

                // OTP validation
                if (!otp) {
                    showFieldError('otp', 'Verification code is required');
                    isValid = false;
                } else if (!validateOTP(otp)) {
                    showFieldError('otp', 'Please enter a valid 6-digit code');
                    isValid = false;
                }

                return isValid;
            }

            // Handle OTP verification form submission
            $('#verifyOtpForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const verifyIcon = $('#verifyIcon');
                const alertContainer = $('#alertContainer');

                // Show loading state
                submitBtn.attr('disabled', true);
                verifyIcon.addClass('hidden');
                btnLoader.removeClass('hidden');
                btnText.text('Verifying...');
                alertContainer.empty();

                const formData = {
                    email: $('#email').val().trim(),
                    otp: parseInt($('#otp').val().trim())
                };

                $.ajax({
                    url: '/api/v1/verify-otp',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        // Save token to localStorage
                        if (response.token) {
                            localStorage.setItem('auth_token', response.token);
                        }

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
                                            ${response.message}
                                        </p>
                                        <p class="text-sm opacity-80 mt-1">
                                            Welcome to our platform!
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Update button to show success
                        btnText.text('Verified!');
                        showFieldSuccess('otp');

                        // Redirect to dashboard after successful verification
                        setTimeout(() => {
                            if (response.role === 'company') {
                                window.location.href = '/dashboard';
                            } else if (response.role === 'employee') {
                                window.location.href = '/';
                            } else {
                                window.location.href = '/dashboard';
                            }
                        }, 1500);
                    },
                    error: function(xhr) {
                        let errorMessage = 'Verification failed. Please try again.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 400) {
                            errorMessage = 'Invalid or expired code. Please check and try again.';
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid code format. Please check your input.';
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
                                        <p class="text-sm opacity-80 mt-1">
                                            Please try entering the code again.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear OTP input on error and show field error
                        $('#otp').val('').focus();
                        clearFieldValidation('otp');
                        showFieldError('otp', 'Invalid or expired code');
                    },
                    complete: function() {
                        submitBtn.attr('disabled', false);
                        verifyIcon.removeClass('hidden');
                        btnLoader.addClass('hidden');
                        if (btnText.text() !== 'Verified!') {
                            btnText.text('Verify Code');
                        }
                    }
                });
            });

            // Handle Resend OTP button
            $('#resendOtpBtn').click(function() {
                if (resendCountdown > 0) return;

                const btn = $(this);
                const originalHtml = btn.html();
                const alertContainer = $('#alertContainer');

                btn.attr('disabled', true);
                btn.html(`
                    <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Sending...
                `);
                alertContainer.empty();

                $.ajax({
                    url: '/api/v1/resend-otp',
                    type: 'POST',
                    data: { email: email },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    success: function(response) {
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
                                            ${response.message}
                                        </p>
                                        <p class="text-sm opacity-80 mt-1">
                                            Please check your email for the new code.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Clear and focus OTP input
                        $('#otp').val('').focus();
                        clearFieldValidation('otp');

                        // Start countdown timer
                        startResendTimer();
                    },
                    error: function(xhr) {
                        let errorMessage = 'Failed to resend code';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid email address';
                        } else if (xhr.status === 429) {
                            errorMessage = 'Too many requests. Please wait before trying again.';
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
                                        <p class="text-sm opacity-80 mt-1">
                                            Please try again in a few moments.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);
                    },
                    complete: function() {
                        if (!$('#resendTimer').hasClass('hidden')) {
                            // Timer started, keep button disabled
                            return;
                        }
                        btn.attr('disabled', false);
                        btn.html(originalHtml);
                    }
                });
            });

            // Handle Enter key press on OTP input
            $('#otp').keypress(function(e) {
                if (e.which == 13) {
                    $('#verifyOtpForm').submit();
                }
            });

            // Handle numeric input only
            $('#otp').keydown(function(e) {
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13]) !== -1 ||
                    (e.keyCode === 65 && e.ctrlKey === true) ||
                    (e.keyCode === 67 && e.ctrlKey === true) ||
                    (e.keyCode === 86 && e.ctrlKey === true) ||
                    (e.keyCode === 88 && e.ctrlKey === true)) {
                    return;
                }
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }
            });

            // Auto-submit when 6 digits are entered
            $('#otp').on('input', function() {
                const value = $(this).val();
                if (value.length === 6 && validateOTP(value)) {
                    setTimeout(function() {
                        $('#verifyOtpForm').submit();
                    }, 300);
                }
            });

            // Initialize email display
            if (email) {
                $('#userEmail').text(email);
            }

            // Check if email parameter is missing and show error
            if (!email) {
                $('#alertContainer').html(`
                    <div class="alert-error border rounded-xl p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium">
                                    Email address is missing
                                </p>
                                <p class="text-sm opacity-80 mt-1">
                                    Please go back to registration and try again.
                                </p>
                            </div>
                        </div>
                    </div>
                `);

                $('#submitBtn').attr('disabled', true);
                $('#resendOtpBtn').attr('disabled', true);
            }
        });
    </script>
</body>
</html>
