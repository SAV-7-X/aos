<div class="min-h-screen flex">
    <style>
        .right_side {
            background: url("{{asset('media/login_background.jpg')}}");
            background: rgba(255, 255, 255, 0.163);
            /* background-position: center; */
            /* background-size: cover; */
            position: relative;
            overflow: hidden;
            /* clip-path: polygon(15% 0, 100% 0, 100% 100%, 0% 100%); */
        }
        
        /* Clip path for the form container */
        .form-container {
            /* clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%); */
        }
        
        input:focus
        {
            border: rgb(253, 74, 20);
            outline: rgb(253, 74, 20);
        }
        
        .video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            /* z-index: 2; */
        }
        
        .video-container video {
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            object-fit: cover;
            /* z-index: 12; */
        }
        
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            /* z-index: 1; */
        }
        
        .time-display {
            color: white;
            font-size: 3rem;
            font-weight: 300;
        }
        
        .date-display {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
        }
        
        .content-wrapper {
            position: relative;
            z-index: 2;
        }
        
        /* Responsive form improvements */
        @media (max-width: 640px) {
            .form-container {
                padding: 1.5rem;
                clip-path: none;
            }
            
            .right_side {
                clip-path: none;
            }
        }
    </style>
    
    <div class="hidden lg:block lg:w-1/2 right_side">
        <div class="video-container">
            <video id="video" autoplay muted loop playsinline>
                <source src="{{asset("media/login_vid.mp4")}}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="overlay"></div>
        </div>
        
        <div class="h-full flex flex-col w-full items-center justify-end p-8 content-wrapper">
    <!-- Time Display -->
    <div class="flex flex-col items-center justify-center">
        <div id="current-time" class="time-display text-4xl font-bold">12:34:56</div>
        <div id="current-date" class="date-display text-lg text-gray-500">Monday, January 15, 2023</div>
    </div>
</div>

    </div>
    
    <!-- Left Column - Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-yellow-50 p-4 sm:p-6 md:p-8 form-container">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="mb-3 sm:mb-10 w-full flex justify-center">
                <img src="{{ asset('media/aos-logo.png') }}" alt="AOS Logo" class="h-10 sm:h-20">
            </div>
            
            <!-- Login Form -->
            <div class="mb-6 sm:mb-10 ">
                <h1 class="text-2xl text-center sm:text-3xl font-bold text-gray-800 mb-2">Welcome Back</h1>
                <p class="text-gray-600 text-center text-sm sm:text-base">Please sign in to access your financial dashboard</p>
            </div>

            <form wire:submit.prevent="login">
                <!-- Email Field -->
                <div class="mb-5 sm:mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        wire:model.defer="email"
                        class="w-full px-3 sm:px-4 py-3 sm:py-3.5 bg-blue-100 border-0 rounded-md text-gray-900 focus:ring-2 focus:ring-blue-900"
                        placeholder="name@company.com" 
                        required
                    />
                    @error('email') 
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p> 
                    @enderror
                </div>
                
                <!-- Password Field -->
                <div class="mb-5 sm:mb-6">
                    <div class="flex justify-between mb-1 sm:mb-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <a href="#" class="text-xs sm:text-sm text-blue-900 hover:text-red-600">Forgot Password?</a>
                    </div>
                    <div class="relative">
                        <input 
                            id="password" 
                            type="password" 
                            wire:model.defer="password"
                            class="w-full px-3 sm:px-4 py-3 sm:py-3.5 bg-blue-100 border-0 rounded-md text-gray-900 focus:ring-2 focus:ring-blue-900" 
                            placeholder="••••••••"
                            required
                        />
                        <button 
                            type="button" 
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    @error('password') 
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p> 
                    @enderror
                </div>
                
                <!-- Remember Me -->
                <div class="mb-6 sm:mb-8">
                    <label class="inline-flex items-center">
                        <input 
                            type="checkbox" 
                            wire:model.defer="remember"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        />
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button 
                    type="submit" 
                    wire:loading.attr="disabled" 
                    wire:target="login"
                    class="w-full flex items-center justify-center py-3 sm:py-3.5 px-4 bg-blue-900 hover:bg-blue-800 text-white rounded-md font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-800"
                >
                    <!-- Normal state -->
                    <span wire:loading.remove wire:target="login" class="text-center flex">
                        Sign In &#x27A4;
                        
                    </span>
                    
                    <!-- Loading state -->
                    <span wire:loading wire:target="login" class="flex  items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                       
                    </span>
                </button>
            </form>
            
            <!-- Account Help -->
            <div class="mt-6 sm:mt-8 text-center">
                <p class="text-xs sm:text-sm text-gray-600">
                    Don't have an account? <a href="#" class="font-medium text-blue-900">Contact your administrator.</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle functionality
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icon
                if (type === 'password') {
                    this.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z" /><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" /></svg>';
                } else {
                    this.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" /><path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z" /></svg>';
                }
            });
        }
        
        // Clock functionality
        function updateClock() {
            const now = new Date();
            
            // Time with seconds
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit',
                hour12: false 
            });
            
            // Date with year
            const dateString = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                month: 'long', 
                day: 'numeric',
                year: 'numeric'
            });
            
            document.getElementById('current-time').textContent = timeString;
            document.getElementById('current-date').textContent = dateString;
        }
        
        // Initial update
        updateClock();
        
        // Update every second
        setInterval(updateClock, 1000);
    });
</script>






