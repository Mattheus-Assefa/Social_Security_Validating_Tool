<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SVNR extends Model
{
    use HasFactory;

    protected $fillable = ['Social_Security_Number', 'Birthday', 'Validation', 'timestamp'];
}
