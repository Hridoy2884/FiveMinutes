<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;

class Categories extends Component
{
    public $categories;

    public function mount()
    {
        $this->categories = Category::all(); // fetch all categories
    }

    public function render()
    {
        return view('livewire.categories'); // must match lowercase filename
    }
}
