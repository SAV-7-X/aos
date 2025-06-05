<div class="container-fluid py-4">
    @php
        $pageName = "Games Management";
    @endphp
    @push('scripts')
        <script>
            document.getElementById('pageName').innerText = 'Games Management';
            
            // Add notification listener
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('notify', (data) => {
                    const { message, type } = data;
                    
                    // Create notification
                    const notification = document.createElement('div');
                    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
                    notification.setAttribute('role', 'alert');
                    notification.style.zIndex = '9999';
                    notification.style.minWidth = '300px';
                    
                    // Create notification content
                    notification.innerHTML = `
                        <span class="alert-icon"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i></span>
                        <span class="alert-text">${message}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    
                    // Add to DOM
                    document.body.appendChild(notification);
                    
                    // Auto dismiss after 5 seconds
                    setTimeout(() => {
                        notification.classList.remove('show');
                        setTimeout(() => {
                            document.body.removeChild(notification);
                        }, 300);
                    }, 5000);
                });
            });
        </script>

    @endpush
    @push('styles')
        <style>
            /* Custom styles for the games management page */
            .cursor-pointer {
                cursor: pointer;
            }

            .table th {
                font-size: 0.65rem;
                letter-spacing: 0.5px;
            }

            .pagination-wrapper ul {
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                border-radius: 30px;
                overflow: hidden;
            }

            .pagination-wrapper .page-item.active .page-link {
                background: linear-gradient(310deg, #ff8c00 0%, #ff6a00 100%);
                border: none;
            }

            .pagination-wrapper .page-link {
                border: none;
                font-size: 0.875rem;
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                margin: 0 3px;
                border-radius: 50% !important;
            }

            .badge {
                text-transform: capitalize;
                font-weight: 600;
            }
            
            /* Modal Styles */
            .custom-modal {
                background-color: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(5px);
            }
            
            .custom-modal .modal-content {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }
            
            /* Delete Modal Styles */
            .delete-modal .modal-header {
                border-bottom: 1px solid #ff000033;
                background-color: #fff0f0;
                border-top-left-radius: 15px;
                border-top-right-radius: 15px;
            }
            
            .delete-modal .btn-danger {
                background-color: #dc3545;
                border-color: #dc3545;
            }
            
            .delete-modal .btn-danger:hover {
                background-color: #bb2d3b;
                border-color: #b02a37;
            }
            
            .delete-modal .btn-danger:disabled {
                background-color: #dc354580;
                border-color: #dc354580;
            }
            
            .delete-modal .warning-icon {
                font-size: 3rem;
                color: #dc3545;
                margin-bottom: 1rem;
            }
            
            .delete-phrase {
                font-weight: 700;
                color: #dc3545;
                user-select: none;
            }
            
            /* Create/Edit Modal Styles */
            .form-modal .modal-header {
                border-bottom: 1px solid #2152ff33;
                background-color: #f0f8ff;
                border-top-left-radius: 15px;
                border-top-right-radius: 15px;
            }
            
            .btn-primary {
                background-image: linear-gradient(310deg, #ff8c00 0%, #ff6a00 100%);
                border: none;
            }
            
            .btn-primary:hover {
                background-image: linear-gradient(310deg, #ff7b00 0%, #ec6200 100%);
                box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
            }
        </style>
    @endpush
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-md-3 col-sm-6 mb-3 mb-sm-0">
                            <h5 class="mb-0 text-dark">Games Overview</h5>
                            <p class="text-sm mb-0 text-muted">Manage all {{ $totalGames }} games</p>
                        </div>
                        <div class="col-md-9 col-sm-6">
                            <div class="d-flex justify-content-end">
                                <button wire:click="openCreateModal" class="btn btn-sm btn-success me-2">
                                    <i class="fas fa-plus me-2"></i>Add Game
                                </button>
                                <button class="btn btn-sm btn-info">
                                    <i class="fas fa-download me-2"></i>Export
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header p-3">
                    <div class="row g-3">
                        <!-- Search Input -->
                        <div class="col-lg-4 col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input wire:model.live.debounce.300ms="search" type="text"
                                    class="form-control border-start-0 ps-0"
                                    placeholder="Search game name...">
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <div class="col-lg-3 col-md-6">
                            <select wire:model.live="statusFilter" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <!-- Per Page Selector -->
                        <div class="col-lg-2 col-md-6">
                            <select wire:model.live="perPage" class="form-select">
                                <option value="10">10 per page</option>
                                <option value="25">25 per page</option>
                                <option value="50">50 per page</option>
                                <option value="100">100 per page</option>
                            </select>
                        </div>

                        <!-- Refresh Button -->
                        <div class="col-lg-3 col-md-6 d-flex justify-content-end align-items-center">
                            <button wire:click="$refresh" class="btn btn-sm btn-outline-primary px-3">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th wire:click="sortBy('id')"
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        ID
                                        @if($sortField === 'id')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('name')"
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        Name
                                        @if($sortField === 'name')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('order_number')"
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 cursor-pointer">
                                        Order
                                        @if($sortField === 'order_number')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('status')"
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        Status
                                        @if($sortField === 'status')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('views')"
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        Views
                                        @if($sortField === 'views')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('plays')"
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        Plays
                                        @if($sortField === 'plays')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th wire:click="sortBy('created_at')"
                                        class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 cursor-pointer">
                                        Created At
                                        @if($sortField === 'created_at')
                                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-xs opacity-5"></i>
                                        @endif
                                    </th>
                                    <th class="text-secondary opacity-7 text-uppercase text-xxs font-weight-bolder">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($games as $game)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0 ps-3">{{ $game->id }}</p>
                                        </td>
                                        <td>
                                            <div class="d-flex px-2 py-1">
<div>
                                                    <div class="avatar avatar-sm me-3 rounded-circle d-flex justify-content-center align-items-center"
                                                        style="background: #14005e;">
                                                        <span
                                                            class="text-white text-xs">{{ substr($game->name, 0, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ $game->name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs text-dark font-weight-bold mb-0 ps-2">{{ $game->order_number }}</p>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            @if($game->status === 'active')
                                                <span class="badge badge-sm bg-success">Active</span>
                                            @else
                                                <span class="badge badge-sm bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-secondary text-xs font-weight-bold">{{ number_format($game->views) }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-secondary text-xs font-weight-bold">{{ number_format($game->plays) }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span
                                                class="text-secondary text-xs font-weight-bold">{{ $game->created_at->format('d M Y') }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <!-- Edit Button -->
                                                <button wire:click="openEditModal({{ $game->id }})"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </button>
                                                <!-- Delete Button -->
                                                <button wire:click="confirmGameDeletion({{ $game->id }})"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-gamepad fa-3x text-secondary mb-3"></i>
                                                <h5 class="text-secondary">No games found</h5>
                                                <p class="text-xs text-muted">Try adjusting your search or filter to find
                                                    what you're looking for.</p>
                                                <button wire:click="openCreateModal" class="btn btn-sm btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Add Your First Game
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-4 py-3 d-flex align-items-center justify-content-between">
                        <div class="text-sm text-muted">
                            Showing <span class="font-weight-bold">{{ $games->firstItem() ?? 0 }}</span> to
                            <span class="font-weight-bold">{{ $games->lastItem() ?? 0 }}</span> of
                            <span class="font-weight-bold">{{ $games->total() }}</span> games
                        </div>

                        <div class="pagination-wrapper">
                            {{ $games->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Game Modal -->
    @if ($showCreateModal)
    <div class="modal custom-modal form-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary bg-opacity-10">
                    <h5 class="modal-title text-primary">
                        <i class="fas fa-plus-circle me-2"></i>
                        Add New Game
                    </h5>
                    <button wire:click="closeModals" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form wire:submit.prevent="createGame">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Game Name <span class="text-danger">*</span></label>
                            <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter game name">
                            @error('name') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select wire:model="status" class="form-select @error('status') is-invalid @enderror" id="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="orderNumber" class="form-label">Order Number <span class="text-danger">*</span></label>
                            <input wire:model="orderNumber" type="number" min="0" class="form-control @error('orderNumber') is-invalid @enderror" id="orderNumber" placeholder="Enter order number">
                            @error('orderNumber') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" wire:click="closeModals" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-times me-1"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Game Modal -->
    @if ($showEditModal)
    <div class="modal custom-modal form-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary bg-opacity-10">
                    <h5 class="modal-title text-primary">
                        <i class="fas fa-edit me-2"></i>
                        Edit Game
                    </h5>
                    <button wire:click="closeModals" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form wire:submit.prevent="updateGame">
                        <div class="form-group mb-3">
                            <label for="edit_name" class="form-label">Game Name <span class="text-danger">*</span></label>
                            <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" id="edit_name" placeholder="Enter game name">
                            @error('name') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select wire:model="status" class="form-select @error('status') is-invalid @enderror" id="edit_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="edit_orderNumber" class="form-label">Order Number <span class="text-danger">*</span></label>
                            <input wire:model="orderNumber" type="number" min="0" class="form-control @error('orderNumber') is-invalid @enderror" id="edit_orderNumber" placeholder="Enter order number">
                            @error('orderNumber') <div class="invalid-feedback">{{ $message ?? '' }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Views</label>
                                    <p class="form-control-static">{{ number_format($game->views ?? 0) }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Plays</label>
                                    <p class="form-control-static">{{ number_format($game->plays ?? 0) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" wire:click="closeModals" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-times me-1"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Game Confirmation Modal -->
    @if ($showDeleteModal)
    <div class="modal custom-modal delete-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger bg-opacity-10 border-danger border-opacity-10">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Delete Game
                    </h5>
                    <button wire:click="cancelDelete" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div class="warning-icon">
                        <i class="fas fa-exclamation-circle text-danger"></i>
                    </div>
                    <h4 class="mb-3">Are you absolutely sure?</h4>
                    <p class="mb-4">
                        You are about to delete game <strong>{{ $gameName }}</strong> (ID: {{ $gameId }}).
                        This action <span class="text-danger fw-bold">cannot be undone</span>.
                    </p>
                    <p class="mb-2">Please type <span class="delete-phrase">DELETE</span> to confirm:</p>
                    <div class="form-group">
                        <input 
                            wire:model.live="confirmationPhrase" 
                            type="text" 
                            class="form-control text-center @error('confirmationPhrase') is-invalid @enderror" 
                            placeholder="Type DELETE to confirm"
                        >
                        @error('confirmationPhrase')
                            <div class="invalid-feedback text-start">{{ $message ?? '' }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between border-0 pt-0">
                    <button wire:click="cancelDelete" type="button" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button 
                        wire:click="deleteGame" 
                        type="button" 
                        class="btn btn-danger" 
                        @if($confirmationPhrase !== $requiredPhrase) disabled @endif
                    >
                        <i class="fas fa-trash-alt me-1"></i> Permanently Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
