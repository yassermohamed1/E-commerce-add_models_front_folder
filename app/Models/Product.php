<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;


class Product extends Model
{
  use HasFactory;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = ['name', 'slug', 'description', 'compare_price', 'price', 'category_id', 'quantity', 'image', 'active'];
  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id', 'id')->withDefault();
  }
  public function scopeActive(Builder $query)
  {
    return $query->where('active', true);
  }
  public function tags()
  {
    return  $this->belongsToMany(
      Tags::class,
      'product_tag',
      'tags_id',
      'product_id',
      'id'


    );
  }
}
