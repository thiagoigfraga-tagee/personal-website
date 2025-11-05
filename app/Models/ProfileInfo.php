<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileInfo extends Model
{
    protected $table = 'profile_info';

    protected $fillable = [
        'name',
        'title',
        'avatar',
        'about',
        'skills',
        'resume_file',
        'email',
        'linkedin_url',
        'github_url',
    ];

    protected $casts = [
        'skills' => 'array',
    ];

    /**
     * Obtém o perfil (singleton pattern - só deve existir 1 registro)
     * Usa cache para evitar queries desnecessárias
     */
    public static function get(): ?self
    {
        return cache()->remember('profile_info', now()->addDay(), function () {
            return static::first();
        });
    }

    /**
     * Limpa o cache do perfil ao salvar ou deletar
     */
    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('profile_info');
        });

        static::deleted(function () {
            cache()->forget('profile_info');
        });
    }
}
