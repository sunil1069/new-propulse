<?php
// app/Models/UserEmergencyContact.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;

class CustomerEmergencyContact extends Model
{
   protected $fillable = [
        'customer_id',
        'name',
        'relationship',
        'email',
        'phone',
        'preferred_language',
        'emergancy_country_code'
    ];


}
