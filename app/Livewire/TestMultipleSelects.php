<?php

namespace App\Livewire;

use Livewire\Component;

class TestMultipleSelects extends Component
{
    public $select1 = null;
    public $select2 = null;
    public $select3 = null;

    public function render()
    {
        return view('livewire.test-multiple-selects')->layout('layouts.app');
    }
}
