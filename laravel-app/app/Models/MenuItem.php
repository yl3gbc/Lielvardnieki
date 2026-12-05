<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MenuItem extends Model
{
    protected $connection = 'duckdb';
    protected $table = 'menu_items';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];
    public function children() { return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('sort_order'); }
}
