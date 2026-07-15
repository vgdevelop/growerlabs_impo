<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Product extends Model {
    protected $fillable=['subcategory_id','segment_id','brand_id','name','model','slug','sku','description','slide_text','price','stock','position','image_path','active','featured','on_home','on_slides','source','external_id','source_url','source_synced_at'];
    protected function casts(): array { return ['price'=>'decimal:2','stock'=>'integer','position'=>'integer','active'=>'boolean','featured'=>'boolean','on_home'=>'boolean','on_slides'=>'boolean','source_synced_at'=>'datetime']; }
    public function subcategory(): BelongsTo { return $this->belongsTo(Subcategory::class); }
    public function segment(): BelongsTo { return $this->belongsTo(ProductSegment::class,'segment_id'); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function getDisplayNameAttribute(): string { return trim(($this->brand?->name ? $this->brand->name.' ' : '').($this->model ?: $this->name)); }
}
