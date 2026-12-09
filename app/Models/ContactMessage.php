<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = ['handled_by', 'name', 'email', 'subject', 'message', 'status', 'ip_address', 'user_agent'];

    public function handler() { return $this->belongsTo(User::class, 'handled_by'); }
}
