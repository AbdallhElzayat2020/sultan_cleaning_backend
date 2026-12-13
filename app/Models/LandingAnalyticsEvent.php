<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingAnalyticsEvent extends Model
{
    public const TYPE_PAGE_VIEW = 'page_view';
    public const TYPE_WHATSAPP_CLICK = 'whatsapp_click';
    public const TYPE_CALL_CLICK = 'call_click';
    public const TYPE_FORM_SUBMIT = 'form_submit';

    protected $fillable = [
        'visitor_id',
        'session_id',
        'event_type',
        'source',
        'medium',
        'campaign',
        'content',
        'term',
        'page_path',
        'button_position',
        'referrer',
        'device_type',
        'user_agent',
        'ip_hash',
    ];
}
