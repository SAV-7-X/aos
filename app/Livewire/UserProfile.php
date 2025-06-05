<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class UserProfile extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    // User properties
    public $userId = 2; // Default to user ID 2 as requested
    public $name;
    public $email;
    public $mobile_number;
    public $status;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    // Wallet properties
    public $wallet;
    public $balance;
    public $amount;
    public $transactionType;
    public $description;
    public $remark;

    // UI states
    public $activeTab = 'personal';
    public $transactionsPerPage = 10;
    public $showPasswordForm = false;
    public $showTransactionForm = false;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';

    // Flash messages
    public $successMessage = '';
    public $errorMessage = '';
    
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'mobile_number' => 'nullable|string|max:20',
        'status' => 'required|in:active,inactive,blocked',
    ];
    
    public function mount($id)
    {
        // dd($id);
        $this->userId = $id;
        $this->loadUserData();
    }
    
    private function loadUserData()
    {
        $user = User::findOrFail($this->userId);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->mobile_number = $user->mobile_number;
        $this->status = $user->status;
        
        // Get wallet information
        $this->wallet = Wallet::where('user_id', $this->userId)->first();
        if ($this->wallet) {
            $this->balance = $this->wallet->balance;
        }
    }
    
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        // Reset pagination when switching tabs
        if ($tab === 'transactions') {
            $this->resetPage();
        }
    }
    
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    
    public function updateProfile()
    {
        $validatedData = $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->userId)],
            'mobile_number' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,blocked',
        ]);
        
        $user = User::findOrFail($this->userId);
        $user->update($validatedData);
        
        $this->successMessage = 'Profile updated successfully!';
        $this->dispatch('notify' , message: $this->successMessage, type: 'success');
        $this->loadUserData(); // Reload user data to reflect changes
    }
    
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        $user = User::findOrFail($this->userId);
        
        // Check if current password matches
        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');
            return;
        }
        
        $user->update([
            'password' => Hash::make($this->new_password)
        ]);
        
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->showPasswordForm = false;
        $this->successMessage = 'Password updated successfully!';
        $this->dispatch('notify' , message: $this->successMessage, type: 'success');
    }
    
    public function togglePasswordForm()
    {
        $this->showPasswordForm = !$this->showPasswordForm;
        if (!$this->showPasswordForm) {
            $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        }
    }
    
    public function toggleTransactionForm()
    {
        $this->showTransactionForm = !$this->showTransactionForm;
        if (!$this->showTransactionForm) {
            $this->reset(['amount', 'description', 'remark', 'transactionType']);
        }
    }
    
    public function processTransaction()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1',
            'transactionType' => 'required|in:credit,debit',
            'description' => 'required|string|max:255',
            'remark' => 'nullable|string|max:255'
        ]);
        
        if (!$this->wallet) {
            $this->errorMessage = 'Wallet not found for this user!';
            return;
        }
        
        // Generate a unique reference number
        $reference = 'TXN-' . strtoupper(substr(md5(time() . rand()), 0, 8));
        $utr = 'UTR' . rand(100000, 999999);
        $openingAmount = $this->wallet->balance;
        
        if ($this->transactionType === 'debit' && $this->amount > $openingAmount) {
            $this->addError('amount', 'Insufficient balance for this transaction.');
            return;
        }
        
        // Calculate closing amount
        $closingAmount = $this->transactionType === 'credit' 
                        ? $openingAmount + $this->amount 
                        : $openingAmount - $this->amount;
        
        // Create transaction record
        Transaction::create([
            'wallet_id' => $this->wallet->id,
            'amount' => $this->amount,
            'type' => $this->transactionType,
            'description' => $this->description,
            'reference' => $reference,
            'utr' => $utr,
            'remark' => $this->remark,
            'opening_amount' => $openingAmount,
            'closing_amount' => $closingAmount,
            'status' => 'completed'
        ]);
        
        // Update wallet balance
        $this->wallet->update([
            'balance' => $closingAmount,
            'last_transaction' => now()
        ]);
        
        // Update local balance
        $this->balance = $closingAmount;
        
        // Reset form fields
        $this->reset(['amount', 'description', 'remark', 'transactionType']);
        $this->showTransactionForm = false;
        
        $this->successMessage = 'Transaction processed successfully!';
        $this->dispatch('notify' , message: $this->successMessage, type: 'success');
    }
    
    public function getTransactionsProperty()
    {
        if (!$this->wallet) {
            return collect();
        }
        
        return Transaction::where('wallet_id', $this->wallet->id)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                      ->orWhere('reference', 'like', '%' . $this->search . '%')
                      ->orWhere('utr', 'like', '%' . $this->search . '%')
                      ->orWhere('remark', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->transactionsPerPage);
    }
    
    public function clearMessages()
    {
        $this->successMessage = '';
        $this->errorMessage = '';
    }
    
    public function render()
    {
        return view('livewire.user-profile', [
            'userData' => User::find($this->userId),
            'transactions' => $this->getTransactionsProperty(),
        ]);
    }
}
