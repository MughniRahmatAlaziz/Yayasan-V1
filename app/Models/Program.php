<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fixed_amount',
        'title',
        'slug',
        'description',
        'thumbnail',
        'target_amount',
        'end_date',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function updates()
    {
        return $this->hasMany(ProgramUpdate::class)->latest(); // Ambil yang terbaru dulu
    }

    public function donationItems()
    {
        return $this->hasMany(DonationItem::class);
    }
}
