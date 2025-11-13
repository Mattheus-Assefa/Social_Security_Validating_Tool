<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;

class Tool extends Component
{
    #[Rule('required|regex:/^[1-9][0-9]{0,9}$/')]
    public $Social_Security_Number;

    #[Rule('required|date_format:Y-m-d|before_or_equal:today')]
    public $Birthday;

    protected function messages(){
        return [
            'Social_Security_Number.regex' => 'The Socialsecuritynumber is not allowed to have 0 as it\'s first number,
            furthermore it can only have 10 numbers.',
        ];
    }


    public function render()
    {
        return view('livewire.tool');
    }
}
