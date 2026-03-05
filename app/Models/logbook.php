<?php

namespace App\Models;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class logbook extends Model
{
    //
    protected $table = 'tbl_logbook';

    protected $fillable = [
        'user_id',
        'tanggal',
        'kegiatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
