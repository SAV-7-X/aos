<div class="container-fluid py-4">
    @push('styles')
        <style>
            .profile-card {
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                overflow: hidden;
                transition: all 0.3s ease;
            }
            
            .profile-header {
                background-image: linear-gradient(310deg, #001e3c 0%, #002b59 100%);
                padding: 25px 15px;
                position: relative;
            }
            
            .avatar-container {
                margin-top: -50px;
            }
            
            .avatar-xl {
                height: 100px;
                width: 100px;
                border: 4px solid white;
            }
            
            .tab-content {
                min-height: 300px;
            }
            
            .nav-pills .nav-link.active {
                background-image: linear-gradient(310deg, #ff8c00 0%, #ff6a00 100%);
                box-shadow: 0 3px 5px rgba(0, 0, 0, 0.15);
            }
            
            .form-control:focus, .form-select:focus {
                border-color: #ff8c00;
                box-shadow: 0 0 0 2px rgba(255, 140, 0, 0.25);
            }
            
            .btn-primary {
                background-image: linear-gradient(310deg, #ff8c00 0%, #ff6a00 100%);
                border: none;
            }
            
            .btn-primary:hover {
                background-image: linear-gradient(310deg, #ff7b00 0%, #ec6200 100%);
                box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
            }
            
            .transaction-item {
                transition: all 0.2s ease;
                border-radius: 10px;
            }
            
            .transaction-item:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }
            
            .badge-credit {
                background-color: rgba(255, 140, 0, 0.15);
                color: #ff8c00;
            }
            
            .badge-debit {
                background-color: rgba(0, 30, 60, 0.15);
                color: #001e3c;
            }
            
            .balance-card {
                background-image: linear-gradient(310deg, #001e3c 0%, #002b59 100%);
                color: white;
                border-radius: 15px;
            }
            
            .text-gradient {
                background: linear-gradient(310deg, #ff8c00, #ff6a00);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            
            .cursor-pointer {
                cursor: pointer;
            }
            
            /* Animation for notification */
            @keyframes fadeOut {
                0% { opacity: 1; }
                90% { opacity: 1; }
                100% { opacity: 0; }
            }
            
            .notification-alert {
                animation: fadeOut 5s forwards;
            }

            .btn-outline-primary {
                color: #ff8c00;
                border-color: #ff8c00;
            }

            .btn-outline-primary:hover {
                background-color: #ff8c00;
                color: white;
            }

            .avatar.bg-gradient-primary {
                background-image: linear-gradient(310deg, #ff8c00 0%, #ff6a00 100%);
            }
        </style>
    @endpush
    
    <!-- Success/Error Messages -->
    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show notification-alert" role="alert">
            <span class="alert-icon"><i class="fas fa-check-circle"></i></span>
            <span class="alert-text">{{ $successMessage }}</span>
            <button type="button" class="btn-close" wire:click="clearMessages"></button>
        </div>
    @endif
    
    @if($errorMessage)
        <div class="alert alert-danger alert-dismissible fade show notification-alert" role="alert">
            <span class="alert-icon"><i class="fas fa-exclamation-circle"></i></span>
            <span class="alert-text">{{ $errorMessage }}</span>
            <button type="button" class="btn-close" wire:click="clearMessages"></button>
        </div>
    @endif

    <!-- User Profile Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card profile-card">
                <div class="profile-header">
                    <h4 class="text-white mb-0">User Profile</h4>
                    <p class="text-white opacity-8 mb-0">Manage user details, wallet and transactions</p>
                </div>
                <div class="card-body pt-0">
                    <div class="row justify-content-center">
                        <div class="col-auto">
                            <div class="avatar-container mt-n6 mb-3">
                                <div class="avatar avatar-xl position-relative bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center">
                                    <span class="text-white text-uppercase text-xl">{{ substr($userData->name ?? 'User', 0, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mb-4">
                        <h3>{{ $userData->name ?? 'User' }}</h3>
                        <p class="text-muted">
                            <i class="fas fa-envelope me-1"></i> {{ $userData->email ?? 'No email' }}
                            @if($userData->mobile_number)
                                <span class="mx-2">|</span>
                                <i class="fas fa-phone me-1"></i> {{ $userData->mobile_number }}
                            @endif
                        </p>
                        <div>
                            @if($userData->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($userData->status === 'inactive')
                                <span class="badge bg-secondary">Inactive</span>
                            @elseif($userData->status === 'blocked')
                                <span class="badge bg-danger">Blocked</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Tab Navigation -->
                    <ul class="nav nav-pills nav-justified mb-3" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'personal' ? 'active' : '' }}" 
                                wire:click="setActiveTab('personal')" type="button">
                                <i class="fas fa-user me-2"></i> Personal Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'wallet' ? 'active' : '' }}" 
                                wire:click="setActiveTab('wallet')" type="button">
                                <i class="fas fa-wallet me-2"></i> Wallet
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $activeTab === 'transactions' ? 'active' : '' }}" 
                                wire:click="setActiveTab('transactions')" type="button">
                                <i class="fas fa-exchange-alt me-2"></i> Transactions
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Tab Content -->
                    <div class="tab-content" id="profileTabsContent">
                        <!-- Personal Info Tab -->
                        <div class="tab-pane fade {{ $activeTab === 'personal' ? 'show active' : '' }}">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card shadow-none border">
                                        <div class="card-header pb-0">
                                            <div class="d-flex align-items-center">
                                                <p class="mb-0 fw-bold">Edit Profile</p>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <form wire:submit.prevent="updateProfile">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="name" class="form-control-label">Full Name</label>
                                                            <input wire:model="name" id="name" class="form-control" type="text">
                                                            @error('name') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="email" class="form-control-label">Email</label>
                                                            <input wire:model="email" id="email" class="form-control" type="email">
                                                            @error('email') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="mobile_number" class="form-control-label">Mobile Number</label>
                                                            <input wire:model="mobile_number" id="mobile_number" class="form-control" type="text">
                                                            @error('mobile_number') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="status" class="form-control-label">Status</label>
                                                            <select wire:model="status" id="status" class="form-select">
                                                                <option value="active">Active</option>
                                                                <option value="inactive">Inactive</option>
                                                                <option value="blocked">Blocked</option>
                                                            </select>
                                                            @error('status') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-end mt-4">
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                            
                                            <hr class="horizontal dark my-4">
                                            
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <p class="mb-0 fw-bold">Change Password</p>
                                                </div>
                                                <div class="ms-auto">
                                                    <button type="button" wire:click="togglePasswordForm" class="btn btn-sm btn-outline-primary">
                                                        {{ $showPasswordForm ? 'Cancel' : 'Change Password' }}
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            @if($showPasswordForm)
                                                <form wire:submit.prevent="updatePassword" class="mt-3">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label for="current_password" class="form-control-label">Current Password</label>
                                                                <input wire:model="current_password" id="current_password" class="form-control" type="password">
                                                                @error('current_password') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="new_password" class="form-control-label">New Password</label>
                                                                <input wire:model="new_password" id="new_password" class="form-control" type="password">
                                                                @error('new_password') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="new_password_confirmation" class="form-control-label">Confirm New Password</label>
                                                                <input wire:model="new_password_confirmation" id="new_password_confirmation" class="form-control" type="password">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end mt-4">
                                                        <button type="submit" class="btn btn-primary">Update Password</button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Wallet Tab -->
                        <div class="tab-pane fade {{ $activeTab === 'wallet' ? 'show active' : '' }}">
                            <div class="row mb-4">
                                <div class="col-lg-12 col-md-12 mx-auto">
                                    <div class="card balance-card">
                                        <div class="card-body p-4 text-center">
                                            <h5 class="text-white opacity-8 mb-3">Wallet Balance</h5>
                                            <h2 class="text-white mb-3 fw-bold">₹ {{ number_format($balance ?? 0, 2) }}</h2>
                                            <p class="text-white opacity-8 mb-1 small">
                                                <i class="fas fa-clock me-1"></i> 
                                                Last transaction: 
                                                {{ $wallet && $wallet->last_transaction ? $wallet->last_transaction->diffForHumans() : 'Never' }}
                                            </p>
                                            <div class="mt-4">
                                                <button wire:click="toggleTransactionForm" class="btn btn-sm bg-white text-dark me-2">
                                                    <i class="fas fa-plus-circle me-1"></i> Add Money
                                                </button>
                                                <button wire:click="toggleTransactionForm" class="btn btn-sm bg-white text-dark">
                                                    <i class="fas fa-minus-circle me-1"></i> Withdraw
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($showTransactionForm)
                                <div class="row">
                                    <div class="col-md-12 mx-auto">
                                        <div class="card shadow-sm">
                                            <div class="card-header pb-0">
                                                <div class="d-flex align-items-center">
                                                    <p class="mb-0 fw-bold">New Transaction</p>
                                                    <button type="button" wire:click="toggleTransactionForm" class="btn btn-link text-dark ms-auto mb-0">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <form wire:submit.prevent="processTransaction">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="form-control-label">Transaction Type</label>
                                                                <div class="btn-group w-100" role="group">
                                                                    <input type="radio" wire:model="transactionType" value="credit" class="btn-check" id="credit" autocomplete="off">
                                                                    <label class="btn btn-outline-success" for="credit">Credit (Add Money)</label>
                                                                    
                                                                    <input type="radio" wire:model="transactionType" value="debit" class="btn-check" id="debit" autocomplete="off">
                                                                    <label class="btn btn-outline-danger" for="debit">Debit (Withdraw)</label>
                                                                </div>
                                                                @error('transactionType') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="amount" class="form-control-label">Amount</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text">₹</span>
                                                                    <input wire:model="amount" id="amount" class="form-control" type="number" min="1" step="0.01">
                                                                </div>
                                                                @error('amount') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label for="description" class="form-control-label">Description</label>
                                                                <input wire:model="description" id="description" class="form-control" type="text">
                                                                @error('description') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label for="remark" class="form-control-label">Remark (Optional)</label>
                                                                <textarea wire:model="remark" id="remark" class="form-control" rows="2"></textarea>
                                                                @error('remark') <span class="text-danger text-xs">{{ $message }}</span> @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end mt-4">
                                                        <button type="button" wire:click="toggleTransactionForm" class="btn btn-light me-2">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Process Transaction</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card shadow-none border">
                                        <div class="card-header pb-0">
                                            <h6 class="mb-0">Recent Transactions</h6>
                                        </div>
                                        <div class="card-body px-0 pt-0">
                                            @if($transactions->count() > 0)
                                                <div class="table-responsive p-0">
                                                    <table class="table align-items-center mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type</th>
                                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Amount</th>
                                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Description</th>
                                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($transactions->take(5) as $transaction)
                                                                <tr>
                                                                    <td>
                                                                        <div class="d-flex px-3 py-1">
<div>
                                                                                @if($transaction->type === 'credit')
                                                                                    <div class="icon icon-shape icon-sm bg-success-soft text-success text-center rounded-circle me-2">
                                                                                        <i class="fas fa-arrow-down"></i>
                                                                                    </div>
                                                                                @else
                                                                                    <div class="icon icon-shape icon-sm bg-danger-soft text-danger text-center rounded-circle me-2">
                                                                                        <i class="fas fa-arrow-up"></i>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                            <div class="d-flex flex-column justify-content-center">
                                                                                <span class="badge badge-sm {{ $transaction->type === 'credit' ? 'badge-credit' : 'badge-debit' }}">
                                                                                    {{ ucfirst($transaction->type) }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <p class="text-sm font-weight-bold mb-0">₹ {{ number_format($transaction->amount, 2) }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="text-sm mb-0">{{ $transaction->description }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <span class="text-secondary text-xs font-weight-bold">{{ $transaction->created_at->format('d M Y, h:i A') }}</span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-center mt-3">
                                                    <button wire:click="setActiveTab('transactions')" class="btn btn-sm btn-outline-primary">View All Transactions</button>
                                                </div>
                                            @else
                                                <div class="text-center py-4">
                                                    <i class="fas fa-exchange-alt text-muted fa-3x mb-3"></i>
                                                    <p>No transactions found for this user.</p>
                                                    <button wire:click="toggleTransactionForm" class="btn btn-sm btn-primary">Create First Transaction</button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Transactions Tab -->
                        <div class="tab-pane fade {{ $activeTab === 'transactions' ? 'show active' : '' }}">
                            <div class="card shadow-sm mb-4">
                                <div class="card-header pb-0">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="fas fa-search text-muted"></i>
                                                </span>
                                                <input wire:model.live.debounce.300ms="search" type="text"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Search description, reference or UTR...">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <select wire:model.live="transactionsPerPage" class="form-select">
                                                <option value="10">10 per page</option>
                                                <option value="25">25 per page</option>
                                                <option value="50">50 per page</option>
                                                <option value="100">100 per page</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <button wire:click="$refresh" class="btn btn-sm btn-outline-primary w-100">
                                                <i class="fas fa-sync-alt me-2"></i>Refresh
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body px-0 pt-0 pb-2">
                                    @if($transactions->count() > 0)
                                        <div class="table-responsive p-0">
                                            <table class="table align-items-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th wire:click="sortBy('created_at')" class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                                            Date
                                                            @if($sortField === 'created_at')
                                                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                            @endif
                                                        </th>
                                                        <th wire:click="sortBy('type')" class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                                            Type
                                                            @if($sortField === 'type')
                                                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                            @endif
                                                        </th>
                                                        <th wire:click="sortBy('amount')" class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer ps-2">
                                                            Amount
                                                            @if($sortField === 'amount')
                                                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                            @endif
                                                        </th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Description</th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Reference/UTR</th>
                                                        <th wire:click="sortBy('status')" class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 cursor-pointer">
                                                            Status
                                                            @if($sortField === 'status')
                                                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                            @endif
                                                        </th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Balances</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($transactions as $transaction)
                                                        <tr class="transaction-item">
                                                            <td>
                                                                <p class="text-xs text-dark mb-0 ps-3">{{ $transaction->created_at->format('d M Y') }}</p>
                                                                <p class="text-xs text-secondary mb-0 ps-3">{{ $transaction->created_at->format('h:i A') }}</p>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex px-2 py-1">
                                                                    @if($transaction->type === 'credit')
                                                                        <span class="badge badge-sm badge-credit px-3 py-2">Credit</span>
                                                                    @else
                                                                        <span class="badge badge-sm badge-debit px-3 py-2">Debit</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p class="text-sm font-weight-bold mb-0">₹ {{ number_format($transaction->amount, 2) }}</p>
                                                            </td>
                                                            <td>
                                                                <p class="text-sm mb-0">{{ $transaction->description }}</p>
                                                                @if($transaction->remark)
                                                                    <p class="text-xs text-secondary mb-0">{{ $transaction->remark }}</p>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <p class="text-xs font-weight-bold mb-0">{{ $transaction->reference }}</p>
                                                                @if($transaction->utr)
                                                                    <p class="text-xs text-secondary mb-0">UTR: {{ $transaction->utr }}</p>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($transaction->status === 'completed')
                                                                    <span class="badge badge-sm bg-success">Completed</span>
                                                                @elseif($transaction->status === 'pending')
                                                                    <span class="badge badge-sm bg-warning">Pending</span>
                                                                @else
                                                                    <span class="badge badge-sm bg-danger">Failed</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="d-flex flex-column">
                                                                    <span class="text-xs text-muted">Opening: ₹ {{ number_format($transaction->opening_amount, 2) }}</span>
                                                                    <span class="text-xs text-muted">Closing: ₹ {{ number_format($transaction->closing_amount, 2) }}</span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            {{ $transactions->links() }}
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fas fa-exchange-alt text-muted fa-3x mb-3"></i>
                                            <h5>No Transactions Found</h5>
                                            <p class="text-muted">There are no transactions to display for this user.</p>
                                            <button wire:click="setActiveTab('wallet')" class="btn btn-sm btn-primary">Go to Wallet</button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Event listeners for browser events dispatched from Livewire component
            window.addEventListener('profile-updated', event => {
                // Additional UI updates if needed
                setTimeout(() => {
                    document.querySelector('.notification-alert').classList.add('d-none');
                }, 5000);
            });
            
            window.addEventListener('transaction-completed', event => {
                // Additional UI updates if needed
                setTimeout(() => {
                    document.querySelector('.notification-alert').classList.add('d-none');
                }, 5000);
            });
            
            window.addEventListener('password-updated', event => {
                // Additional UI updates if needed
                setTimeout(() => {
                    document.querySelector('.notification-alert').classList.add('d-none');
                }, 5000);
            });
        });
    </script>
    @endpush
</div>
