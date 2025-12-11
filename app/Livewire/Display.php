<?php

namespace App\Livewire;

use App\Models\SVNR;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Display extends Component
{
    public $columns;
    public $rows;

    public function mount()
    {
        // get all column names from the users table
        $this->columns = ['id', 'Social_Security_Number', 'Birthday', 'Timestamp', 'Validation'];
        $this->rows = DB::table('s_v_n_r_s')
        ->select($this->columns)
        ->orderByDesc('id')
        ->get();
    }

    public function create_qr_code($id){
        $row = SVNR::findOrFail($id);

        $qr_string =
                    "Social Security Number: "
                    . $row->Social_Security_Number
                    . "\n Birthday: "
                    . $row->Birthday
                    . "\n Validation Timestamp: "
                    . $row->timestamp
                    . "\n Validation Result: "
                    . $row->Validation;

        $qrCode = QrCode::size(300)->generate($qr_string);

        session()->put('redirect_qr', $qrCode);

        $url = route(('qr.show'));

        $this->dispatch('open-new-tab', url: $url);

    }


    public function render()
    {
        return view('livewire.display');
    }
}
