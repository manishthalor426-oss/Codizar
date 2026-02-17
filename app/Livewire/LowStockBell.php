<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\User;

class LowStockBell extends Component
{
    public $products = [];
    public $count = 0;
    public $open = false;
    public $onlineUsers = [];

    public function mount()
    {

         if (auth()->check()) {
        auth()->user()->update([
            'last_seen' => now(),
        ]);
    }
        $user = auth()->user();

        if ($user->hasRole('Super Admin')) {
            $this->loadOnlineUsers();
        } else {
            $this->loadLowStock();
        }
    }

    /** Business user ke liye */
    public function loadLowStock()
    {
        $businessId = auth()->user()->business_id;

        $this->products = Product::where('business_id', $businessId)
            ->whereColumn('quantity', '<=', 'alert_quantity')
            ->get();

        $this->count = $this->products->count();
    }

    /** Super Admin ke liye */
    public function loadOnlineUsers()
    {
        // Last 5 min me active users online maane
        $this->onlineUsers = User::where('last_seen', '>=', now()->subMinutes(5))->get();
        $this->count = $this->onlineUsers->count();
    }

    public function toggle()
    {
        $this->open = ! $this->open;
    }

    public function render()
    {
        return view('livewire.low-stock-bell');
    }
}
