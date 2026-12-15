<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StripeWebhookLog extends Model
{
    protected $fillable = [
        'event_id', 'event_type', 'signature_valid', 'status', 'http_status',
        'booking_reference', 'payment_status', 'amount_total', 'currency',
        'message', 'payload',
    ];

    protected $casts = [
        'signature_valid' => 'boolean',
        'http_status' => 'integer',
        'amount_total' => 'integer',
        'payload' => 'array',
    ];
}
