<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Menu extends Model
{
    protected $connection = 'duckdb';
    protected $table = 'menus';
    protected $primaryKey = 'menu_key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];
    public function items() { return $this->hasMany(MenuItem::class, 'menu', 'menu_key')->orderBy('sort_order'); }
}
