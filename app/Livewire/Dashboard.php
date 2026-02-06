<?php

namespace App\Livewire;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $tasks = Task::all()->where('user_id', Auth::id())->sortBy('created_at');
        return view('livewire.dashboard', ['tasks' => $tasks]);
    }
}
