<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.livewire-layout')]
class DashboardAnalytics extends Component
{
    public function render()
    {
        return view('livewire.dashboard-analytics');
    }
}
