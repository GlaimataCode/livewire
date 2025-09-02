<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class UsersList extends Component
{
    use WithPagination;

    public $title = 'Users List';

    public $query ='';

    #[On('user-created')]

  public function updatedQuery()
    {
        $this->resetPage(); // Reset to the first page of pagination on new search
    }
    public function search()
    {
        // This method can be used to handle search logic if needed
        $this->resetPage(); // Reset to the first page of pagination on new search
    }


     public function placeholder()
    {
        return view('livewire.placeholders.skeleton');
    }

    #[Computed()]
    public function users(){
        return User::latest()
            ->where('name', 'like', "%{$this->query}%")
            ->paginate(5);
    }
}
