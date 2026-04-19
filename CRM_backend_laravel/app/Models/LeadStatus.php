<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadStatus extends Model
{
    protected $table = 'leads_status';
    protected $primaryKey = 'leadstatus_id';
    public $timestamps = false;

    protected $fillable = [
        'leadstatus_title',
        'leadstatus_position',
        'leadstatus_color',
        'leadstatus_system_default',
        'leadstatus_creatorid',
        'leadstatus_created',
        'leadstatus_updated',
    ];
}