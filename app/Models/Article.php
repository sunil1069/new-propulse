<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PropertyType;
class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'title', 'category', 'published_date', 'thumbnail', 'image', 'content', 'status'
    ];
	
	public function propertyType()
    {
        return $this->belongsTo(PropertyType::class, 'category');
    }
}
