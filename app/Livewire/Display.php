<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Display extends Component
{
    public $columns;
    public $rows;

    public function mount()
    {
        // get all column names from the users table
        $this->columns = ['Social_Security_Number', 'Birthday', 'Timestamp', 'Validation'];
        $this->rows = DB::table('s_v_n_r_s')
        ->select($this->columns)
        ->orderByDesc('id')
        ->get();
    }


    public function render()
    {
        return view('livewire.display');
    }
}
