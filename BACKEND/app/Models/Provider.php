<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pest\Mutate\Mutators\Visibility\FunctionProtectedToPrivate;

class Provider extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status'
    ];
    public function activity(){
        return $this->hasMany(Activity::class, 'provider_id');
    }
}
