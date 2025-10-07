<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_type',
        'is_anonymous',
        'user_id',
        'donation_item_id',
        'invoice_number',
        'program_id',
        'donator_name',
        'donator_email',
        'amount',
        'note',
        'status',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function donationItem()
    {
        return $this->belongsTo(DonationItem::class);
    }
}
