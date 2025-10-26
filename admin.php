<?php
// Check if admin is authenticated
session_start();
if (!isset($_SESSION['admin_authenticated']) && !isset($_GET['auth'])) {
    // Check sessionStorage for client-side authentication
    echo '<script>
        if (sessionStorage.getItem("admin_authenticated") !== "true") {
            window.location.href = "admin_login.php";
        }
    </script>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - QuantumSecurity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html, body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .crypto-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .blockchain-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(147, 51, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
            animation: float 6s ease-in-out infinite;
        }
        
        .crypto-matrix {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(90deg, transparent 0%, rgba(59, 130, 246, 0.03) 50%, transparent 100%),
                linear-gradient(0deg, transparent 0%, rgba(147, 51, 234, 0.03) 50%, transparent 100%);
            animation: matrix 8s linear infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        @keyframes matrix {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .admin-card {
            background: rgba(31, 41, 55, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(75, 85, 99, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .wallet-card {
            background: rgba(55, 65, 81, 0.6);
            border: 1px solid rgba(75, 85, 99, 0.5);
            transition: all 0.3s ease;
        }
        
        .wallet-card:hover {
            background: rgba(55, 65, 81, 0.8);
            border-color: rgba(59, 130, 246, 0.5);
            transform: translateY(-2px);
        }
        
        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        
        .status-pending { background-color: #f59e0b; }
        .status-approved { background-color: #10b981; }
        .status-rejected { background-color: #ef4444; }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
        }
        
        .input-field {
            background: rgba(55, 65, 81, 0.6);
            border: 1px solid rgba(75, 85, 99, 0.5);
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            background: rgba(55, 65, 81, 0.8);
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .secret-phrase {
            font-family: 'Courier New', monospace;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(75, 85, 99, 0.3);
            padding: 12px;
            border-radius: 8px;
            word-break: break-all;
        }
        
        .floating-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(59, 130, 246, 0.6);
            border-radius: 50%;
            animation: particle-float 15s infinite linear;
        }
        
        .particle:nth-child(2n) {
            background: rgba(147, 51, 234, 0.6);
            animation-duration: 20s;
        }
        
        .particle:nth-child(3n) {
            background: rgba(16, 185, 129, 0.6);
            animation-duration: 25s;
        }
        
        @keyframes particle-float {
            0% {
                transform: translateY(100vh) translateX(0px);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px);
                opacity: 0;
            }
        }
        
        .modal-backdrop {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
        }
        
        .modal-content {
            background: rgba(31, 41, 55, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(75, 85, 99, 0.3);
        }
        
        /* Toast Animation */
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
        
        /* Ensure toast is visible */
        #copyToast {
            z-index: 9999 !important;
        }
        
        #copyToast div {
            min-width: 300px;
        }
        
        /* Ensure proper scrolling */
        * {
            box-sizing: border-box;
        }
        
        .crypto-bg {
            min-height: 100vh;
            height: auto;
        }
        
        @media (max-width: 640px) {
            .wallet-card {
                padding: 16px;
            }
            
            .secret-phrase {
                font-size: 12px;
                padding: 8px;
            }
            
            /* Mobile button improvements */
            .copy-secret-btn, .delete-wallet-btn {
                min-height: 44px; /* iOS recommended touch target */
                min-width: 44px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }
            
            .copy-secret-btn:active, .delete-wallet-btn:active {
                transform: scale(0.95);
                transition: transform 0.1s ease;
            }
            
            /* Ensure buttons are easily tappable */
            .copy-secret-btn i, .delete-wallet-btn i {
                font-size: 14px;
            }
        }
    </style>
</head>
<body class="crypto-bg">
    <!-- Animated Background -->
    <div class="blockchain-pattern"></div>
    <div class="crypto-matrix"></div>
    
    <!-- Floating Particles -->
    <div class="floating-particles">
        <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; animation-delay: 2s;"></div>
        <div class="particle" style="left: 30%; animation-delay: 4s;"></div>
        <div class="particle" style="left: 40%; animation-delay: 6s;"></div>
        <div class="particle" style="left: 50%; animation-delay: 8s;"></div>
        <div class="particle" style="left: 60%; animation-delay: 10s;"></div>
        <div class="particle" style="left: 70%; animation-delay: 12s;"></div>
        <div class="particle" style="left: 80%; animation-delay: 14s;"></div>
        <div class="particle" style="left: 90%; animation-delay: 16s;"></div>
    </div>

    <!-- Header -->
    <header class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
                        <p class="text-gray-400 text-sm">QuantumSecurity Management</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-400 text-sm">
                        <i class="fas fa-user-shield mr-2"></i>
                        Admin Access
                    </span>
                    <button id="logoutBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="admin-card rounded-xl p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet text-blue-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-400 text-sm">Total Wallets</p>
                        <p class="text-2xl font-bold text-white" id="totalWallets">0</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-card rounded-xl p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shield-check text-green-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-400 text-sm">Protected Assets</p>
                        <p class="text-2xl font-bold text-white" id="protectedAssets">0</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-card rounded-xl p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-purple-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-400 text-sm">Last Updated</p>
                        <p class="text-lg font-semibold text-white" id="lastUpdated">Just now</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallets Section -->
        <div class="admin-card rounded-xl p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">
                    <i class="fas fa-database mr-3"></i>Stored Wallets
                </h2>
                <div class="flex space-x-3">
                    <button id="refreshBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>
            
            <div id="walletsContainer" class="space-y-4">
                <!-- Wallets will be loaded here -->
            </div>
            
            <div id="noWalletsMessage" class="text-center py-12 hidden">
                <i class="fas fa-inbox text-gray-500 text-4xl mb-4"></i>
                <p class="text-gray-400 text-lg">No wallets found</p>
                <p class="text-gray-500 text-sm">Wallets will appear here once users start protecting their assets</p>
            </div>
        </div>

        <!-- Password Reset Section -->
        <div class="admin-card rounded-xl p-6">
            <h2 class="text-2xl font-bold text-white mb-6">
                <i class="fas fa-key mr-3"></i>Password Management
            </h2>
            
            <form id="passwordResetForm" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="currentPassword" class="block text-sm font-medium text-gray-300 mb-2">
                            Current Password
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="currentPassword" 
                                name="currentPassword" 
                                required 
                                class="input-field w-full px-4 py-3 pr-12 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="Enter current password"
                            >
                            <button 
                                type="button" 
                                id="toggleCurrentPassword" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div>
                        <label for="newPassword" class="block text-sm font-medium text-gray-300 mb-2">
                            New Password
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="newPassword" 
                                name="newPassword" 
                                required 
                                class="input-field w-full px-4 py-3 pr-12 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="Enter new password"
                            >
                            <button 
                                type="button" 
                                id="toggleNewPassword" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-white transition-colors duration-300"
                            >
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="confirmPassword" class="block text-sm font-medium text-gray-300 mb-2">
                        Confirm New Password
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            name="confirmPassword" 
                            required 
                            class="input-field w-full px-4 py-3 pr-12 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                            placeholder="Confirm new password"
                        >
                        <button 
                            type="button" 
                            id="toggleConfirmPassword" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-white transition-colors duration-300"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div id="passwordMessage" class="hidden p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle mr-3"></i>
                        <span id="passwordMessageText"></span>
                    </div>
                </div>
                
                <button 
                    type="submit" 
                    class="btn-primary px-6 py-3 rounded-lg font-semibold text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800"
                >
                    <i class="fas fa-save mr-2"></i>Update Password
                </button>
            </form>
        </div>
        
        <!-- Test scrolling area -->
        <div class="h-32 bg-transparent"></div>
    </main>

    <!-- Copy Success Toast -->
    <div id="copyToast" class="fixed top-4 right-4 z-50" style="display: none;">
        <div class="bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-slide-in">
            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-sm"></i>
            </div>
            <div>
                <p class="font-semibold">Copied!</p>
                <p class="text-sm text-green-100">Secret phrase copied to clipboard</p>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="modal-backdrop fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="modal-content rounded-xl p-6 max-w-md w-full relative z-10">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Delete Wallet</h3>
                    <p class="text-gray-400 mb-6">Are you sure you want to delete this wallet? This action cannot be undone and will permanently remove the wallet and its secret phrase from the database.</p>
                    
                    <div class="flex space-x-4 justify-center">
                        <button id="cancelDelete" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors duration-300">
                            Cancel
                        </button>
                        <button id="confirmDelete" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition-colors duration-300">
                            <i class="fas fa-trash mr-2"></i>Delete Wallet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Wallet data will be loaded from database
        let wallets = [];

        document.addEventListener('DOMContentLoaded', function() {
            // Check authentication
            if (sessionStorage.getItem('admin_authenticated') !== 'true') {
                window.location.href = 'admin_login.php';
                return;
            }

            // Initialize dashboard
            loadWallets();
            updateStats();

            // Event listeners
            document.getElementById('refreshBtn').addEventListener('click', loadWallets);
            document.getElementById('logoutBtn').addEventListener('click', logout);
            document.getElementById('passwordResetForm').addEventListener('submit', handlePasswordReset);
            
            // Password toggle functionality
            document.getElementById('toggleCurrentPassword').addEventListener('click', function() {
                togglePasswordVisibility('currentPassword', 'toggleCurrentPassword');
            });
            
            document.getElementById('toggleNewPassword').addEventListener('click', function() {
                togglePasswordVisibility('newPassword', 'toggleNewPassword');
            });
            
            document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
                togglePasswordVisibility('confirmPassword', 'toggleConfirmPassword');
            });
            
            // Delete modal event listeners
            document.getElementById('cancelDelete').addEventListener('click', function() {
                document.getElementById('deleteModal').classList.add('hidden');
            });
            
            document.getElementById('confirmDelete').addEventListener('click', function() {
                const walletId = document.getElementById('confirmDelete').dataset.walletId;
                const walletCardId = document.getElementById('confirmDelete').dataset.walletCardId;
                
                console.log('Confirm delete clicked, walletId:', walletId, 'walletCardId:', walletCardId);
                
                if (walletId) {
                    // Find the wallet card element
                    let walletCard = null;
                    if (walletCardId) {
                        walletCard = document.getElementById(walletCardId);
                    }
                    
                    // If not found by ID, find by wallet ID in the button data attribute
                    if (!walletCard) {
                        const deleteBtn = document.querySelector(`[data-wallet-id="${walletId}"]`);
                        if (deleteBtn) {
                            walletCard = deleteBtn.closest('.wallet-card');
                        }
                    }
                    
                    console.log('Found wallet card:', walletCard);
                    
                    if (walletCard) {
                        performDelete(walletId, walletCard);
                    } else {
                        console.error('Could not find wallet card element');
                        alert('Error: Could not find wallet card to delete');
                    }
                } else {
                    console.error('No wallet ID found');
                    alert('Error: No wallet ID found');
                }
                
                document.getElementById('deleteModal').classList.add('hidden');
            });
            
            // Close modal when clicking outside
            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });

            // Load wallets from database
            function loadWallets() {
                const container = document.getElementById('walletsContainer');
                const noWalletsMessage = document.getElementById('noWalletsMessage');
                
                // Show loading state
                container.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-gray-400 text-2xl"></i><p class="text-gray-400 mt-2">Loading wallets...</p></div>';
                
                fetch('api/admin/get-wallets.php', {
                    method: 'GET',
                    headers: {
                        'X-Admin-Auth': 'admin_phantom_2024',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        wallets = data.wallets;
                        
                        if (wallets.length === 0) {
                            container.innerHTML = '';
                            noWalletsMessage.classList.remove('hidden');
                        } else {
                            noWalletsMessage.classList.add('hidden');
                            container.innerHTML = '';
                            
                            wallets.forEach(wallet => {
                                const walletCard = createWalletCard(wallet);
                                container.appendChild(walletCard);
                            });
                        }
                        
                        updateStats();
                    } else {
                        container.innerHTML = '<div class="text-center py-8"><i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i><p class="text-red-400 mt-2">Error loading wallets: ' + data.error + '</p></div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    container.innerHTML = '<div class="text-center py-8"><i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i><p class="text-red-400 mt-2">Error loading wallets</p></div>';
                });
            }

            function createWalletCard(wallet) {
                const card = document.createElement('div');
                card.className = 'wallet-card rounded-lg p-4 sm:p-6';
                card.id = 'wallet-' + wallet.id;
                card.innerHTML = `
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between mb-4 gap-3 sm:gap-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-wallet text-blue-400 text-lg sm:text-xl"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-base sm:text-lg font-semibold text-white truncate">${wallet.wallet_name}</h3>
                                <p class="text-gray-400 text-xs sm:text-sm">${wallet.wallet_type.toUpperCase()}</p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="text-gray-400 text-xs sm:text-sm">Created</p>
                            <p class="text-white text-xs sm:text-sm">${new Date(wallet.created_at).toLocaleDateString()}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Secret Phrase</label>
                        <div class="secret-phrase text-gray-300 text-xs sm:text-sm break-words">
                            ${wallet.secret_phrase}
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Wallet ID</label>
                        <p class="text-gray-300 text-xs sm:text-sm">#${wallet.id}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                        <p class="text-gray-300 text-xs sm:text-sm">${wallet.email}</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Protection Status</label>
                        <div class="flex items-center space-x-2">
                            <span class="status-indicator status-${wallet.protection_status}"></span>
                            <span class="text-sm ${getStatusColor(wallet.protection_status)}">${getStatusText(wallet.protection_status)}</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-0">
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 w-full sm:w-auto">
                            <button class="copy-secret-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition-colors duration-300 text-sm sm:text-base flex items-center justify-center" data-phrase="${wallet.secret_phrase}">
                                <i class="fas fa-copy mr-1 sm:mr-2"></i>
                                <span class="hidden sm:inline">Copy Secret Phrase</span>
                                <span class="sm:hidden">Copy</span>
                            </button>
                            ${wallet.protection_status === 'pending' ? `
                                <button class="approve-wallet-btn bg-green-600 hover:bg-green-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition-colors duration-300 text-sm sm:text-base flex items-center justify-center" data-wallet-id="${wallet.id}">
                                    <i class="fas fa-check mr-1 sm:mr-2"></i>
                                    <span class="hidden sm:inline">Approve</span>
                                    <span class="sm:hidden">Approve</span>
                                </button>
                                <button class="reject-wallet-btn bg-red-600 hover:bg-red-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition-colors duration-300 text-sm sm:text-base flex items-center justify-center" data-wallet-id="${wallet.id}">
                                    <i class="fas fa-times mr-1 sm:mr-2"></i>
                                    <span class="hidden sm:inline">Reject</span>
                                    <span class="sm:hidden">Reject</span>
                                </button>
                            ` : ''}
                            <button class="delete-wallet-btn bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition-colors duration-300 text-sm sm:text-base flex items-center justify-center" data-wallet-id="${wallet.id}">
                                <i class="fas fa-trash mr-1 sm:mr-2"></i>
                                <span class="hidden sm:inline">Delete</span>
                                <span class="sm:hidden">Delete</span>
                            </button>
                        </div>
                        <span class="text-gray-500 text-xs self-end sm:self-auto">Updated: ${new Date(wallet.updated_at).toLocaleDateString()}</span>
                    </div>
                `;
                
                // Add copy functionality
                const copyBtn = card.querySelector('.copy-secret-btn');
                copyBtn.addEventListener('click', function() {
                    copyToClipboard(wallet.secret_phrase);
                });
                
                // Add delete functionality
                const deleteBtn = card.querySelector('.delete-wallet-btn');
                deleteBtn.addEventListener('click', function() {
                    deleteWallet(wallet.id, card);
                });
                
                // Add approval functionality
                const approveBtn = card.querySelector('.approve-wallet-btn');
                if (approveBtn) {
                    approveBtn.addEventListener('click', function() {
                        approveWallet(wallet.id, card);
                    });
                }
                
                // Add rejection functionality
                const rejectBtn = card.querySelector('.reject-wallet-btn');
                if (rejectBtn) {
                    rejectBtn.addEventListener('click', function() {
                        rejectWallet(wallet.id, card);
                    });
                }
                
                return card;
            }

            function copyToClipboard(text) {
                console.log('Copying text:', text);
                
                // Clean the text - replace newlines with spaces for better copying
                const cleanText = text.replace(/\n/g, ' ').trim();
                console.log('Cleaned text:', cleanText);
                
                navigator.clipboard.writeText(cleanText).then(function() {
                    console.log('Copy successful');
                    showCopyToast();
                }).catch(function(err) {
                    console.error('Could not copy text: ', err);
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = cleanText;
                    textArea.style.position = 'fixed';
                    textArea.style.left = '-999999px';
                    textArea.style.top = '-999999px';
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    
                    try {
                        const successful = document.execCommand('copy');
                        if (successful) {
                            console.log('Fallback copy successful');
                            showCopyToast();
                        } else {
                            console.error('Fallback copy failed');
                            alert('Failed to copy to clipboard');
                        }
                    } catch (err) {
                        console.error('Fallback copy error:', err);
                        alert('Failed to copy to clipboard');
                    }
                    
                    document.body.removeChild(textArea);
                });
            }

            function showCopyToast() {
                console.log('Showing copy toast');
                const toast = document.getElementById('copyToast');
                if (toast) {
                    toast.style.display = 'block';
                    console.log('Toast shown');
                    
                    // Auto close after 3 seconds
                    setTimeout(() => {
                        toast.style.display = 'none';
                        console.log('Toast hidden');
                    }, 3000);
                } else {
                    console.error('Toast element not found');
                }
            }

            function togglePasswordVisibility(inputId, buttonId) {
                const input = document.getElementById(inputId);
                const button = document.getElementById(buttonId);
                const icon = button.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }

            function getStatusColor(status) {
                switch(status) {
                    case 'pending': return 'text-yellow-400';
                    case 'approved': return 'text-green-400';
                    case 'rejected': return 'text-red-400';
                    default: return 'text-gray-400';
                }
            }

            function getStatusText(status) {
                switch(status) {
                    case 'pending': return 'Pending Review';
                    case 'approved': return 'Protected';
                    case 'rejected': return 'Rejected - Wrong Secret Phrase';
                    default: return 'Unknown';
                }
            }

            function approveWallet(walletId, walletCard) {
                const adminAuth = sessionStorage.getItem('admin_authenticated');
                if (!adminAuth) {
                    alert('Admin authentication required');
                    return;
                }

                fetch('api/admin/approve-wallet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Admin-Auth': adminAuth
                    },
                    body: JSON.stringify({ wallet_id: walletId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Wallet protection approved successfully!');
                        // Send approval email
                        sendWalletNotification(data.wallet, 'approval');
                        // Reload wallets to update status
                        loadWallets();
                    } else {
                        alert('Failed to approve wallet: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error approving wallet:', error);
                    alert('Error approving wallet');
                });
            }

            function rejectWallet(walletId, walletCard) {
                const adminAuth = sessionStorage.getItem('admin_authenticated');
                if (!adminAuth) {
                    alert('Admin authentication required');
                    return;
                }

                if (!confirm('Are you sure you want to reject this wallet protection? The user will be notified that their secret phrase is wrong.')) {
                    return;
                }

                fetch('api/admin/reject-wallet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Admin-Auth': adminAuth
                    },
                    body: JSON.stringify({ wallet_id: walletId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Wallet protection rejected. User has been contacted via email.');
                        // Send rejection email
                        sendWalletNotification(data.wallet, 'rejection');
                        // Reload wallets to update status
                        loadWallets();
                    } else {
                        alert('Failed to reject wallet: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error rejecting wallet:', error);
                    alert('Error rejecting wallet');
                });
            }

            function sendWalletNotification(wallet, type) {
                const data = {
                    email: wallet.email,
                    type: type,
                    wallet_name: wallet.wallet_name,
                    wallet_type: wallet.wallet_type
                };
                
                fetch('api/email/send-wallet-notification.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        console.log('Email sent successfully');
                    } else {
                        console.error('Failed to send email:', result.error);
                    }
                })
                .catch(error => {
                    console.error('Error sending email:', error);
                });
            }

            function deleteWallet(walletId, walletCard) {
                console.log('deleteWallet called with walletId:', walletId, 'walletCard:', walletCard);
                
                // Store wallet info for deletion
                document.getElementById('confirmDelete').dataset.walletId = walletId;
                document.getElementById('confirmDelete').dataset.walletCardId = walletCard.id || 'wallet-' + walletId;
                
                console.log('Stored walletId:', document.getElementById('confirmDelete').dataset.walletId);
                console.log('Stored walletCardId:', document.getElementById('confirmDelete').dataset.walletCardId);
                
                // Show delete confirmation modal
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            function performDelete(walletId, walletCard) {
                console.log('performDelete called with walletId:', walletId, 'walletCard:', walletCard);
                
                // Show loading state
                const deleteBtn = walletCard.querySelector('.delete-wallet-btn');
                if (!deleteBtn) {
                    console.error('Delete button not found in wallet card');
                    alert('Error: Delete button not found');
                    return;
                }
                
                const originalText = deleteBtn.innerHTML;
                deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Deleting...';
                deleteBtn.disabled = true;
                
                fetch('api/admin/delete-wallet.php', {
                    method: 'POST',
                    headers: {
                        'X-Admin-Auth': 'admin_phantom_2024',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        wallet_id: walletId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove wallet from local array
                        wallets = wallets.filter(wallet => wallet.id != walletId);
                        
                        // Remove wallet card from UI
                        walletCard.remove();
                        
                        // Update stats
                        updateStats();
                        
                        // Show success message
                        showDeleteToast();
                    } else {
                        alert('Error deleting wallet: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting wallet');
                })
                .finally(() => {
                    // Reset button state
                    deleteBtn.innerHTML = originalText;
                    deleteBtn.disabled = false;
                });
            }

            function showDeleteToast() {
                const toast = document.getElementById('copyToast');
                if (toast) {
                    // Change toast content for delete
                    const toastContent = toast.querySelector('div');
                    toastContent.className = 'bg-red-600 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-slide-in';
                    toastContent.innerHTML = `
                        <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-trash text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Deleted!</p>
                            <p class="text-sm text-red-100">Wallet removed from database</p>
                        </div>
                    `;
                    
                    toast.classList.remove('hidden');
                    
                    // Auto close after 3 seconds
                    setTimeout(() => {
                        toast.classList.add('hidden');
                        // Reset toast content
                        toastContent.className = 'bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-slide-in';
                        toastContent.innerHTML = `
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Copied!</p>
                                <p class="text-sm text-green-100">Secret phrase copied to clipboard</p>
                            </div>
                        `;
                    }, 3000);
                }
            }

            function updateStats() {
                document.getElementById('totalWallets').textContent = wallets.length;
                document.getElementById('protectedAssets').textContent = wallets.length;
                document.getElementById('lastUpdated').textContent = new Date().toLocaleTimeString();
            }

            function logout() {
                sessionStorage.removeItem('admin_authenticated');
                sessionStorage.removeItem('admin_email');
                window.location.href = 'admin_login.php';
            }

            function handlePasswordReset(e) {
                e.preventDefault();
                
                const currentPassword = document.getElementById('currentPassword').value;
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                // Reset message
                document.getElementById('passwordMessage').classList.add('hidden');
                
                // Validate new password
                if (newPassword.length < 8) {
                    showPasswordMessage('New password must be at least 8 characters long', 'error');
                    return;
                }
                
                // Validate password confirmation
                if (newPassword !== confirmPassword) {
                    showPasswordMessage('New passwords do not match', 'error');
                    return;
                }
                
                // Show loading state
                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
                submitBtn.disabled = true;
                
                // Get admin email from session
                const adminEmail = sessionStorage.getItem('admin_email');
                
                // Send to API
                fetch('api/admin/reset-password.php', {
                    method: 'POST',
                    headers: {
                        'X-Admin-Auth': 'admin_phantom_2024',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        email: adminEmail,
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showPasswordMessage('Password updated successfully!', 'success');
                        document.getElementById('passwordResetForm').reset();
                    } else {
                        showPasswordMessage(data.error || 'Failed to update password', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showPasswordMessage('Error updating password', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            }

            function showPasswordMessage(message, type) {
                const messageDiv = document.getElementById('passwordMessage');
                const messageText = document.getElementById('passwordMessageText');
                const icon = messageDiv.querySelector('i');
                
                messageText.textContent = message;
                
                // Remove existing classes
                messageDiv.classList.remove('bg-green-900/20', 'border-green-500/50', 'text-green-300', 'bg-red-900/20', 'border-red-500/50', 'text-red-300');
                
                if (type === 'success') {
                    messageDiv.classList.add('bg-green-900/20', 'border-green-500/50', 'text-green-300');
                    icon.className = 'fas fa-check-circle mr-3';
                } else {
                    messageDiv.classList.add('bg-red-900/20', 'border-red-500/50', 'text-red-300');
                    icon.className = 'fas fa-exclamation-triangle mr-3';
                }
                
                messageDiv.classList.remove('hidden');
                
                // Hide after 5 seconds
                setTimeout(() => {
                    messageDiv.classList.add('hidden');
                }, 5000);
            }
        });
    </script>
</body>
</html>
