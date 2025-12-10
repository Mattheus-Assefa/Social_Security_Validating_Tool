<?php

namespace App\Livewire;

use App\Models\SVNR;
use Illuminate\Support\Facades\Date;
use Livewire\Component;
use Livewire\Attributes\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Tool extends Component
{
    #[Rule('required|regex:/^[1-9]/|digits:10')]
    public $Social_Security_Number = '';

    #[Rule('required|date_format:Y-m-d|before_or_equal:today')]
    public $Birthday = '';

    private bool $is_valid = true;

    private string $valid = '';

    private $timestamp = '';

    public function Add_Social_Security_Number(){
        $this->validate();

        if($this->Social_Security_Number_vs_Birthday() == false){
            $this->is_valid = false;
        }

        if($this->Modulo_11_Procedure() == false){
            $this->is_valid = false;
        }

        $this->generate_qr_code();

        if($this->is_valid == true){
            $this->valid = 'valid';
        }
        else{
            $this->valid = 'invalid';
        }

        SVNR::create([
            'Social_Security_Number' => $this->Social_Security_Number,
            'Birthday' => $this->Birthday,
            'Validation' => $this->valid,
            'timestamp' => $this->timestamp
        ]);

        $this->reset(['Social_Security_Number', 'Birthday']);

        $this->Display_Validation();


    }

    private function generate_qr_code(){
        $valid_string = "";
        $this->timestamp = now()->format('H:i:s');

        if($this->is_valid == true){
            $valid_string = "successfull";
        }
        else{
            $valid_string = "unsuccessful";
        }

        // dd($this->Social_Security_Number);

        $qr_string =
                    "Social Security Number: "
                    . $this->Social_Security_Number
                    . "\n Birthday: "
                    . $this->Birthday
                    . "\n Validation Timestamp: "
                    . $this->timestamp
                    . "\n Validation Result: "
                    . strval($valid_string);

        $qrCode = QrCode::size(300)->generate($qr_string);

        session()->put('redirect_qr', $qrCode);

        $url = route(('qr.show'));

        $this->dispatch('open-new-tab', url: $url);
    }

    private function Modulo_11_Procedure(){
        $Social_Security_Number_Copy = $this->Social_Security_Number;

        $Answer = (int)$Social_Security_Number_Copy[3];

        // Modulo 11
        $Check_digit =
                    ((int)$Social_Security_Number_Copy[0] * 3 ) +
                    ((int)$Social_Security_Number_Copy[1] * 7 ) +
                    ((int)$Social_Security_Number_Copy[2] * 9 ) +
                    ((int)$Social_Security_Number_Copy[4] * 5 ) +
                    ((int)$Social_Security_Number_Copy[5] * 8 ) +
                    ((int)$Social_Security_Number_Copy[6] * 4 ) +
                    ((int)$Social_Security_Number_Copy[7] * 2 ) +
                    ((int)$Social_Security_Number_Copy[8] * 1 ) +
                    ((int)$Social_Security_Number_Copy[9] * 6 ) ;

        $Modulo_11 = $Check_digit % 11;

        if($Modulo_11 == $Answer){
            return true;
        }
        else{
            return false;
        }
    }

    private function Social_Security_Number_vs_Birthday(){
        $Birthday_Copy = str_replace("-", "", $this->Birthday);
        $Birthday_Copy = substr($Birthday_Copy, 2);

        $Social_Security_Number_Copy = $this->Social_Security_Number;
        $Birthday_Part = substr($Social_Security_Number_Copy, 4);

        $Day = $Birthday_Copy[4] . $Birthday_Copy[5];
        $Day2 = $Birthday_Part[0] . $Birthday_Part[1];

        $Month = $Birthday_Copy[2] . $Birthday_Copy[3];
        $Month2 = $Birthday_Part[2] . $Birthday_Part[3];

        $Year = $Birthday_Copy[0] . $Birthday_Copy[1];
        $Year2 = $Birthday_Part[4] . $Birthday_Part[5];

        if($Day != $Day2){
            return false;
        }
        elseif(($Month2 != $Month) && ($Month2 != "13") && ($Month2 != "14") && ($Month2 != "15")){
            return false;
        }
        elseif($Year != $Year2){
            return false;
        }
        else{
            return true;
        }
    }

    private function Display_Validation(){
        if($this->is_valid == true){
            request()->session()->flash('is_valid', 'Valid Social Security Number');
        }
        else{
            request()->session()->flash('invalid', 'Invalid Social Security Number');
        }
    }

    protected function messages(){
        return [
            'Social_Security_Number.regex' => 'The Socialsecuritynumber is not allowed to have 0 as it\'s first number.',
        ];
    }

    public function render()
    {
        return view('livewire.tool');
    }
}
