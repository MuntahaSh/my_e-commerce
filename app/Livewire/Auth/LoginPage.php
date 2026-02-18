<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('LoginPage- Login')]
class LoginPage extends Component
{
    public $email;
    public $password;

    public function login(){
        $this->validate([
            'email'=>'required|email|max:255|exists:users,email',
            'password'=>"required|min:6|max:255"
        ]);


        // Check if the user exists and the password matches

        if (!auth()->attempt(['email' => $this->email, 'password' => $this->password])){
            // sending flash masseage to login blade  : go to blade file and display the flash massege in case of wrong password
            session()->flash('error','Invalid credentialse');
            return ;
        }
        return redirect()->intended('/');
    }


    public function render()
    {
        return view('livewire.auth.login-page');
    }
}
