<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;


class Customer extends Model implements AuthenticatableContract
{
use HasFactory, Authenticatable;


protected $fillable = ['name', 'email', 'phone', 'password', 'is_locked'];


protected $hidden = ['password'];


public function purchases()
{
return $this->hasMany(Purchase::class);
}
}