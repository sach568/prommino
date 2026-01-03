<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'mobile_no',
        'country_id',
        'state_id',
        'role',
        'skills'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'skills' => 'array',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function skillList()
    {
        try {
            $skills = $this->skills;

            if (empty($skills)) {
                return collect();
            }

            if (is_string($skills)) {
                $skills = json_decode($skills, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    return collect();
                }
            }

            if (!is_array($skills) || empty($skills)) {
                return collect();
            }

            $skills = array_filter($skills, 'is_numeric');
            $skills = array_map('intval', $skills);

            return Skill::whereIn('id', $skills)->get();

        } catch (\Exception $e) {
            return collect();
        }
    }
}