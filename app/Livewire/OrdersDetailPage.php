<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;

use Illuminate\Support\Facades\Auth ;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('OrdersDetailPage-OrdersDetail')]
class OrdersDetailPage extends Component
{
    public $order_id;
    public function mount($order_id)
{
    //get the order id and put in the order_id public propertiy
    Order::where('id', $order_id)
        ->where('user_id', Auth::id())
        ->firstOrFail(); // 404 if not owned

    $this->order_id = $order_id;
}
    public function render()
    {
        //fetch (    ->get()    )all order detailes like order item , address  with product  (    with('product)    ) relation
        $order_items =OrderItem::with('product')->where('order_id',$this->order_id)->get();
        // fetch the address
        $address=Address::where('order_id',$this->order_id)->first();
        //fetch the order
        $order=Order::where('id',$this->order_id)->first();
        return view('livewire.orders-detail-page',[
            'order_items'=> $order_items,
            'address'=>$address,
            'order'=>$order,


        ]);
    }
}
