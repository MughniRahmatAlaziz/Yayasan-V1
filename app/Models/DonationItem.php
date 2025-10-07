<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationItem extends Model
{
    use HasFactory;

    protected $fillable = ['program_id', 'donation_id', 'name', 'amount', 'status'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
