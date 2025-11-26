<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DTLandingBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'package_id',
        'name',
        'email',
        'phone',
        'booking_date',
        'booking_date_end',
        'time_start',
        'payment',
        'payment_method',
        'payment_invoice',
        'name_fg',
        'name_opt',
        'is_read',
        'process',
        'link',
        'status',
        'additional_requests',
        'amount',
        'amount_image',
        'deleted',
    ];

    /**
     * Get the category that owns the DTLandingBooking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(DTCategory::class, 'category_id', 'id');
    }

    /**
     * Get the package that owns the DTLandingBooking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(DTLandingPackage::class, 'package_id', 'id');
    }

    /**
     * Get the time that owns the DTLandingBooking
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function time(): BelongsTo
    {
        return $this->belongsTo(DTLandingTime::class, 'time_start', 'id');
    }
}
