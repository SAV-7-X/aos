@if(auth()->check() && !auth()->user()->is_admin)
    <script>window.location.href = "/login";</script>
@endif

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Aos Dashboard
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href={{asset("assets/css/soft-ui-dashboard.css")}} rel="stylesheet" />
  <!-- Nepcha Analytics (nepcha.com) -->
  <!-- Nepcha is a easy-to-use web analytics. No cookies and fully compliant with GDPR, CCPA and PECR. -->
  <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .card {
      border-radius: 3px !important;
    }

    /* Loader Styles */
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
  @stack('styles')
</head>

<body class="g-sidenav-show  bg-gray-100">
  <!-- Page Loader -->
<div id="loader-overlay" style="flex-direction:column;">
    <svg class="loader-icon" width="60" height="60" viewBox="0 0 50 50">
        <!-- Outline Cog Icon (black stroke) -->
        <g>
            <path
                d="M34.94 27.06a9.01 9.01 0 0 0 0-4.12l2.12-1.65a1 1 0 0 0 .24-1.31l-2-3.46a1 1 0 0 0-1.25-.45l-2.49 1a8.96 8.96 0 0 0-3.56-2.06l-.38-2.65A1 1 0 0 0 25 10h-4a1 1 0 0 0-1 .85l-.38 2.65a8.96 8.96 0 0 0-3.56 2.06l-2.49-1a1 1 0 0 0-1.25.45l-2 3.46a1 1 0 0 0 .24 1.31l2.12 1.65a9.01 9.01 0 0 0 0 4.12l-2.12 1.65a1 1 0 0 0-.24 1.31l2 3.46a1 1 0 0 0 1.25.45l2.49-1a8.96 8.96 0 0 0 3.56 2.06l.38 2.65A1 1 0 0 0 21 40h4a1 1 0 0 0 1-.85l.38-2.65a8.96 8.96 0 0 0 3.56-2.06l2.49 1a1 1 0 0 0 1.25-.45l2-3.46a1 1 0 0 0-.24-1.31l-2.12-1.65zM23 29a6 6 0 1 1 0-12 6 6 0 0 1 0 12z"
                fill="none"
                stroke="#222"
                stroke-width="2"
            />
        </g>
    </svg>
    <div style="margin-top:18px;font-size:1.1rem;color:#222;font-weight:500;text-align:center;">
        Take a deep breath
    </div>
</div>

  @include('components.layouts.sidebar')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
    @include('components.layouts.topbar')
    {{-- @yield('content') --}}
    {{$slot}}
  </main>
  @include('components.layouts.settings')
  @include('components.layouts.scripts')


  @stack('scripts')
  <!-- Loader Script -->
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
          background: ' #0c6c3f', // Light green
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
          background: ' #0c6c3f', // Light green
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

  {{-- Logout script --}}
  <script>
    document.getElementById('logout').addEventListener('submit', function (e) {
      e.preventDefault();  // Prevent default form submission

      // Dispatch notification before submitting
      document.dispatchEvent(new CustomEvent('notify', {
        detail: {
          message: 'Redirecting to login page',
          type: 'info'
        }
      }));

      // Submit the form programmatically
      this.submit();
    });
  </script>

</body>

</html>