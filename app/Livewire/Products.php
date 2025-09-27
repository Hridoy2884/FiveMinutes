<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;

class Products extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $products = Product::where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('description', 'like', '%'.$this->search.'%')
                            ->paginate(12);

        return view('livewire.products', [
            'products' => $products
        ]);
    }

    public function productImage($product)
    {
        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            return asset('storage/' . $product->image);
        }
        return asset('images/default-product.png');
    }
}