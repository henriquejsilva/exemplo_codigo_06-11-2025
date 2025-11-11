<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
    public function render()
    {
        return view('livewire.dashboard.dashboard', [
            'user' => Auth::user()]);
    }
}
