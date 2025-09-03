<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code'];
    public function users() { return $this->hasMany(User::class); }
    public function modules() { return $this->hasMany(Module::class); }
}