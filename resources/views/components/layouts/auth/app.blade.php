<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AOS Login</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"> --}}
    {{-- <link href="https://fonts.googleapis.com/css2?family=Leckerli+One&family=Tangerine:wght@400;700&display=swap" rel="stylesheet"> --}}
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gidole&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Gidole", cursive;
  font-weight: 400;
  font-style: normal;
            background: url('{{asset('media/login_background.jpg')}}') center/cover no-repeat fixed;
            min-height: 100vh;
            position: relative;
        }

        /* Dark overlay for better text readability */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        /* Top status bar */
        .status-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
              /* background: linear-gradient(135deg, #1e346573, #1e3b8a7d); */
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0px 2p x2px #1e3465;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
            z-index: 1000;
            color: white;
        }

        .status-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .date-time {
            text-align: left;
        }

        .time {
            font-size: 1.4rem;
            font-weight: 500;
            margin-bottom: -2px;
        }

        .date {
            font-size: 0.85rem;
            opacity: 0.8;
            font-weight: 300;
        }

        .wallet {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .connectivity {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .connectivity-status {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            transition: background-color 0.3s ease;
        }

        .status-dot.connected {
            background: #22c55e;
        }

        /* Login container */
        .login-container {
            position: relative;
            z-index: 100;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 1rem 2rem;
        }

        .login-card {
            /* background: rgba(255, 255, 255, 0.95); */
            /* backdrop-filter: blur(20px); */
            /* border: 1px solid rgba(255, 255, 255, 0.3); */
            border-radius: 16px;
            /* box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); */
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
              background: linear-gradient(135deg, #1e3465, #1e3a8a);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .user-avatar i {
            font-size: 2rem;
            color: white;
        }

        .welcome-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            font-size: 0.9rem;
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #f4f4f6;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: none;
            border-radius: 3px;
            font-size: 0.9rem;
            color: #1e3465;
            background: rgba(255, 255, 255, 0.462);
            backdrop-filter: blur(10px);
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-input.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        .login-button {
            width: 100%;
            background: linear-gradient(135deg, #1e3465, #1e3a8a);
            border: none;
            border-radius: 8px;
            padding: 0.875rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .login-button:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .login-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .status-bar {
                padding: 0 1rem;
            }
            
            .status-left {
                gap: 1rem;
            }
            
            .time {
                font-size: 1.2rem;
            }
            
            .wallet,
            .connectivity {
                font-size: 0.8rem;
            }
            
            .login-card {
                margin: 1rem;
                padding: 2rem;
            }
        }

        @media (max-width: 480px) {
            .status-left {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .wallet {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
            }
        }
    </style>
</head>

<body>
    <!-- Status Bar -->
    <div class="status-bar">
        <div class="status-left">
            <div class="date-time">
                <div class="time" id="current-time">12:34</div>
                <div class="date" id="current-date">Monday, January 15</div>
            </div>
            
            <div class="wallet">
                <i class="fas fa-wallet"></i>
                <span>$2,450.75</span>
            </div>
        </div>
        
        <div class="connectivity">
            <div class="connectivity-status">
                <div class="status-dot" id="connection-dot"></div>
                <span id="connection-text">Checking...</span>
            </div>
        </div>
    </div>

    <!-- Login Container -->
{{$slot}}

    <script>
        // Update date and time
        function updateDateTime() {
            const now = new Date();
            
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            });
            
            const dateString = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                month: 'long', 
                day: 'numeric' 
            });
            
            document.getElementById('current-time').textContent = timeString;
            document.getElementById('current-date').textContent = dateString;
        }

        // Check connectivity
        function checkConnectivity() {
            const dot = document.getElementById('connection-dot');
            const text = document.getElementById('connection-text');
            
            if (navigator.onLine) {
                // Test actual connectivity by trying to fetch a small resource
                fetch('https://www.google.com/favicon.ico', {
                    method: 'HEAD',
                    mode: 'no-cors',
                    cache: 'no-cache'
                }).then(() => {
                    dot.classList.add('connected');
                    text.textContent = 'Connected';
                }).catch(() => {
                    dot.classList.remove('connected');
                    text.textContent = 'Limited';
                });
            } else {
                dot.classList.remove('connected');
                text.textContent = 'Offline';
            }
        }

        // Form handling
        // document.getElementById('loginForm').addEventListener('submit', function(e) {
        //     e.preventDefault();
            
        //     const btn = document.getElementById('loginBtn');
        //     const email = document.getElementById('email');
        //     const password = document.getElementById('password');
            
        //     // Clear previous errors
        //     document.getElementById('email-error').textContent = '';
        //     document.getElementById('password-error').textContent = '';
        //     email.classList.remove('error');
        //     password.classList.remove('error');
            
        //     // Basic validation
        //     let hasError = false;
            
        //     if (!email.value) {
        //         document.getElementById('email-error').textContent = 'Email is required';
        //         email.classList.add('error');
        //         hasError = true;
        //     }
            
        //     if (!password.value) {
        //         document.getElementById('password-error').textContent = 'Password is required';
        //         password.classList.add('error');
        //         hasError = true;
        //     }
            
        //     if (hasError) return;
            
        //     // Show loading state
        //     btn.disabled = true;
        //     btn.innerHTML = '<div class="spinner"></div><span>Signing in...</span>';
            
        //     // Simulate login process
        //     setTimeout(() => {
        //         btn.disabled = false;
        //         btn.innerHTML = '<i class="fas fa-sign-in-alt"></i><span>Sign In</span>';
                
        //         // For demo purposes - you would handle actual login here
        //         alert('Login functionality would be implemented here');
        //     }, 2000);
        // });

        // Event listeners for connectivity changes
        window.addEventListener('online', checkConnectivity);
        window.addEventListener('offline', checkConnectivity);

        // Initialize
        updateDateTime();
        checkConnectivity();
        setInterval(updateDateTime, 1000);
        setInterval(checkConnectivity, 30000); // Check connectivity every 30 seconds
    </script>
</body>
</html>