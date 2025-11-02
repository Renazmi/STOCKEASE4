<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Settings - StockEase</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --text-color: #fff;
            --hover-color: rgba(255, 255, 255, 0.2);
            --active-color: rgba(255, 255, 255, 0.3);
            --shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            color: var(--text-color);
            overflow-x: hidden;
            position: relative;
        }

        .video-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
        }

        .video-container video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
            pointer-events: none;
        }

        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow);
            position: relative;
            z-index: 1;
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            padding: 20px 0;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar-header h1 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .admin-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .admin-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
        }

        .admin-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-nav .nav-link i {
            width: 30px;
            font-size: 1.2rem;
        }

        .admin-nav .nav-link span {
            margin-left: 10px;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: 280px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-image input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .profile-info p {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.8);
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }

        .form-control:focus {
            outline: none;
            border-color: #4facfe;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            color: white;
        }

        .update-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .update-option {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .update-option:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .update-option input[type="radio"] {
            margin-right: 10px;
        }

        .update-fields {
            transition: all 0.3s ease;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.3);
            color: #4CAF50;
        }
        
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            color: #F44336;
        }

        @keyframes shimmer {
            0% {
                background-position: -100% 0;
            }
            100% {
                background-position: 100% 0;
            }
        }

        .sidebar-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shimmer 2s infinite;
        }

        .admin-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: all 0.5s ease;
        }

        .admin-nav .nav-link:hover::before {
            left: 100%;
        }

        .admin-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            transition: width 0.3s ease;
        }

        .admin-nav .nav-link:hover::after {
            width: 100%;
        }

        .admin-nav .nav-link.active::after {
            width: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #4facfe, #00f2fe);
        }

        .profile-info {
            flex: 1;
        }

        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .profile-info p {
            color: rgba(255, 255, 255, 0.7);
        }

        .sidebar-header {
            position: relative;
            overflow: hidden;
        }

        .admin-nav .nav-link {
            position: relative;
            overflow: hidden;
        }

        .profile-image i {
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <div class="video-container">
        <video autoplay muted loop id="myVideo">
            <source src="/images1/loginbg.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header" style="position: relative; overflow: hidden; padding: 20px; text-align: center; margin-bottom: 20px;">
            <h1>
                <i class="fas fa-box-open"></i>
                <span>StockEase</span>
            </h1>
        </div>
        <nav class="admin-nav">
            <ul>
                <li>
                    <a href="/user/dashboard" class="nav-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/user/inventory" class="nav-link">
                        <i class="fas fa-box"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li>
                    <a href="/user/settings" class="nav-link active">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li>
                    <a href="/auth/logout" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="page-title">Profile Settings</h1>
            <div class="user-info">
                <div class="user-avatar" id="headerUserAvatar">
                    <?php 
                    $profileImageUrl = '';
                    if (!empty($currentUser['profile_image']) && trim($currentUser['profile_image']) !== '') {
                        $config = config('App');
                        $baseUrl = rtrim($config->baseURL, '/');
                        $profileImageUrl = $baseUrl . '/images1/profile/' . trim($currentUser['profile_image']) . '?v=' . time();
                    }
                    ?>
                    <?php if (!empty($profileImageUrl)): ?>
                        <img src="<?= esc($profileImageUrl) ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <i class="fas fa-user" style="display:none;"></i>
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                </div>
                <span><?= esc($currentUser['username']) ?></span>
            </div>
        </div>

        <div class="profile-container">
            <div class="profile-card glass">
                <form id="profileForm" method="POST" enctype="multipart/form-data">
                    <div class="profile-header">
                        <div class="profile-image">
                            <?php 
                            $profileImageUrl = '';
                            if (!empty($currentUser['profile_image']) && trim($currentUser['profile_image']) !== '') {
                                $config = config('App');
                                $baseUrl = rtrim($config->baseURL, '/');
                                $profileImageUrl = $baseUrl . '/images1/profile/' . trim($currentUser['profile_image']) . '?v=' . time();
                            }
                            ?>
                            <?php if (!empty($profileImageUrl)): ?>
                                <img src="<?= esc($profileImageUrl) ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;" id="profileImageDisplay" onerror="console.error('Image failed to load:', this.src); this.style.display='none'; const icon = this.nextElementSibling; if(icon) icon.style.display='flex';">
                                <i class="fas fa-user" style="display:none;" id="profileImageIcon"></i>
                            <?php else: ?>
                                <i class="fas fa-user" id="profileImageIcon"></i>
                            <?php endif; ?>
                            <input type="file" id="profileImage" name="profileImage" accept="image/*">
                        </div>
                        <div class="profile-info">
                            <h2><?= esc($currentUser['username']) ?></h2>
                            <p>User</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>What would you like to update?</label>
                        <div class="update-options">
                            <label class="update-option">
                                <input type="radio" name="updateType" value="username" checked>
                                <span>Username</span>
                            </label>
                            <label class="update-option">
                                <input type="radio" name="updateType" value="email">
                                <span>Email</span>
                            </label>
                            <label class="update-option">
                                <input type="radio" name="updateType" value="password">
                                <span>Password</span>
                            </label>
                            <label class="update-option">
                                <input type="radio" name="updateType" value="image">
                                <span>Profile Image</span>
                            </label>
                        </div>
                    </div>

                    <div id="usernameFields" class="update-fields">
                        <div class="form-group">
                            <label for="username">New Username</label>
                            <input type="text" id="username" name="username" class="form-control" value="<?= esc($currentUser['username']) ?>" required>
                        </div>
                    </div>

                    <div id="emailFields" class="update-fields" style="display: none;">
                        <div class="form-group">
                            <label for="email">New Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= esc($currentUser['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div id="passwordFields" class="update-fields" style="display: none;">
                        <div class="form-group">
                            <label for="newPassword">New Password</label>
                            <input type="password" id="newPassword" name="newPassword" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword">Confirm New Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                        </div>
                    </div>

                    <div id="imageFields" class="update-fields" style="display: none;">
                        <div class="form-group">
                            <label for="profileImageSelect">Select Profile Image (PNG, JPG, or GIF)</label>
                            <input type="file" id="profileImageSelect" name="profileImage" accept="image/png,image/jpeg,image/jpg,image/gif" class="form-control">
                            <small style="color: rgba(255,255,255,0.7); font-size: 0.85rem;">Recommended: Square image, max 5MB</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="currentPasswordGlobal">Current Password</label>
                        <input type="password" id="currentPasswordGlobal" name="currentPassword" class="form-control" required>
                    </div>


                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function sendHeartbeat() {
            fetch('/auth/heartbeat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=heartbeat'
            }).catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', () => {
            sendHeartbeat();
            setInterval(sendHeartbeat, 60000);
        });

        function attachImagePreview(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                input.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const profileImage = document.querySelector('.profile-image');
                            if (profileImage) {
                                const currentInput = profileImage.querySelector('input[type="file"]');
                                const inputId = currentInput ? currentInput.id : 'profileImage';
                                profileImage.innerHTML = `<img src="${e.target.result}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;"><input type="file" id="${inputId}" name="profileImage" accept="image/*">`;
                                attachImagePreview(inputId);
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        }

        if (document.getElementById('profileImage')) {
            attachImagePreview('profileImage');
        }

        function setRequiredFor(type) {
            const username = document.getElementById('username');
            const email = document.getElementById('email');
            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');

            if (username) username.required = (type === 'username');
            if (email) email.required = (type === 'email');
            if (newPassword) newPassword.required = (type === 'password');
            if (confirmPassword) confirmPassword.required = (type === 'password');
        }

        function onTypeChange(selectedType) {
            document.querySelectorAll('.update-fields').forEach(field => {
                field.style.display = 'none';
            });
            const container = document.getElementById(selectedType + 'Fields');
            if (container) container.style.display = 'block';
            setRequiredFor(selectedType);
            
            if (selectedType === 'image') {
                setTimeout(() => {
                    attachImagePreview('profileImageSelect');
                }, 100);
            }
        }

        document.querySelectorAll('input[name="updateType"]').forEach(radio => {
            radio.addEventListener('change', function() {
                onTypeChange(this.value);
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const selected = document.querySelector('input[name="updateType"]:checked');
            if (selected) onTypeChange(selected.value);
        });

        // Form submission with AJAX
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const updateType = document.querySelector('input[name="updateType"]:checked').value;
            const formData = new FormData(this);
            
            console.log('Form submitted, updateType:', updateType);
            
            // Validate password match client-side
            if (updateType === 'password') {
                const np = document.getElementById('newPassword').value;
                const cp = document.getElementById('confirmPassword').value;
                if (np !== cp) {
                    alert('New passwords do not match!');
                    return;
                }
                if (np.length < 6) {
                    alert('Password must be at least 6 characters long');
                    return;
                }
            }
            
            // Validate current password is provided
            const currentPassword = formData.get('currentPassword');
            if (!currentPassword || currentPassword.trim() === '') {
                alert('Current password is required');
                return;
            }
            
            // Show confirmation dialog based on update type
            let confirmMessage = '';
            switch (updateType) {
                case 'username':
                    const newUsername = document.getElementById('username').value.trim();
                    if (!newUsername) {
                        alert('Username cannot be empty');
                        return;
                    }
                    confirmMessage = `Are you sure you want to change your username to "${newUsername}"?\n\nThis action cannot be undone.`;
                    break;
                case 'email':
                    const newEmail = document.getElementById('email').value.trim();
                    if (!newEmail) {
                        alert('Email cannot be empty');
                        return;
                    }
                    confirmMessage = `Are you sure you want to change your email to "${newEmail}"?\n\nYou will need to use this new email for future logins.`;
                    break;
                case 'password':
                    confirmMessage = 'Are you sure you want to change your password?\n\nYou will need to use the new password for future logins.';
                    break;
                case 'image':
                    const imageInput = document.getElementById('profileImageSelect');
                    const imageInput2 = document.getElementById('profileImage');
                    const fileInput = imageInput && imageInput.files.length > 0 ? imageInput : 
                                      (imageInput2 && imageInput2.files.length > 0 ? imageInput2 : null);
                    if (!fileInput || fileInput.files.length === 0) {
                        alert('Please select an image file first');
                        return;
                    }
                    const fileName = fileInput.files[0].name;
                    confirmMessage = `Are you sure you want to change your profile image to "${fileName}"?\n\nThe new image will be displayed on all pages.`;
                    break;
                default:
                    confirmMessage = 'Are you sure you want to save these changes?';
            }
            
            // Show confirmation dialog
            if (!confirm(confirmMessage)) {
                return; // User cancelled
            }
            
            // For image upload, make sure we get the file from the right input
            if (updateType === 'image') {
                const imageInput = document.getElementById('profileImageSelect');
                const imageInput2 = document.getElementById('profileImage');
                const fileInput = imageInput && imageInput.files.length > 0 ? imageInput : 
                                  (imageInput2 && imageInput2.files.length > 0 ? imageInput2 : null);
                
                // Clear any existing profileImage and add the new one
                formData.delete('profileImage');
                formData.append('profileImage', fileInput.files[0]);
                console.log('Image file:', fileInput.files[0].name, 'Type:', fileInput.files[0].type, 'Size:', fileInput.files[0].size);
            }
            
            // Log form data for debugging
            console.log('Form data:', {
                updateType: updateType,
                hasCurrentPassword: !!currentPassword,
                hasUsername: updateType === 'username' ? !!formData.get('username') : 'N/A',
                hasEmail: updateType === 'email' ? !!formData.get('email') : 'N/A',
                hasNewPassword: updateType === 'password' ? !!formData.get('newPassword') : 'N/A',
                hasImage: updateType === 'image' ? !!formData.get('profileImage') : 'N/A'
            });
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitButton.disabled = true;
            
            // Remove existing alerts
            document.querySelectorAll('.alert').forEach(a => a.remove());
            
            // Send to handler
            fetch('/user/settings-handler', {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text().then(text => {
                    console.log('Server response text:', text);
                    try {
                        const json = JSON.parse(text);
                        console.log('Parsed JSON:', json);
                        return json;
                    } catch (e) {
                        console.error('Failed to parse JSON. Server response:', text);
                        throw new Error('Invalid JSON response from server: ' + text.substring(0, 100));
                    }
                });
            })
            .then(data => {
                console.log('Processing response data:', data);
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
                
                // Display message with confirmation
                const alert = document.createElement('div');
                alert.className = 'alert ' + (data.success ? 'alert-success' : 'alert-error');
                
                let messageText = data.message || (data.success ? 'Changes saved successfully' : 'Failed to save changes');
                if (data.success) {
                    switch (updateType) {
                        case 'username':
                            messageText = '✓ Username successfully changed to "' + data.username + '"';
                            break;
                        case 'email':
                            messageText = '✓ Email successfully changed to "' + data.email + '"';
                            break;
                        case 'password':
                            messageText = '✓ Password successfully changed. Please use the new password for future logins.';
                            break;
                        case 'image':
                            messageText = '✓ Profile image successfully updated. The new image is now displayed.';
                            break;
                    }
                }
                
                alert.textContent = messageText;
                const formEl = document.getElementById('profileForm');
                formEl.insertBefore(alert, formEl.querySelector('button[type="submit"]'));
                
                if (data.success) {
                    // Update UI with new data
                    if (updateType === 'username' && data.username) {
                        document.querySelector('.profile-info h2').textContent = data.username;
                        const userLabel = document.querySelector('.user-info span');
                        if (userLabel) userLabel.textContent = data.username;
                        document.getElementById('username').value = data.username;
                    }
                    if (updateType === 'email' && data.email) {
                        document.getElementById('email').value = data.email;
                    }
                    if (updateType === 'image' && data.profile_image) {
                        console.log('Updating profile image');
                        console.log('Response data:', data);
                        
                        // Build correct image URL - use relative path
                        const baseUrl = window.location.origin;
                        const imgPath = baseUrl + '/images1/profile/' + data.profile_image + '?t=' + Date.now();
                        const imgPathNoCache = baseUrl + '/images1/profile/' + data.profile_image;
                        
                        console.log('Image filename:', data.profile_image);
                        console.log('Final image path:', imgPath);
                        
                        // Improved function to update image with better cache handling
                        function updateImageSrc(imgElement, src) {
                            if (!imgElement) return;
                            
                            // Store original onerror handler
                            const originalOnError = imgElement.onerror;
                            
                            // Set up new error handler
                            imgElement.onerror = function() {
                                console.error('Image failed to load:', this.src);
                                // Try without cache-busting parameter
                                const urlWithoutCache = src.split('?')[0];
                                if (this.src !== urlWithoutCache) {
                                    this.src = urlWithoutCache + '?t=' + Date.now();
                                } else {
                                    // If still fails, show icon
                                    this.style.display = 'none';
                                    const icon = this.nextElementSibling;
                                    if (icon && icon.tagName === 'I') {
                                        icon.style.display = 'flex';
                                    }
                                }
                            };
                            
                            // Set onload handler
                            imgElement.onload = function() {
                                console.log('Image loaded successfully:', this.src);
                                this.style.display = '';
                                // Hide icon if exists
                                const icon = this.nextElementSibling;
                                if (icon && icon.tagName === 'I') {
                                    icon.style.display = 'none';
                                }
                            };
                            
                            // Force reload by removing and re-adding src
                            const currentSrc = imgElement.src;
                            imgElement.removeAttribute('src');
                            
                            // Small delay to ensure browser processes the removal
                            requestAnimationFrame(() => {
                                imgElement.src = src;
                            });
                        }
                        
                        // 1. Update profile image in form header (.profile-image)
                        const profileImageContainer = document.querySelector('.profile-image');
                        if (profileImageContainer) {
                            let profileImg = profileImageContainer.querySelector('img');
                            const icon = profileImageContainer.querySelector('i');
                            
                            // Remove icon if exists
                            if (icon) icon.remove();
                            
                            // Create img if doesn't exist
                            if (!profileImg) {
                                profileImg = document.createElement('img');
                                profileImg.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
                                profileImg.alt = 'Profile';
                                profileImg.id = 'profileImageDisplay';
                                
                                const fileInput = profileImageContainer.querySelector('input[type="file"]');
                                if (fileInput) {
                                    profileImageContainer.insertBefore(profileImg, fileInput);
                                } else {
                                    profileImageContainer.appendChild(profileImg);
                                }
                            }
                            
                            updateImageSrc(profileImg, imgPath);
                        }
                        
                        // 2. Update header avatar (top right corner #headerUserAvatar)
                        const headerAvatar = document.getElementById('headerUserAvatar');
                        if (headerAvatar) {
                            let headerImg = headerAvatar.querySelector('img');
                            const icon = headerAvatar.querySelector('i');
                            
                            // Remove icon if exists
                            if (icon) icon.remove();
                            
                            // Create img if doesn't exist
                            if (!headerImg) {
                                headerImg = document.createElement('img');
                                headerImg.style.cssText = 'width: 100%; height: 100%; object-fit: cover; border-radius: 50%;';
                                headerImg.alt = 'Profile';
                                headerAvatar.appendChild(headerImg);
                            }
                            
                            updateImageSrc(headerImg, imgPath);
                        }
                        
                        // 3. Update all existing profile images on the page (in all locations)
                        document.querySelectorAll('img').forEach(img => {
                            if (img.src && (img.src.includes('profile_') || img.src.includes('/images1/profile/'))) {
                                updateImageSrc(img, imgPath);
                            }
                        });
                        
                        // 4. Also ensure the image stays visible after update
                        // Add a data attribute to track that image was just updated
                        document.querySelectorAll('img[src*="profile_"], img[src*="/images1/profile/"]').forEach(img => {
                            img.setAttribute('data-last-updated', Date.now().toString());
                        });
                        
                        // 4. Reset the file input
                        const fileInput = document.getElementById('profileImage');
                        if (fileInput) {
                            fileInput.value = '';
                        }
                        
                        // 5. Image update complete - NO PAGE RELOAD
                        // Images are already updated dynamically above
                        console.log('Profile image update complete - images updated dynamically');
                    }
                    
                    // Clear password fields on success
                    document.getElementById('currentPasswordGlobal').value = '';
                    if (updateType === 'password') {
                        document.getElementById('newPassword').value = '';
                        document.getElementById('confirmPassword').value = '';
                    }
                    
                    // Scroll to alert
                    alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    // Scroll to error
                    alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
                
                const alert = document.createElement('div');
                alert.className = 'alert alert-error';
                alert.textContent = 'An error occurred: ' + error.message;
                const formEl = document.getElementById('profileForm');
                formEl.insertBefore(alert, formEl.querySelector('button[type="submit"]'));
            });
        });

        // Confirm logout on any logout link and redirect properly
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href*="logout"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default navigation
                    if (!confirm('Are you sure you want to log out?')) {
                        return;
                    }
                    // Call logout then redirect to http://localhost:8080/
                    fetch('/auth/logout', {
                        method: 'GET',
                        credentials: 'same-origin'
                    }).then(() => {
                        window.location.replace('http://localhost:8080/');
                    }).catch(() => {
                        window.location.replace('http://localhost:8080/');
                    });
                });
            });
        });
    </script>
</body>
</html>
