<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CrmNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'type', 'title', 'message', 'icon', 'color', 'read_at', 'data'
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'data'    => 'array',
    ];
}