<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CustomerProfile extends Model {protected $fillable=['user_id','first_name','last_name','document','phone','state','city','address','address_extra','shipping_preference'];public function user():BelongsTo{return $this->belongsTo(User::class);}}
