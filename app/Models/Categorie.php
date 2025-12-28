<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categorie extends Model {
    use HasFactory;
    protected $fillable = [
        'uuid',
        'name',
        'fullname',
        'icon',
        'user_id',
        'status'
    ];

    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    public function catimages() {
        return $this->hasMany(Catimage::class, 'category_id')->orderByRaw("
            CASE 
                WHEN postAddedDate < CURDATE() THEN 1 
                ELSE 0 
            END ASC
        ")
        ->orderBy('postAddedDate', 'asc');
    }

}
