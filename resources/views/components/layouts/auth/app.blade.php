@php
    if (auth()->check() && auth()->user()->is_admin) {
        header('Location: ' . route('dashboard'));
        exit;
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AOS Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    {{--
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Gidole&display=swap');

        * {
            font-family: "Gidole", sans-serif;
            font-weight: 400;
            font-style: normal;
        }

        body {}

        #loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease-out;
        }

        .loader-icon {
            font-size: 50px;
            color: #5e72e4;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="bg-gradient-to-r from-blue-100 to-blue-50 font-sans">
    <div id="loader-overlay">
        <i class="fas fa-cog loader-icon"></i>
    </div>
    <!-- Main Content -->
    {{$slot}}
    <!-- Notyf CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <!-- Notyf JS -->
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <script>
        const notyf = new Notyf();

        function notify(message, type) {
            if (type === 'success') {
                notyf.open({
                    type: 'success',
                    message: message,
                    background: '#0c6c3f', // Light green
                    duration: 3000,
                    position: {
                        x: 'end',
                        y: 'top'
                    }
                });
            } else if (type === 'error') {
                notyf.open({
                    type: 'error',
                    message: message,
                    background: '#0c6c3f', // Light green
                    duration: 3000,
                    position: {
                        x: 'end',
                        y: 'top'
                    }
                });
            } else if (type === 'warning') {
                notyf.open({
                    type: 'warning',
                    message: message,
                    background: 'orange',
                    duration: 3000,
                    position: {
                        x: 'end',
                        y: 'top'
                    }
                });
            } else {
                notyf.open({
                    type: 'info',
                    message: message,
                    background: 'blue',
                    duration: 3000,
                    position: {
                        x: 'end',
                        y: 'top'
                    }
                });
            }
        }

        // Listen to custom event
        document.addEventListener('notify', function (e) {
            const { message, type } = e.detail;
            notify(message, type);
        });

        // Example usage:
        // Dispatch this from anywhere to trigger the notification
        // document.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Task completed!', type: 'success' } }));
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    // Toggle eye icon
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Hide loader when page is fully loaded
            window.addEventListener('load', hideLoader);

            // Also hide loader after a certain timeout as fallback
            setTimeout(hideLoader, 3000);

            // Livewire specific - hide loader when Livewire finished loading
            document.addEventListener('livewire:initialized', hideLoader);

            // Show loader during Livewire navigation
            document.addEventListener('livewire:navigating', showLoader);
            document.addEventListener('livewire:navigated', hideLoader);

            function hideLoader() {
                const loader = document.getElementById('loader-overlay');
                if (loader) {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 300);
                }
            }

            function showLoader() {
                const loader = document.getElementById('loader-overlay');
                if (loader) {
                    loader.style.display = 'flex';
                    setTimeout(() => {
                        loader.style.opacity = '1';
                    }, 10);
                }
            }
        });
    </script>
</body>

</html>