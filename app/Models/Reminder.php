<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
       protected $fillable = [
                'appointment_id',
                'reminder_type',
                'reminder_at',
                'message',
                'status',
                'sent_at',
        ];

        public function appointment(){
            return $this->belongsTo(Appointment::class);
        }

    // Automatically convert reminder date fields into Carbon date objects
   // for easy date formatting and date-time calculations.
    protected function casts(): array
    {
        return [
            'reminder_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }
}
