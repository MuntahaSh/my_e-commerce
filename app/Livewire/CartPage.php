<?php

namespace App\Livewire;

use App\Helpers\CartMangement;
use App\Livewire\Partials\Navbar;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Cart Page-cart')]
class CartPage extends Component
{
    public $cart_items = [];
    public $grand_total;
    public $quantity = 1;

    public function increaseQuantity($product_id)
    {
        $this->cart_items = CartMangement::incrementQuantityToCartItem($product_id);
        //after make increment update total amount
        $this->grand_total = CartMangement::calculateGrandTotal($this->cart_items);
    }

    public function decreaseQuantity($product_id)
    {
        $this->cart_items = CartMangement::decrementQuantityToCartItem($product_id);
        //after make increment update total amount
        $this->grand_total = CartMangement::calculateGrandTotal($this->cart_items);
    }
    public function mount()
    {

        // fetch aa cart item from cookie
        $this->cart_items = CartMangement::getCartItemsFromCookie();

        // culculate grand total by pass all cart items
        $this->grand_total = CartMangement::calculateGrandTotal($this->cart_items);
    }

    public function removeItem($product_id)
    {
        $this->cart_items = CartMangement::removeCartItem($product_id);
        // culculate grand total by pass all cart items
        $this->grand_total = CartMangement::calculateGrandTotal($this->cart_items);
        //send event from this product class to navbar componant ==> this the count in the cart navbar button
        $this->dispatch('update-cart-count', total_count: count($this->cart_items))->to(Navbar::class);
    }
    public function render()
    {
        return view('livewire.cart-page');
    }
}
