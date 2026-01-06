<?php
// app/Models/UserEmergencyContact.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;

class UserEmergencyContact extends Model
{
    protected $fillable = [
        'user_id','name','relationship','email',
        'phone_country_code','phone_number','preferred_language',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
