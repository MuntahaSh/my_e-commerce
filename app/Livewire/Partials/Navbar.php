<?php

namespace App\Livewire\Partials;

use App\Helpers\CartMangement;
use Livewire\Attributes\On;
use Livewire\Component;

class Navbar extends Component
{
    public $total_count=0;

    //get all item which stored in the cookie and appear as count in navbar
    public function amount(){
        $this->total_count=count(CartMangement::getCartItemsFromCookie());

    }
#[On('update-cart-count')]
    public function updateCartCount($total_count){
        $this->total_count=$total_count;

    }
    public function render()
    {
        return view('livewire.partials.navbar');
    }
}
