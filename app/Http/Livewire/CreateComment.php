<?php

namespace App\Http\Livewire;

use App\Models\Comment;
use App\Models\Contract;
use Livewire\Component;

class CreateComment extends Component
{
    public $description;
    public $contract;

    public function mount(Contract $contract)
    {
        $this->contract = $contract;
    }

    public function createComment($contract_id)
    {
        if (auth()->check()) {
            Comment::create([
                'user_id' => auth()->id(),
                'contract_id' => $contract_id,
                'description' => $this->description
            ]);

            session()->flash('success_message');
            return redirect()->route('contract.show', $this->contract);
        }
    }

    public function render()
    {
        return view('livewire.create-comment');
    }
}
