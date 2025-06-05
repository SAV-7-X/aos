<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Game;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Games extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';
    
    // Search and filter variables
    public $search = '';
    public $statusFilter = '';
    public $perPage = 10;
    public $sortField = 'order_number';
    public $sortDirection = 'asc';
    
    // Form variables
    public $gameId = null;
    public $name;
    public $status = 'inactive';
    public $orderNumber = 0;
    
    // UI state variables
    public $showDeleteModal = false;
    public $showEditModal = false;
    public $showCreateModal = false;
    public $confirmationPhrase = '';
    public $requiredPhrase = 'DELETE';
    public $gameName = '';
    
    // Validation rules
    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required|in:active,inactive',
        'orderNumber' => 'required|integer|min:0',
    ];
    
    public function mount()
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingStatusFilter()
    {
        $this->resetPage();
    }
    
    public function updatingPerPage()
    {
        $this->resetPage();
    }
    
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        
        $this->sortField = $field;
    }
    
    public function openCreateModal()
    {
        $this->resetValidation();
        $this->resetForm();
        $this->showCreateModal = true;
    }
    
    public function openEditModal($id)
    {
        $this->resetValidation();
        $this->resetForm();
        
        $game = Game::find($id);
        if ($game) {
            $this->gameId = $game->id;
            $this->name = $game->name;
            $this->status = $game->status;
            $this->orderNumber = $game->order_number;
            $this->showEditModal = true;
        }
    }
    
    public function createGame()
    {
        $this->validate();
        
        Game::create([
            'name' => $this->name,
            'status' => $this->status,
            'order_number' => $this->orderNumber,
        ]);
        
        $this->resetForm();
        $this->showCreateModal = false;
        $this->dispatch('notify', message: 'Game created successfully', type: 'success');
    }
    
    public function updateGame()
    {
        $this->validate();
        
        $game = Game::find($this->gameId);
        if ($game) {
            $game->update([
                'name' => $this->name,
                'status' => $this->status,
                'order_number' => $this->orderNumber,
            ]);
            
            $this->resetForm();
            $this->showEditModal = false;
            $this->dispatch('notify', message: 'Game updated successfully', type: 'success');
        }
    }
    
    public function confirmGameDeletion($id)
    {
        $game = Game::find($id);
        if ($game) {
            $this->gameId = $game->id;
            $this->gameName = $game->name;
            $this->confirmationPhrase = '';
            $this->showDeleteModal = true;
        }
    }
    
    public function deleteGame()
    {
        if ($this->confirmationPhrase !== $this->requiredPhrase) {
            $this->addError('confirmationPhrase', 'Please type DELETE to confirm');
            return;
        }
        
        $game = Game::find($this->gameId);
        if ($game) {
            $gameName = $game->name;
            $game->delete();
            
            $this->resetDeleteModal();
            $this->dispatch('notify', message: "Game '$gameName' has been deleted", type: 'success');
        }
    }
    
    public function cancelDelete()
    {
        $this->resetDeleteModal();
    }
    
    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->resetValidation();
    }
    
    private function resetDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->gameId = null;
        $this->gameName = '';
        $this->confirmationPhrase = '';
        $this->resetErrorBag('confirmationPhrase');
    }
    
    private function resetForm()
    {
        $this->gameId = null;
        $this->name = '';
        $this->status = 'inactive';
        $this->orderNumber = 0;
    }
    
    public function render()
    {
        return view('livewire.games', [
            'games' => Game::when($this->search, function($query) {
                    $query->where('name', 'like', '%' . $this->search . '%');
                })
                ->when($this->statusFilter, function($query) {
                    $query->where('status', $this->statusFilter);
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'totalGames' => Game::count(),
        ]);
    }
}
