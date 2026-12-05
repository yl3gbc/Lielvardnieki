<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class PhotoGallery extends Model {
    protected $fillable=['title','slug','description','cover_s3_key','event_date','is_published','sort_order','created_by'];
    protected function casts(): array { return ['event_date'=>'date','is_published'=>'boolean']; }
    public function items() { return $this->hasMany(PhotoGalleryItem::class,'gallery_id')->orderBy('sort_order')->orderBy('id'); }
}
