<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    protected $table = 'reservations'; 

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'user_id', 
        'service_id', 
        'reservation_date', 
        'start_time', 
        'end_time', 
        'status',
        'guests_count',
        'party_type',
    ];
    
}
