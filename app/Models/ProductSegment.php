<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ProductSegment extends Model {
    protected $fillable=['subcategory_id','name','slug','description','position','active'];
    protected function casts(): array { return ['position'=>'integer','active'=>'boolean']; }
    public function subcategory(): BelongsTo { return $this->belongsTo(Subcategory::class); }
    public function products(): HasMany { return $this->hasMany(Product::class,'segment_id'); }
}
