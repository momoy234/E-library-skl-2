<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    //
    protected $table = 'authors';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name_author',
        'age',
        'alamat'
    ];

    public function books(){
        return $this->hasMany(Books::class, 'author_id', 'id');
    }
}
