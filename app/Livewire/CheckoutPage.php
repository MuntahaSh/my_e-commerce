<?php

namespace App\Livewire;

use App\Helpers\CartMangement;
use App\Mail\OrderPlaced;
use App\Models\Address;
use App\Models\User;

use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Stripe;

#[Title('Checkout Page-checkout')]
class CheckoutPage extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method;

    // if cart is empty there is no checkout button in the cart image so you can not go to /checkout page
    //so lets do it  ==> i need when user want to visit checkout page by write this  ( /checkout )  you direct go to (/product)
    public function mount()
    {
        $cart_items = CartMangement::getCartItemsFromCookie();
        if (count($cart_items) == 0) {
            return redirect('/products');
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'phone' => 'required|max:10',
            'street_address' => 'required|max:255',
            'city' => 'required|max:255',
            'state' => 'required|max:255',
            'zip_code' => 'required|max:255',
            'payment_method' => 'required'
        ]);
        //get all cartitemn frm key
        $cart_items = CartMangement::getCartItemsFromCookie();
        $line_items = [];
        foreach ($cart_items as $item) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'ils',
                    'unit_amount' => $item['unit_amount'] * 100,
                    //why 100? because stripe works with the smallest currency unit
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                ],
                'quantity' => $item['quantity'],
            ];
        }
        // create an instance for order model
        $order = new Order();
        // assign current user loged to this order by user function
        // all order column will be set
        $order->user_id = auth()->user()->id;
        $order->grand_total = CartMangement::calculateGrandTotal($cart_items);
        $order->payment_method = $this->payment_method;
        $order->payment_status = 'pending';
        $order->status = 'new';
        $order->currency = 'ils';
        $order->shipping_amount = 0;
        $order->shipping_method = 'none';
        $order->notes = 'Order placed by ' . auth()->user()->name;


        // also all address column will be set
        $address = new Address();
        $address->first_name = $this->first_name;
        $address->last_name = $this->last_name;
        $address->phone = $this->phone;
        $address->street_address = $this->street_address;
        $address->city = $this->city;
        $address->state = $this->state;
        $address->zip_code = $this->zip_code;

        // redairect varible by defult empty
        $redirect_url = '';

        if ($this->payment_method == 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            //USE stripe checkout method
            $sessionCheckout = Session::create([
                'payment_method_types' => ['card'],
                'customer_email' => auth()->user()->email,
                'line_items' => $line_items,
                'mode' => 'payment',
                'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cancel'),
            ]);
            $redirect_url = $sessionCheckout->url;
        } else { // when cod  cash on delivery
            $redirect_url = route('success');
        }
        //  save the order to access then to order_id
        $order->save();
        // give the current order_id the same with address model
        $address->order_id = $order->id;
        $address->save();

        $orderItems = [];
        foreach ($cart_items as $item) {
            $orderItems[] = [
                'product_id'   => $item['product_id'],
                'quantity'     => $item['quantity'],
                'unite_amount' => $item['unit_amount'], // match the DB column
                'total_amount' => $item['unit_amount'] * $item['quantity'],
            ];
        }

        $order->items()->createMany($orderItems);
        CartMangement::clearCartItems();


        // after order placed and clear the cart item then send Mail
        // acsess the current loged in user  {request()->user()}
        Mail::to(request()->user())->send(new OrderPlaced($order));

        return redirect($redirect_url);
    }


    public function render()
    {
        //get total cart item and grand item when from previous pages when this page is renderd

        // this will fetch all item which is avaulable from the cart inside the cookie
        $cart_items = CartMangement::getCartItemsFromCookie();

        $grand_total = CartMangement::calculateGrandTotal($cart_items);
        //pass these data in the view checkout page
        return view('livewire.checkout-page', [
            'cart_items' => $cart_items,
            "grand_total" => $grand_total,
        ]);
    }
}
