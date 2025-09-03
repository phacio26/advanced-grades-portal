<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'program_id',
        'year_of_study',
        'credits',
    ];

    /**
     * Get the users that are registered for the module.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get the program that owns the module.
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}