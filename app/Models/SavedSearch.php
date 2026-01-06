<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Customer;
class SavedSearch extends Model
{
   protected $fillable = [
        'user_id',
        'name',
        'filters',
    ];
	 public function relatedUser()
    {
        // Dynamically resolve the user type
        if (auth()->guard('customer')->check()) {
            return $this->belongsTo(Customer::class, 'user_id');
        }

        return $this->belongsTo(User::class, 'user_id');
    }
}
