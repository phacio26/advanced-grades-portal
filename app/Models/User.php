<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'surname',
        'student_id',
        'profile_photo_path',
        'gender',
        'date_of_birth',
        'program_id',
        'admission_year',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    // Add this method
    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('date', 'desc');
    }

    // =======================================================
    // ==         NEW HELPERS FOR FULL NAME DISPLAY         ==
    // =======================================================
    /**
     * Get the user's full name for display.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->surname}";
    }
    
    /**
     * Accessor to make Auth::user()->name work for the navbar.
     */
    public function getNameAttribute(): string
    {
        return $this->getFullNameAttribute();
    }
    // =======================================================
}