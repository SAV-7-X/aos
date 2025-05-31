<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h1 class="welcome-title">Welcome back</h1>
            <p class="welcome-subtitle">Sign in to continue to AOS</p>
        </div>

        <form wire:submit.prevent="login" id="loginForm">
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input 
                    type="email" 
                    id="email" 
                    wire:model.defer="email"
                    class="form-input"
                    placeholder="Enter your email"
                    required
                >
                @error('email') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    wire:model.defer="password"
                    class="form-input"
                    placeholder="Enter your password"
                    required
                >
                @error('password') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <button wire:loading.attr="disabled" wire:target="login" type="submit" class="login-button" id="loginBtn">
    <i class="fas fa-sign-in-alt"></i>

    <!-- Normal state -->
    <span wire:loading.remove wire:target="login">Sign In</span>

    <!-- Loading state -->
    <div wire:loading.inline wire:target="login" class="spinner"></div>
    <span wire:loading wire:target="login">Signing in...</span>
</button>

        </form>
    </div>
</div>
