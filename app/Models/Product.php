<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

       protected $fillable = ['name','price','description'];



       public function category() {
        return $this->belongsTo(Category::class);
        }

       

        public function comments()
        {
            return $this->hasMany(Comment::class);
        }

        public function product() {
            return $this->belongsToMany(Product::class);
        }


}
