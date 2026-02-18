<?php
namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie ;

class CartMangement{
    //1. add item to cart
    static public function addItemToCart($product_id){
        $cart_items=self::getCartItemsFromCookie();
        $existing_item =null;
        //
        foreach($cart_items as $key =>$item){
            // checj if current added product is already added and avalible to cookie or not
            if($item['product_id']== $product_id) {
                 $existing_item =$key;
                 break;

            } //end if

        }//end foreach
        // if  $existing_item is in cookie which = previous key
        if( $existing_item !== null){
            $cart_items[ $existing_item]['quantity']++;
            $cart_items[$existing_item]['total_amount']=$cart_items[$existing_item]['quantity']*$cart_items[$existing_item]['unit_amount'];

        }else{
            // if the added item if ( $existing_item) not in  cookie   ==> = null


            //first fetch the product detailes from datsbase
            $product=Product::where('id',$product_id)->first(['id','name','price','images']);
            if($product){
                $cart_items[]=[
                    'product_id'=> $product_id,
                    'name'=> $product->name,
                    'image'=> $product->images[0],
                    'quantity'=> 1,
                    'unit_amount'=>$product->price,
                    'total_amount'=>$product->price

                ];

            }
        }
        self::addCartItemsToCookie($cart_items);
        return count($cart_items);


    }


//add item to cart with quantity

        static public function addItemToCartWithQuantity($product_id,$quantity=1){
        $cart_items=self::getCartItemsFromCookie();
        $existing_item =null;
        //
        foreach($cart_items as $key =>$item){
            // checj if current added product is already added and avalible to cookie or not
            if($item['product_id']== $product_id) {
                 $existing_item =$key;
                 break;

            } //end if

        }//end foreach
        // if  $existing_item is in cookie which = previous key
        if( $existing_item !== null){
            $cart_items[$existing_item]['quantity']=$quantity;
            $cart_items[$existing_item]['total_amount']=$cart_items[$existing_item]['quantity']*$cart_items[$existing_item]['unit_amount'];

        }else{
            // if the added item if ( $existing_item) not in  cookie   ==> = null


            //first fetch the product detailes from datsbase
            $product=Product::where('id',$product_id)->first(['id','name','price','images']);
            if($product){
                $cart_items[]=[
                    'product_id'=> $product_id,
                    'name'=> $product->name,
                    'image'=> $product->images[0],
                    'quantity'=> $quantity,
                    'unit_amount'=>$product->price,
                    'total_amount'=>$product->price*$quantity

                ];

            }
        }
        self::addCartItemsToCookie($cart_items);
        return count($cart_items);


    }




    // 2. remove item from cart

static public function removeCartItem($product_id){
    $cart_items=self::getCartItemsFromCookie();
    foreach($cart_items as $key=>$item){
        if($item['product_id']==$product_id){
            unset($cart_items[$key]);
        }

    }

    //add all updated item in the cookie
            self::addCartItemsToCookie($cart_items);
            return $cart_items;

}


    //3.add cart items to cookie
    static public function addCartItemsToCookie($cart_items){
            // json_encode ==> to encode array into json
            // expired time for this cookie = 60*24*30 ==>expire after 30 days

    Cookie::queue('cart_items',json_encode($cart_items),60*24*30);


    }
    //4. clear cart item from cookie

    static public function clearCartItems(){
        Cookie::queue(Cookie::forget('cart_items'));

    }
    //5.get all cart items from cookie

    static public function getCartItemsFromCookie(){
        //true value inside json decode  ==> decode json to assosoiative array
        $cart_items=json_decode(Cookie::get('cart_items'),true);
        if(!$cart_items){
            $cart_items=[];
        }
        return $cart_items;

    }




    // 6. incremnet item quantity
    static public function incrementQuantityToCartItem($product_id){
        $cart_items=self::getCartItemsFromCookie();
        foreach($cart_items as $key =>$item){
            if($item['product_id']==$product_id){
                $cart_items[$key]['quantity']++;
                // update total amount after increment
                $cart_items[$key]['total_amount']=$cart_items[$key]['quantity']*$cart_items[$key]['unit_amount'];
            }
        }
        //updated cart item to cookie
        self::addCartItemsToCookie($cart_items);
        return $cart_items;

    }




    //7. decrement item quantity

        static public function decrementQuantityToCartItem($product_id){
        $cart_items=self::getCartItemsFromCookie();
        foreach($cart_items as $key =>$item){
            if($item['product_id']==$product_id){
                if ($cart_items[$key]['quantity']>1){
                     $cart_items[$key]['quantity']--;
                $cart_items[$key]['total_amount']=$cart_items[$key]['quantity']*$cart_items[$key]['unit_amount'];
     }
        }
    }
        //updated cart item to cookie
        self::addCartItemsToCookie($cart_items);
        return $cart_items;
        }




    //8. calcolate grand total
    static public function calculateGrandTotal($items){
        return array_sum(array_column($items,'total_amount'));

}
}
