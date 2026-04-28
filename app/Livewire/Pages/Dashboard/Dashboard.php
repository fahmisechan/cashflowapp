<?php

namespace App\Livewire\Pages\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('livewire.layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.pages.dashboard.dashboard')->title('Dashboard');
    }
}