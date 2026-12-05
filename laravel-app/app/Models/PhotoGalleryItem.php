<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class PhotoGalleryItem extends Model {
    protected $fillable=['gallery_id','s3_key','title','alt_text','description','is_cover','sort_order'];
    protected function casts(): array { return ['is_cover'=>'boolean']; }
    public function gallery() { return $this->belongsTo(PhotoGallery::class,'gallery_id'); }
}
