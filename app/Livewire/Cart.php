<?php

namespace App\Livewire;

use Livewire\Component;

class Cart extends Component
{
    public $cartItems = [];

    public function mount()
    {
        // Example: fetch cart items from session or database
        $this->cartItems = session('cart', []); // default empty array if nothing in session
    }

    public function render()
    {
        return view('livewire.cart');
    }

    public function removeItem($index)
    {
        if(isset($this->cartItems[$index])){
            unset($this->cartItems[$index]);
            $this->cartItems = array_values($this->cartItems); // reindex array
            session(['cart' => $this->cartItems]); // update session
        }
    }
}
