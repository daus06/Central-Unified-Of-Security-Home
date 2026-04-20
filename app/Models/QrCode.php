<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the QR Code.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the visitor that this QR code is for.
     */
    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
}
