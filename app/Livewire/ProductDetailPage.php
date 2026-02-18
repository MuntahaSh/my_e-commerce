<?php

namespace App\Livewire;

use App\Helpers\CartMangement;
use App\Livewire\Partials\Navbar;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('ProductDetailPage-ProductDetail')]
class ProductDetailPage extends Component
{

        // this function is run when this page was loading and get the slug from url as we identify that the route in web.php has==>   product/{slug}
        public $slug;

        public $quantity =1;

        public function increaseQuantity(){
            $this->quantity++;
        }

        public function decreaseQuantity(){
            if($this->quantity >1){
                $this->quantity--;
            }
        }

        public function addToCart($product_id){
        $total_count= CartMangement::addItemToCartWithQuantity($product_id,$this->quantity);
        if($this->quantity>1){

        }

       //send event from this product class to navbar componant ==> this the count in the cart navbar button
        $this->dispatch('update-cart-count',total_count:$total_count)->to(Navbar::class)  ;

        // this for succefuull adding product to cart
        LivewireAlert::title('Success')
        ->text('Product added to cart successfully!')
        ->success()
        ->timer(3000) // Dismisses after 3 seconds
        ->toast()
        ->position('bottom-end')
        ->show();

}

        public function mount($slug){
            $this->slug=$slug;

        }
    public function render()
    {

        return view('livewire.product-detail-page',[
            'product'=>Product::where('slug',$this->slug)->firstOrFail(),  // to fetch the product which slug in database the same with the slug on the url
        ]);
    }
}
