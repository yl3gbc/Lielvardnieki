<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class MediaFile extends Model {
    protected $fillable = ['disk','object_key','original_path','filename','mime_type','size_bytes','sha256','source','is_public'];
    protected function casts(): array { return ['size_bytes'=>'integer','is_public'=>'boolean']; }
    public function links(): HasMany { return $this->hasMany(MediaLink::class); }
}
