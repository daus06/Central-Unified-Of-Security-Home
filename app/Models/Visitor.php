<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    //
    protected $guarded = ['id'];
    
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (Visitor $visitor) {
            $visitor->token = \Illuminate\Support\Str::random(32);
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    /**
     * Get the access logs for the visitor.
     */
    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class);
    }

    /**
     * Get the host (resident) that this visitor belongs to.
     */
    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    /**
     * Get all the QR codes generated for this visitor (Check-In & Check-Out).
     */
    public function qrCodes()
    {
        return $this->hasMany(QrCode::class);
    }

    /**
     * Get the latest/primary QR code for legacy support.
     */
    public function qrCode()
    {
        return $this->hasOne(QrCode::class)->latestOfMany();
    }
}
