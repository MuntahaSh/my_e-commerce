<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Stripe\Checkout\Session ;
use Stripe\Stripe;

#[Title('SuccessPage - Success')]
class SuccessPage extends Component
{

// if there is a session_id in the request, use it convert the payment_status from pending to paid
// get the session_id from the url then assign it to this public property
#[Url]
public $session_id;

    public function render()
    {
        //get the latest order created for the current logged in user

        //    inside this render method  by using address() relation in order model
        $latest_order=Order::with('address')->where('user_id',auth()->user()->id)->latest()->first();
        if ($this->session_id) {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            // retrieve the session from stripe
            $session_info=Session::retrieve($this->session_id);
            // update the payment_status to paid
            if ($session_info->payment_status !='paid') {
                $latest_order->payment_status='failed';
                $latest_order->save();
                return redirect()->route('cancel');
            }else if ($session_info->payment_status =='paid') {
                $latest_order->payment_status='paid';
                $latest_order->save();
        }
        return view('livewire.success-page',[
        'order'=>$latest_order,
        ]);
    }
    }
}
