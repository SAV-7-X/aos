<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Visitor as VisitorModel;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class Visitor extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $statusFilter = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Variables for delete confirmation
    public $showDeleteModal = false;
    public $userIdBeingDeleted = null;
    public $userName = '';
    public $confirmationPhrase = '';
    public $requiredPhrase = 'DELETE';

    public function mount()
    {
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

    public function previewUser($userId)
    {
        return redirect()->route('user.profile', ['id' => $userId]);
    }

    public function confirmUserDeletion($userId)
    {
        $this->userIdBeingDeleted = $userId;
        $user = VisitorModel::find($userId);

        if ($user) {
            $this->userName = $user->name;
            $this->showDeleteModal = true;
            $this->confirmationPhrase = '';
        }
    }

    public function cancelDelete()
    {
        $this->resetDeleteModal();
    }

    public function deleteUser()
    {
        if ($this->confirmationPhrase !== $this->requiredPhrase) {
            $this->addError('confirmationPhrase', 'Please type DELETE to confirm');
            return;
        }

        $user = VisitorModel::find($this->userIdBeingDeleted);

        if ($user) {
            if ($user->id === Auth::id()) {
                $this->dispatch('notify', message: 'You cannot delete your own account', type: 'error');
                $this->resetDeleteModal();
                return;
            }

            $userName = $user->name;
            $user->delete();

            $this->resetDeleteModal();
            $this->dispatch('notify', message: "User {$userName} has been deleted successfully", type: 'success');
        }
    }

    private function resetDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->userIdBeingDeleted = null;
        $this->userName = '';
        $this->confirmationPhrase = '';
        $this->resetErrorBag('confirmationPhrase');
    }

    public function render()
    {
        return view('livewire.visitor', [
            'visitors' => VisitorModel::when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('company_name', 'like', '%' . $this->search . '%')
                          ->orWhere('ip_address', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->statusFilter, function($query) {
                    $query->where('status', $this->statusFilter);
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'totalVisitors' => VisitorModel::count(),
            'pageName' => 'Visitors Manager',
        ]);
    }
}
