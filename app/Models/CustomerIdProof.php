<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PropertyType;
use Illuminate\Support\Str;

class CustomerIdProof extends Model
{
	protected $table = 'customer_id_proofs';
     protected $fillable = [
        'customer_id',
        'id_type',
        'front_image',
        'back_image',
        
    ];

	

}
