<?php

namespace App\Http\Livewire;

use App\Models\Category;
use Livewire\Component;

class CreateCategory extends Component
{
    public $title;
    public $description;

    protected $rules = [
        'title' => 'required|string',
        'description' => 'required'
    ];

    public function createCategory()
    {
        if(auth()->check()) {
            $this->validate();

            Category::create([
                'title' => $this->title,
                'description' => $this->description
            ]);

            $this->reset();

            return redirect()->route('category.index');
        }
    }

    public function render()
    {
        return view('livewire.create-category');
    }
}
