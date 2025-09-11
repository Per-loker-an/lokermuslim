<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/g36.png') }}">
    <title>My Profile - {{ config('app.name') }}</title>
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

        .custom-input, .custom-select {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(54, 162, 208, 0.2);
            color: #1a1a1a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-input:focus, .custom-select:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--primary-blue);
            box-shadow:
                0 0 0 3px rgba(54, 162, 208, 0.1),
                0 4px 12px rgba(54, 162, 208, 0.15);
            transform: translateY(-1px);
        }

        .custom-input.error, .custom-select.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .custom-input.success, .custom-select.success {
            border-color: var(--green-accent);
            box-shadow: 0 0 0 3px rgba(74, 187, 42, 0.1);
        }

        .custom-input:disabled, .custom-select:disabled {
            background: rgba(248, 250, 252, 0.8);
            color: var(--muted-teal);
            cursor: not-allowed;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--deep-teal) 100%);
            border: none;
            color: white;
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
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(54, 162, 208, 0.3);
        }

        .btn-primary:focus {
            color: white;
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

        .btn-danger {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #dc2626;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.05);
            border-color: #ef4444;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.15);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-blue);
            box-shadow: 0 8px 25px rgba(54, 162, 208, 0.2);
            transition: all 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(54, 162, 208, 0.3);
        }

        .avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--teal-accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
            border: 4px solid var(--primary-blue);
            box-shadow: 0 8px 25px rgba(54, 162, 208, 0.2);
            transition: all 0.3s ease;
        }

        .avatar-placeholder:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(54, 162, 208, 0.3);
        }

        .progress-bar {
            height: 10px;
            background: rgba(54, 162, 208, 0.1);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--teal-accent));
            border-radius: 8px;
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .info-card {
            border-left: 4px solid var(--primary-blue);
            background: linear-gradient(135deg, rgba(54, 162, 208, 0.05) 0%, rgba(104, 213, 79, 0.05) 100%);
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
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

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(54, 162, 208, 0.2);
            border-top: 4px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .dropdown-loading {
            opacity: 0.6;
            pointer-events: none;
            position: relative;
        }

        .dropdown-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 12px;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(54, 162, 208, 0.2);
            border-top: 2px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            transform: translateY(-50%);
        }

        .file-upload-area {
            border: 2px dashed rgba(54, 162, 208, 0.3);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            background: rgba(54, 162, 208, 0.02);
        }

        .file-upload-area:hover {
            border-color: var(--primary-blue);
            background: rgba(54, 162, 208, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(54, 162, 208, 0.1);
        }

        .file-upload-area.dragover {
            border-color: var(--teal-accent);
            background: rgba(104, 213, 79, 0.1);
            transform: scale(1.02);
        }

        .status-complete {
            color: var(--green-accent);
        }

        .status-incomplete {
            color: #ef4444;
        }

        .status-dot-complete {
            background-color: var(--green-accent);
            box-shadow: 0 0 8px rgba(74, 187, 42, 0.3);
        }

        .status-dot-incomplete {
            background-color: #ef4444;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.3);
        }

        .text-brand-primary {
            color: var(--primary-blue);
        }

        .text-brand-secondary {
            color: var(--muted-teal);
        }

        .text-brand-accent {
            color: var(--teal-accent);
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
            opacity: 0.02;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            width: 100px;
            height: 100px;
            background: var(--primary-blue);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            background: var(--teal-accent);
            top: 70%;
            right: 15%;
            animation-delay: -8s;
        }

        .shape:nth-child(3) {
            width: 150px;
            height: 150px;
            background: var(--green-accent);
            bottom: 5%;
            left: 15%;
            animation-delay: -16s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            50% { transform: translateY(10px) rotate(-5deg); }
            75% { transform: translateY(-15px) rotate(3deg); }
        }

        .navbar-brand {
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title {
            color: var(--primary-blue);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--teal-accent));
            border-radius: 2px;
        }

        @media (max-width: 768px) {
            .profile-avatar, .avatar-placeholder {
                width: 100px;
                height: 100px;
            }

            .avatar-placeholder {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="text-center">
            <div class="spinner"></div>
            <p class="mt-4 text-lg font-medium text-brand-primary">Loading...</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="glass-card border-b-0 rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <span class="text-2xl font-bold navbar-brand">
                            DevJobs
                        </span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-brand-secondary hover:text-brand-primary px-3 py-2 rounded-md font-medium transition-colors">Dashboard</a>
                    <a href="/" class="text-brand-secondary hover:text-brand-primary px-3 py-2 rounded-md font-medium transition-colors">Home</a>
                    <button id="logoutBtn" class="text-brand-secondary hover:text-brand-primary px-3 py-2 rounded-md font-medium transition-colors">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Profile Header -->
        <div class="glass-card rounded-2xl p-8 mb-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between">
                <div class="mb-6 lg:mb-0">
                    <h1 class="text-4xl font-bold text-brand-primary mb-2">My Profile</h1>
                    <p class="text-brand-secondary text-lg">Manage your account information and preferences</p>
                </div>
                <div class="text-center lg:text-right">
                    <div class="profile-completion">
                        <div class="text-sm font-semibold text-brand-primary mb-2">Profile Completeness</div>
                        <div class="progress-bar w-48">
                            <div class="progress-fill" id="profileProgress" style="width: 0%"></div>
                        </div>
                        <div class="text-sm text-brand-secondary mt-2 font-medium" id="profilePercentage">0%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer" class="mb-6"></div>

        <!-- Profile Picture Section -->
        <div class="glass-card rounded-2xl p-8 mb-8">
            <h2 class="section-title text-2xl font-bold mb-6">Profile Picture</h2>
            <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                <div class="flex-shrink-0">
                    <img id="currentAvatar" class="profile-avatar hidden" src="" alt="Profile Picture">
                    <div id="avatarPlaceholder" class="avatar-placeholder">
                        <span id="avatarInitial">U</span>
                    </div>
                </div>
                <div class="flex-1 w-full">
                    <div class="file-upload-area p-8 text-center" id="uploadArea">
                        <input type="file" id="avatarInput" class="hidden" accept="image/*">
                        <svg class="mx-auto h-16 w-16 text-brand-primary opacity-60 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div>
                            <p class="text-base text-brand-secondary mb-1">
                                <span class="font-semibold text-brand-primary hover:text-deep-teal cursor-pointer transition-colors">Click to upload</span>
                                or drag and drop
                            </p>
                            <p class="text-sm text-brand-secondary opacity-75">PNG, JPG, GIF up to 10MB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="glass-card rounded-2xl p-8 mb-8">
            <h2 class="section-title text-2xl font-bold mb-6">Personal Information</h2>
            <form id="personalInfoForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-brand-primary mb-3">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                               class="custom-input w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-brand-primary mb-3">
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" readonly
                               class="custom-input w-full px-4 py-3 border-2 rounded-xl cursor-not-allowed">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-brand-primary mb-3">
                            Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone"
                               class="custom-input w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all"
                               placeholder="+62 812 3456 7890">
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-semibold text-brand-primary mb-3">
                            Account Type
                        </label>
                        <input type="text" id="role" name="role" readonly
                               class="custom-input w-full px-4 py-3 border-2 rounded-xl cursor-not-allowed">
                    </div>
                </div>
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-semibold text-base">
                        <span>Update Personal Info</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Address Information -->
        <div class="glass-card rounded-2xl p-8 mb-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
                <h2 class="section-title text-2xl font-bold mb-4 sm:mb-0">Address Information</h2>
                <div id="addressStatus" class="flex items-center">
                    <div class="w-4 h-4 rounded-full mr-3 status-dot-incomplete" id="addressStatusDot"></div>
                    <span class="text-sm font-semibold status-incomplete" id="addressStatusText">Incomplete</span>
                </div>
            </div>

            <div class="info-card border-2 rounded-xl p-6 mb-8">
                <div class="flex items-start">
                    <svg class="flex-shrink-0 h-6 w-6 text-brand-primary mt-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="ml-4">
                        <p class="text-sm text-brand-secondary leading-relaxed">
                            <strong class="text-brand-primary">Important:</strong> Complete address information is required to view job details and apply for positions.
                            Only <span class="font-semibold text-brand-accent">Province and City/Regency</span> are mandatory.
                        </p>
                    </div>
                </div>
            </div>

            <form id="addressForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="provinsi" class="block text-sm font-semibold text-brand-primary mb-3">
                            Province <span class="text-red-500">*</span>
                        </label>
                        <select id="provinsi" name="provinsi" required
                                class="custom-select w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all">
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div>
                        <label for="kabupaten" class="block text-sm font-semibold text-brand-primary mb-3">
                            City/Regency <span class="text-red-500">*</span>
                        </label>
                        <select id="kabupaten" name="kabupaten" required disabled
                                class="custom-select w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all">
                            <option value="">Select City/Regency</option>
                        </select>
                    </div>
                    <div>
                        <label for="kecamatan" class="block text-sm font-semibold text-brand-primary mb-3">
                            District <span class="text-brand-secondary font-normal">(Optional)</span>
                        </label>
                        <select id="kecamatan" name="kecamatan" disabled
                                class="custom-select w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all">
                            <option value="">Select District</option>
                        </select>
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-semibold text-brand-primary mb-3">
                            Postal Code <span class="text-brand-secondary font-normal">(Optional)</span>
                        </label>
                        <input type="text" id="postal_code" name="postal_code"
                               class="custom-input w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all"
                               placeholder="12345">
                    </div>
                </div>
                <div class="mt-6">
                    <label for="address" class="block text-sm font-semibold text-brand-primary mb-3">
                        Detailed Address <span class="text-brand-secondary font-normal">(Optional)</span>
                    </label>
                    <textarea id="address" name="address" rows="4"
                              class="custom-input w-full px-4 py-3 border-2 rounded-xl focus:outline-none focus:ring-0 transition-all resize-none"
                              placeholder="Street name, house number, building name, etc."></textarea>
                </div>
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-semibold text-base">
                        <span>Update Address</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Actions -->
        <div class="glass-card rounded-2xl p-8">
            <h2 class="section-title text-2xl font-bold mb-6">Account Actions</h2>
            <div class="space-y-4">
                <button class="btn-secondary w-full sm:w-auto px-8 py-3 rounded-xl font-semibold text-base transition-all">
                    Change Password
                </button>
                <button class="btn-danger w-full sm:w-auto px-8 py-3 rounded-xl font-semibold text-base ml-0 sm:ml-4 transition-all">
                    Delete Account
                </button>
            </div>
        </div>
    </div>

    <script>
        class ProfileManager {
            constructor() {
                this.user = null;
                this.provinces = [];
                this.cities = [];
                this.districts = [];
                this.isLoading = false;

                this.init();
            }

            async init() {
                await this.loadUserProfile();
                await this.loadProvinces();
                this.bindEvents();
                this.calculateProfileCompletion();
            }

            async loadUserProfile() {
                this.showLoading('Loading profile...');
                try {
                    const response = await fetch('/api/v1/profile', {
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        if (response.status === 401) {
                            localStorage.removeItem('auth_token');
                            window.location.href = '/login';
                            return;
                        }
                        throw new Error('Failed to load profile');
                    }

                    this.user = await response.json();
                    this.populateProfileData();
                    this.updateAddressStatus();
                } catch (error) {
                    this.showAlert('Failed to load profile. Please refresh the page.', 'error');
                    console.error('Profile load error:', error);
                } finally {
                    this.hideLoading();
                }
            }

            populateProfileData() {
                // Personal Info
                document.getElementById('name').value = this.user.name || '';
                document.getElementById('email').value = this.user.email || '';
                document.getElementById('phone').value = this.user.phone || '';
                document.getElementById('role').value = this.formatRole(this.user.role);

                // Avatar
                if (this.user.avatar) {
                    document.getElementById('currentAvatar').src = this.user.avatar;
                    document.getElementById('currentAvatar').classList.remove('hidden');
                    document.getElementById('avatarPlaceholder').classList.add('hidden');
                } else {
                    document.getElementById('avatarInitial').textContent =
                        (this.user.name || 'U').charAt(0).toUpperCase();
                }

                // Address Info
                if (this.user.provinsi) {
                    // Will be populated after provinces are loaded
                    setTimeout(() => this.selectProvince(this.user.provinsi), 500);
                }
                if (this.user.kabupaten) {
                    setTimeout(() => this.selectCity(this.user.kabupaten), 1000);
                }
                if (this.user.kecamatan) {
                    setTimeout(() => this.selectDistrict(this.user.kecamatan), 1500);
                }
                document.getElementById('address').value = this.user.address || '';
                document.getElementById('postal_code').value = this.user.postal_code || '';
            }

            formatRole(role) {
                const roles = {
                    'employee': 'Employee',
                    'company': 'Company',
                    'admin': 'Administrator'
                };
                return roles[role] || role;
            }

            async loadProvinces() {
                try {
                    const response = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                    this.provinces = await response.json();
                    this.populateProvinces();
                } catch (error) {
                    console.error('Failed to load provinces:', error);
                    this.showAlert('Failed to load province data', 'error');
                }
            }

            populateProvinces() {
                const select = document.getElementById('provinsi');
                select.innerHTML = '<option value="">Select Province</option>';

                this.provinces.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.name;
                    option.textContent = province.name;
                    option.dataset.id = province.id;
                    select.appendChild(option);
                });
            }

            async loadCities(provinceId, provinceName) {
                if (!provinceId) return;

                const kabupatenSelect = document.getElementById('kabupaten');
                kabupatenSelect.classList.add('dropdown-loading');
                kabupatenSelect.disabled = true;

                try {
                    const response = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`);
                    this.cities = await response.json();

                    kabupatenSelect.innerHTML = '<option value="">Select City/Regency</option>';
                    this.cities.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city.name;
                        option.textContent = city.name;
                        option.dataset.id = city.id;
                        kabupatenSelect.appendChild(option);
                    });

                    kabupatenSelect.disabled = false;
                } catch (error) {
                    console.error('Failed to load cities:', error);
                    this.showAlert('Failed to load city data', 'error');
                } finally {
                    kabupatenSelect.classList.remove('dropdown-loading');
                }
            }

            async loadDistricts(cityId, cityName) {
                if (!cityId) return;

                const kecamatanSelect = document.getElementById('kecamatan');
                kecamatanSelect.classList.add('dropdown-loading');
                kecamatanSelect.disabled = true;

                try {
                    const response = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${cityId}.json`);
                    this.districts = await response.json();

                    kecamatanSelect.innerHTML = '<option value="">Select District</option>';
                    this.districts.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.name;
                        option.textContent = district.name;
                        option.dataset.id = district.id;
                        kecamatanSelect.appendChild(option);
                    });

                    kecamatanSelect.disabled = false;
                } catch (error) {
                    console.error('Failed to load districts:', error);
                    this.showAlert('Failed to load district data', 'error');
                } finally {
                    kecamatanSelect.classList.remove('dropdown-loading');
                }
            }

            selectProvince(provinceName) {
                const select = document.getElementById('provinsi');
                select.value = provinceName;

                const selectedOption = select.querySelector(`option[value="${provinceName}"]`);
                if (selectedOption) {
                    const provinceId = selectedOption.dataset.id;
                    this.loadCities(provinceId, provinceName);
                }
            }

            selectCity(cityName) {
                const select = document.getElementById('kabupaten');
                select.value = cityName;

                const selectedOption = select.querySelector(`option[value="${cityName}"]`);
                if (selectedOption) {
                    const cityId = selectedOption.dataset.id;
                    this.loadDistricts(cityId, cityName);
                }
            }

            selectDistrict(districtName) {
                const select = document.getElementById('kecamatan');
                select.value = districtName;
            }

            bindEvents() {
                // Province change
                document.getElementById('provinsi').addEventListener('change', (e) => {
                    const provinceName = e.target.value;
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const provinceId = selectedOption.dataset.id;

                    // Reset dependent dropdowns
                    document.getElementById('kabupaten').innerHTML = '<option value="">Select City/Regency</option>';
                    document.getElementById('kecamatan').innerHTML = '<option value="">Select District</option>';
                    document.getElementById('kabupaten').disabled = !provinceName;
                    document.getElementById('kecamatan').disabled = true;

                    if (provinceName && provinceId) {
                        this.loadCities(provinceId, provinceName);
                    }

                    this.updateAddressStatus();
                });

                // City change
                document.getElementById('kabupaten').addEventListener('change', (e) => {
                    const cityName = e.target.value;
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const cityId = selectedOption.dataset.id;

                    // Reset district dropdown
                    document.getElementById('kecamatan').innerHTML = '<option value="">Select District</option>';
                    document.getElementById('kecamatan').disabled = !cityName;

                    if (cityName && cityId) {
                        this.loadDistricts(cityId, cityName);
                    }

                    this.updateAddressStatus();
                });

                // District change
                document.getElementById('kecamatan').addEventListener('change', () => {
                    this.updateAddressStatus();
                });

                // Form submissions
                document.getElementById('personalInfoForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.updatePersonalInfo();
                });

                document.getElementById('addressForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.updateAddress();
                });

                // Avatar upload
                document.getElementById('uploadArea').addEventListener('click', () => {
                    document.getElementById('avatarInput').click();
                });

                document.getElementById('avatarInput').addEventListener('change', (e) => {
                    this.handleAvatarUpload(e.target.files[0]);
                });

                // Drag and drop
                const uploadArea = document.getElementById('uploadArea');

                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');

                    const files = e.dataTransfer.files;
                    if (files.length > 0 && files[0].type.startsWith('image/')) {
                        this.handleAvatarUpload(files[0]);
                    }
                });

                // Logout
                document.getElementById('logoutBtn').addEventListener('click', this.logout);
            }

            async updatePersonalInfo() {
                const formData = new FormData();
                formData.append('name', document.getElementById('name').value);
                formData.append('phone', document.getElementById('phone').value);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                this.showLoading('Updating personal information...');

                try {
                    const response = await fetch('/api/v1/profile', {
                        method: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;
                        this.showAlert('Personal information updated successfully!', 'success');
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Update failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to update personal information: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            async updateAddress() {
                const formData = new FormData();
                formData.append('_method', 'PUT')
                formData.append('provinsi', document.getElementById('provinsi').value);
                formData.append('kabupaten', document.getElementById('kabupaten').value);
                formData.append('kecamatan', document.getElementById('kecamatan').value);
                formData.append('address', document.getElementById('address').value);
                formData.append('postal_code', document.getElementById('postal_code').value);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                // Validate required fields
                if (!formData.get('provinsi') || !formData.get('kabupaten')) {
                    this.showAlert('Province and City/Regency are required!', 'error');
                    return;
                }

                this.showLoading('Updating address...');

                try {
                    const response = await fetch('/api/v1/profile/address', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;
                        this.showAlert('Address updated successfully!', 'success');
                        this.updateAddressStatus();
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Update failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to update address: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            async handleAvatarUpload(file) {
                if (!file) return;

                // Validate file
                if (!file.type.startsWith('image/')) {
                    this.showAlert('Please select a valid image file', 'error');
                    return;
                }

                if (file.size > 10 * 1024 * 1024) { // 10MB
                    this.showAlert('File size must be less than 10MB', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('avatar', file);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                this.showLoading('Uploading avatar...');

                try {
                    const response = await fetch('/api/v1/profile', {
                        method: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        this.user = result.user;

                        // Update avatar display
                        if (this.user.avatar) {
                            document.getElementById('currentAvatar').src = this.user.avatar;
                            document.getElementById('currentAvatar').classList.remove('hidden');
                            document.getElementById('avatarPlaceholder').classList.add('hidden');
                        }

                        this.showAlert('Avatar updated successfully!', 'success');
                        this.calculateProfileCompletion();
                    } else {
                        throw new Error(result.message || 'Upload failed');
                    }
                } catch (error) {
                    this.showAlert('Failed to upload avatar: ' + error.message, 'error');
                } finally {
                    this.hideLoading();
                }
            }

            updateAddressStatus() {
                const provinsi = document.getElementById('provinsi').value;
                const kabupaten = document.getElementById('kabupaten').value;

                const isComplete = provinsi && kabupaten;
                const statusDot = document.getElementById('addressStatusDot');
                const statusText = document.getElementById('addressStatusText');

                if (isComplete) {
                    statusDot.className = 'w-4 h-4 rounded-full mr-3 status-dot-complete';
                    statusText.className = 'text-sm font-semibold status-complete';
                    statusText.textContent = 'Complete';
                } else {
                    statusDot.className = 'w-4 h-4 rounded-full mr-3 status-dot-incomplete';
                    statusText.className = 'text-sm font-semibold status-incomplete';
                    statusText.textContent = 'Incomplete';
                }
            }

            calculateProfileCompletion() {
                let completedFields = 0;
                let totalFields = 5; // name, email, phone, province, city

                // Check required fields
                if (this.user?.name) completedFields++;
                if (this.user?.email) completedFields++; // Always present
                if (this.user?.phone) completedFields++;
                if (this.user?.provinsi) completedFields++;
                if (this.user?.kabupaten) completedFields++;

                const percentage = Math.round((completedFields / totalFields) * 100);

                document.getElementById('profileProgress').style.width = percentage + '%';
                document.getElementById('profilePercentage').textContent = percentage + '%';
            }

            showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alertContainer');
                const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
                const iconPath = type === 'success'
                    ? 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'
                    : 'M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z';

                alertContainer.innerHTML = `
                    <div class="${alertClass} border-2 rounded-xl p-4 mb-4">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 mr-3 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="${iconPath}" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium">${message}</span>
                        </div>
                    </div>
                `;

                // Auto hide after 5 seconds
                setTimeout(() => {
                    alertContainer.innerHTML = '';
                }, 5000);

                // Scroll to top to show alert
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            showLoading(message = 'Loading...') {
                const overlay = document.getElementById('loadingOverlay');
                const text = overlay.querySelector('p');
                text.textContent = message;
                overlay.style.display = 'flex';
            }

            hideLoading() {
                document.getElementById('loadingOverlay').style.display = 'none';
            }

            async logout() {
                try {
                    await fetch('/api/v1/logout', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + (localStorage.getItem('auth_token') || ''),
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                } catch (e) {
                    console.error('Logout error', e);
                } finally {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                }
            }
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            new ProfileManager();
        });
    </script>
</body>
</html>
