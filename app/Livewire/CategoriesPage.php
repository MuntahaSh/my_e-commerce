<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Category Page-category')]
class CategoriesPage extends Component
{
    public function render()
    {
        $categorys=Category::where('is_active',1)->get();
        return view('livewire.categories-page',[
            'categories'=>$categorys,
        ]);
    }
}
