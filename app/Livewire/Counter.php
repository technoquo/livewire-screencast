<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $counter = 2;

    public function increment($by)
    {
        $this->counter = $this->counter + $by;
    }

    public function decrement($by)
    {
        $this->counter = $this->counter - $by;
    }
    public function render()
    {
        return view('livewire.counter');
    }
}
