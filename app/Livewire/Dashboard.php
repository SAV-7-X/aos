<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function mount()
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }
       $this->dispatch('notify', message: 'Welcome back Saviour', type: 'success');
    }
    
    public function render()
    {
        return view('livewire.dashboard' , ['pageName' => 'Dashboard'])
            ->layout('components.layouts.app');
    }
}
