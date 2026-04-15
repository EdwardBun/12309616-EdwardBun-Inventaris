<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_name',
        'notes',
        'lending_date',
        'return_date',
        'created_by',
        'returned_by',
        'signature',
    ];

    public function details()
    {
        return $this->hasMany(LendingDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
