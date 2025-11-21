<?php

namespace App\Models;

use App\WpSiteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WpSite extends Model
{
    use HasFactory;

    protected $fillable = [
        'domain',
        'server_ip',
        'server_user',
        'server_password',
        'server_port',
        'db_name',
        'db_user',
        'db_password',
        'status',
        'container_id',
    ];

    protected $appends = [
        'status_label'
    ];

    protected $casts = [
        'server_password' => 'encrypted',
        'db_password' => 'encrypted',
    ];

    public function getStatusLabelAttribute()
    {
        return WpSiteStatus::from($this->status)->name;
    }
}
