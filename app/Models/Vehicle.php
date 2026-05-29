<?php

namespace App\Models;

use App\Enums\TransportType;
use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('vehicle')]
#[Fillable(['name', 'capacity', 'type', 'line_id'])]
class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'type' => TransportType::class,
        ];
    }

    /**
     * @return BelongsTo<Line, Vehicle>
     */
    public function line(): BelongsTo
    {
        return $this->belongsTo(Line::class);
    }

    /**
     * @return HasOne<Driver>
     */
    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }
}
