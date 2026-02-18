<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Illuminate\Support\Str;

#[Title('ResetPasswordPage- ResetPassword')]
class ResetPasswordPage extends Component
{
   public $token;
   // i get the email from the url which sent in email mailtrap when i directed to reset view from mailtrap
   #[Url]
   public $email;
   public $password;
   public $password_confirmation;


   // get the token fromurl when the page first load becase i put  in werb.php /reset{token}
   // store the token from url to this varible token
   public function mount($token){
    $this->token=$token;
   }


   public function save(){
    $this->validate([
        'token'=>'required',
        'email'=>'required|email',
        'password'=>'required|min:6|confirmed'
    ]);

    $status=Password::reset([
        'email'=> $this->email,
        'password'=>$this->password,
        'password_confirmation'=>$this->password_confirmation,
        'token'=>$this->token,
    ],
    //create callback function
    function(User $user , string $password){
        $password=$this->password;
        $user->forceFill([
            'password'=>Hash::make($password)
        ])->setRememberToken(Str::random(60));
        $user->save();
        event(new PasswordReset($user));
    }
    );

    return $status===Password::PASSWORD_RESET?redirect('/login'):session()->flash('error','Somthing went wrong ');


   }
    public function render()
    {
        return view('livewire.auth.reset-password-page');
    }
}
