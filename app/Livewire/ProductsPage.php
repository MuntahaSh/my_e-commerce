<?php

namespace App\Livewire;

use App\Helpers\CartMangement;
use App\Livewire\Partials\Navbar;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('ProductsPage -Products')]
class ProductsPage extends Component
{

    use WithPagination;

    // these for filtering products
    #[Url]
    public $selected_categories=[];
    #[Url]
    public $selected_brands=[];

    #[Url]
    public $featured;

    #[Url]
    public $saled;

    #[Url]
    public $price_rang=300000;

    #[URL]
    public $sort='latest';

    //add product to cart method
    public function addToCart($product_id){
        $total_count= CartMangement::addItemToCart($product_id);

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
    public function render()
    {
        // fetch products from database

        $productQuery=Product::query()->where('is_active',1);


        // to make brand filter Logic
        if (!empty($this->selected_brands)){
            $productQuery->whereIn('brand_id',$this->selected_brands);

        }


        // to make category filter Logic
        if (!empty($this->selected_categories)){
            $productQuery->whereIn('category_id',$this->selected_categories);

        }

                // to make on featured product filter Logic
        if ($this->featured){
            $productQuery->where('is_featured',1);

        }

      // to make on on sale product filter Logic
        if ($this->saled){
            $productQuery->where('on_sale',1);

        }


        // to make  product filter by price rang Logic
        if ($this->price_rang){
            $productQuery->whereBetween('price',[0,$this->price_rang]);

        }


        //to make sorting
        if($this->sort=='latest'){
            $productQuery->latest();
        }

        if($this->sort=='price'){
            $productQuery->orderBy('price'); //order price column in desc order
        }





        return view('livewire.products-page',[
            'products'=>$productQuery->paginate(6),   // use livewire paginate need trait WithPagination
            'brands'=>Brand::where('is_active',1)->get(['id','name','slug']), // to put on featch and filter brands at blade  right side
            'categories'=>Category::where('is_active',1)->get(['id','name','slug']) //to put on featch and filter categories at blade right side

        ]);

    }
}
