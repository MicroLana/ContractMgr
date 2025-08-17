<?php

namespace App\Http\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoriesIndex extends Component
{
    public function removeCategory($id)
    {
        Category::where('id', $id)->delete();
        session()->flash('success_message', 'Category successfully deleted.');
        return redirect()->route('category.index');
    }

    public function deactivateCategory($id)
    {
        $category = Category::where('id', $id)->first();
        $category->active = false;
        $category->save();
        session()->flash('success_message', 'Category successfully updated.');
        return redirect()->route('category.index');
    }

    public function activateCategory($id)
    {
        $category = Category::where('id', $id)->first();
        $category->active = true;
        $category->save();
        session()->flash('success_message', 'Category successfully updated.');
        return redirect()->route('category.index');
    }

    public function render()
    {
        return view('livewire.categories-index', [
            'categories' => Category::all()
        ]);
    }
}
