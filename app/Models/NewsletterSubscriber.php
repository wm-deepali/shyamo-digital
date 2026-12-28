<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'whatsapp_number', 'whatsapp_opt_in', 'ip_address', 'status'];

    protected $casts = ['status' => 'boolean', 'whatsapp_opt_in' => 'boolean'];

    // future automation ke liye
    public function scopeWhatsappReady($q)
    {
        return $q->where('status', 1)->where('whatsapp_opt_in', 1)->whereNotNull('whatsapp_number');
    }
}