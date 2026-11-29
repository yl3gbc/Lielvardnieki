<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class MediaLink extends Model {
    protected $fillable = ['media_file_id','target_type','target_id','usage','original_url','position'];
    public function file(): BelongsTo { return $this->belongsTo(MediaFile::class, 'media_file_id'); }
}
