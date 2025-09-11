<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/g36.png') }}">
    <title>Registration - {{ config('app.name') }}</title>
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

        .custom-input, .custom-textarea {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(54, 162, 208, 0.2);
            color: #1a1a1a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-input:focus, .custom-textarea:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--primary-blue);
            box-shadow:
                0 0 0 3px rgba(54, 162, 208, 0.1),
                0 4px 12px rgba(54, 162, 208, 0.15);
            transform: translateY(-1px);
        }

        .custom-input.error, .custom-textarea.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .custom-input.success, .custom-textarea.success {
            border-color: var(--green-accent);
            box-shadow: 0 0 0 3px rgba(74, 187, 42, 0.1);
        }

        .custom-input::placeholder, .custom-textarea::placeholder {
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

        .registration-type-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(54, 162, 208, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .registration-type-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--teal-accent) 100%);
            transition: left 0.3s ease;
            z-index: 0;
        }

        .registration-type-btn.active::before {
            left: 0;
        }

        .registration-type-btn.active {
            border-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(54, 162, 208, 0.2);
        }

        .registration-type-btn.active .content {
            position: relative;
            z-index: 1;
        }

        .registration-type-btn.inactive:hover {
            background: rgba(54, 162, 208, 0.05);
            border-color: var(--primary-blue);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(54, 162, 208, 0.1);
        }

        .registration-type-btn .content {
            transition: all 0.3s ease;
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

        .password-strength {
            margin-top: 0.5rem;
        }

        .password-strength-bar {
            height: 4px;
            background: rgba(54, 162, 208, 0.1);
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-fill {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }
        .strength-fair {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }
        .strength-good {
            background: linear-gradient(90deg, var(--green-accent), var(--light-green));
        }
        .strength-strong {
            background: linear-gradient(90deg, var(--green-accent), var(--teal-accent));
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

        .info-badge {
            background: linear-gradient(135deg, rgba(54, 162, 208, 0.1), rgba(104, 213, 79, 0.1));
            border: 1px solid rgba(54, 162, 208, 0.2);
            color: var(--primary-blue);
        }

        @media (max-width: 640px) {
            .glass-card {
                margin: 1rem;
                border-radius: 1rem;
            }

            .registration-type-btn {
                flex: 1;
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
            <div class="mx-auto h-16 w-16 bg-gradient-to-br from-blue-500 to-teal-400 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h2 class="text-4xl font-bold text-primary-brand mb-3">
                Join Our Platform
            </h2>
            <p class="text-lg text-secondary-brand">
                Choose your registration type to get started
            </p>
        </div>

        <!-- Registration Type Selection -->
        <div class="glass-card py-8 px-6 shadow-2xl rounded-2xl sm:px-10">
            <div class="space-y-6 mb-8">
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <label class="flex-1">
                        <input type="radio" name="registration_type" value="employee" class="sr-only" checked>
                        <div class="registration-type-btn active cursor-pointer rounded-xl p-6 text-center">
                            <div class="content">
                                <div class="font-bold text-lg mb-2">Employee</div>
                                <div class="text-sm opacity-90">Join as a job seeker</div>
                            </div>
                        </div>
                    </label>
                    <label class="flex-1">
                        <input type="radio" name="registration_type" value="company" class="sr-only">
                        <div class="registration-type-btn inactive cursor-pointer rounded-xl p-6 text-center">
                            <div class="content">
                                <div class="font-bold text-lg mb-2 text-primary-brand">Company</div>
                                <div class="text-sm text-secondary-brand">Register your business</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Registration Form -->
            <form id="registrationForm" class="space-y-6" method="POST">
                @csrf

                <!-- Alert Messages -->
                <div id="alertContainer"></div>

                <!-- Name Field -->
                <div class="input-group">
                    <label for="name" class="input-label">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" required
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Enter your full name">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="nameSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="nameErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="nameError" class="error-message hidden"></div>
                </div>

                <!-- Company Name Field (Hidden by default) -->
                <div id="companyNameField" class="input-group hidden">
                    <label for="company_name" class="input-label">
                        Company Name <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="company_name" name="company_name" type="text"
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Enter your company name">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="companyNameSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="companyNameErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="companyNameError" class="error-message hidden"></div>
                </div>

                <!-- Email Field -->
                <div class="input-group">
                    <label for="email" class="input-label">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" required
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Enter your email">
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

                <!-- Password Fields -->
                <div class="input-group">
                    <label for="password" class="input-label">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Create a secure password">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="passwordSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="passwordErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="passwordError" class="error-message hidden"></div>

                    <!-- Password Strength Indicator -->
                    <div id="passwordStrength" class="password-strength hidden">
                        <div class="password-strength-bar">
                            <div id="passwordStrengthFill" class="password-strength-fill" style="width: 0%;"></div>
                        </div>
                        <p id="passwordStrengthText" class="text-xs mt-2 text-secondary-brand"></p>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password_confirmation" class="input-label">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="custom-input appearance-none block w-full px-4 py-3 pr-12 border-2 rounded-xl placeholder-gray-400 focus:outline-none focus:ring-0 text-base"
                               placeholder="Confirm your password">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <svg id="passwordConfirmationSuccessIcon" class="validation-icon text-green-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <svg id="passwordConfirmationErrorIcon" class="validation-icon text-red-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div id="passwordConfirmationError" class="error-message hidden"></div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="submitBtn"
                            class="btn-primary group relative w-full flex justify-center py-3 px-4 text-base font-semibold rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="btnText">Register as Employee</span>
                        <span id="btnLoader" class="hidden ml-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>

                <!-- Note about address -->
                <div class="text-center">
                    <div class="info-badge rounded-xl px-4 py-3">
                        <div class="flex items-center justify-center">
                            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm font-medium">
                                Complete your profile after registration
                            </span>
                        </div>
                    </div>
                </div>
            </form>

            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full divider-gradient"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-secondary-brand font-medium">Already have an account?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('login') }}" class="btn-secondary w-full flex justify-center py-3 px-4 border rounded-xl text-base font-semibold focus:outline-none focus:ring-2 focus:ring-offset-2">
                        Sign In Instead
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            // Validation functions
            function validateName(name) {
                return name.trim().length > 0 && name.length <= 255;
            }

            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email) && email.length <= 255;
            }

            function validatePassword(password) {
                return password.length >= 8;
            }

            function validatePasswordMatch(password, confirmation) {
                return password === confirmation && password.length > 0;
            }

            function getPasswordStrength(password) {
                let strength = 0;
                let feedback = [];

                if (password.length >= 8) strength += 1;
                else feedback.push("At least 8 characters");

                if (/[a-z]/.test(password)) strength += 1;
                else feedback.push("lowercase letter");

                if (/[A-Z]/.test(password)) strength += 1;
                else feedback.push("uppercase letter");

                if (/\d/.test(password)) strength += 1;
                else feedback.push("number");

                if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                else feedback.push("special character");

                const levels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
                const colors = ['strength-weak', 'strength-weak', 'strength-fair', 'strength-good', 'strength-strong'];

                return {
                    strength: Math.min(strength, 4),
                    level: levels[strength] || 'Very Weak',
                    color: colors[strength] || 'strength-weak',
                    feedback: feedback
                };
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
            $('#name').on('input blur', function() {
                const name = $(this).val().trim();

                if (name === '') {
                    clearFieldValidation('name');
                    return;
                }

                if (!validateName(name)) {
                    showFieldError('name', 'Name is required and must be less than 255 characters');
                } else {
                    showFieldSuccess('name');
                }
            });

            $('#company_name').on('input blur', function() {
                const companyName = $(this).val().trim();
                const registrationType = $('input[name="registration_type"]:checked').val();

                if (registrationType !== 'company') return;

                if (companyName === '') {
                    clearFieldValidation('companyName');
                    return;
                }

                if (!validateName(companyName)) {
                    showFieldError('companyName', 'Company name is required and must be less than 255 characters');
                } else {
                    showFieldSuccess('companyName');
                }
            });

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

            $('#password').on('input', function() {
                const password = $(this).val();
                const strengthIndicator = $('#passwordStrength');
                const strengthFill = $('#passwordStrengthFill');
                const strengthText = $('#passwordStrengthText');

                if (password === '') {
                    clearFieldValidation('password');
                    strengthIndicator.addClass('hidden');
                    return;
                }

                const strength = getPasswordStrength(password);
                strengthIndicator.removeClass('hidden');

                // Update strength bar
                strengthFill.removeClass('strength-weak strength-fair strength-good strength-strong')
                          .addClass(strength.color)
                          .css('width', `${(strength.strength + 1) * 20}%`);

                strengthText.text(`${strength.level}${strength.feedback.length > 0 ? ' - Missing: ' + strength.feedback.join(', ') : ''}`);

                if (!validatePassword(password)) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                } else {
                    showFieldSuccess('password');
                }

                // Revalidate password confirmation if it has value
                const confirmation = $('#password_confirmation').val();
                if (confirmation) {
                    $('#password_confirmation').trigger('input');
                }
            });

            $('#password_confirmation').on('input', function() {
                const password = $('#password').val();
                const confirmation = $(this).val();

                if (confirmation === '') {
                    clearFieldValidation('passwordConfirmation');
                    return;
                }

                if (!validatePasswordMatch(password, confirmation)) {
                    showFieldError('passwordConfirmation', 'Passwords do not match');
                } else {
                    showFieldSuccess('passwordConfirmation');
                }
            });

            // Handle registration type selection
            $('input[name="registration_type"]').change(function() {
                const selectedType = $(this).val();
                const companyNameField = $('#companyNameField');
                const companyNameInput = $('#company_name');
                const btnText = $('#btnText');

                // Update UI based on selection
                $('.registration-type-btn').removeClass('active').addClass('inactive');
                $(this).parent().find('.registration-type-btn')
                    .removeClass('inactive')
                    .addClass('active');

                // Update form based on selection
                if (selectedType === 'company') {
                    companyNameField.removeClass('hidden');
                    companyNameInput.attr('required', true);
                    btnText.text('Register as Company');
                } else {
                    companyNameField.addClass('hidden');
                    companyNameInput.attr('required', false);
                    clearFieldValidation('companyName');
                    btnText.text('Register as Employee');
                }
            });

            // Form validation before submit
            function validateForm() {
                let isValid = true;
                const name = $('#name').val().trim();
                const email = $('#email').val().trim();
                const password = $('#password').val();
                const passwordConfirmation = $('#password_confirmation').val();
                const registrationType = $('input[name="registration_type"]:checked').val();
                const companyName = $('#company_name').val().trim();

                // Name validation
                if (!name) {
                    showFieldError('name', 'Full name is required');
                    isValid = false;
                } else if (!validateName(name)) {
                    showFieldError('name', 'Name must be less than 255 characters');
                    isValid = false;
                }

                // Company name validation (if company registration)
                if (registrationType === 'company') {
                    if (!companyName) {
                        showFieldError('companyName', 'Company name is required');
                        isValid = false;
                    } else if (!validateName(companyName)) {
                        showFieldError('companyName', 'Company name must be less than 255 characters');
                        isValid = false;
                    }
                }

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

                // Password confirmation validation
                if (!passwordConfirmation) {
                    showFieldError('passwordConfirmation', 'Password confirmation is required');
                    isValid = false;
                } else if (!validatePasswordMatch(password, passwordConfirmation)) {
                    showFieldError('passwordConfirmation', 'Passwords do not match');
                    isValid = false;
                }

                return isValid;
            }

            // Handle form submission
            $('#registrationForm').submit(function(e) {
                e.preventDefault();

                // Validate form
                if (!validateForm()) {
                    return;
                }

                const submitBtn = $('#submitBtn');
                const btnText = $('#btnText');
                const btnLoader = $('#btnLoader');
                const alertContainer = $('#alertContainer');
                const registrationType = $('input[name="registration_type"]:checked').val();

                // Show loading state
                submitBtn.attr('disabled', true);
                btnLoader.removeClass('hidden');
                btnText.text('Processing...');
                alertContainer.empty();

                // Determine the endpoint based on registration type
                const endpoint = registrationType === 'company' ? '/api/v1/register-company' : '/api/v1/register';

                // Prepare form data
                const formData = new FormData();
                formData.append('name', $('#name').val().trim());
                formData.append('email', $('#email').val().trim());
                formData.append('password', $('#password').val());
                formData.append('password_confirmation', $('#password_confirmation').val());

                if (registrationType === 'company') {
                    formData.append('company_name', $('#company_name').val().trim());
                }

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: endpoint,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        // Show success message
                        alertContainer.html(`
                            <div class="alert-success border rounded-xl p-4 mb-4">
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
                                            Redirecting you to email verification...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `);

                        // Redirect to OTP verification page
                        setTimeout(function() {
                            window.location.href = '/verify-otp?email=' + encodeURIComponent($('#email').val().trim());
                        }, 1500);
                    },
                    error: function(xhr) {
                        let errorMessage = 'Registration failed. Please try again.';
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
                        } else if (xhr.status === 422) {
                            errorMessage = 'Please check your input and try again.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please try again later.';
                        }

                        alertContainer.html(`
                            <div class="alert-error border rounded-xl p-4 mb-4">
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

                        // Scroll to top to show error
                        $('html, body').animate({ scrollTop: 0 }, 500);
                    },
                    complete: function() {
                        // Reset loading state
                        submitBtn.attr('disabled', false);
                        btnLoader.addClass('hidden');
                        const registrationType = $('input[name="registration_type"]:checked').val();
                        btnText.text(registrationType === 'company' ? 'Register as Company' : 'Register as Employee');
                    }
                });
            });

            // Auto-focus name field
            $('#name').focus();

            // Clear validation when form is reset
            $('#registrationForm')[0].addEventListener('reset', function() {
                clearFieldValidation('name');
                clearFieldValidation('companyName');
                clearFieldValidation('email');
                clearFieldValidation('password');
                clearFieldValidation('passwordConfirmation');
                $('#passwordStrength').addClass('hidden');
                $('#alertContainer').empty();
            });
        });
    </script>
</body>
</html>
