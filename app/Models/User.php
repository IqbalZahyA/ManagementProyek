<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'username', 'email', 'avatar', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    // Kolom `name` dipecah jadi first / last name untuk halaman Profile
    public function getFirstNameAttribute(): string {
        return explode(' ', trim($this->name), 2)[0];
    }
    public function getLastNameAttribute(): string {
        return explode(' ', trim($this->name), 2)[1] ?? '';
    }
    public function getAvatarUrlAttribute(): ?string {
        return $this->avatar ? Storage::disk('public')->url($this->avatar) : null;
    }
}
