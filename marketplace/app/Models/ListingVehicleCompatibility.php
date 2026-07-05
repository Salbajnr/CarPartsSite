<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListingVehicleCompatibility extends Model
{
    protected $table = 'listing_vehicle_compatibility';

    protected $fillable = ['listing_id', 'make_id', 'model_id', 'year_from', 'year_to'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function make(): BelongsTo
    {
        return $this->belongsTo(VehicleMake::class, 'make_id');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class, 'model_id');
    }
}
