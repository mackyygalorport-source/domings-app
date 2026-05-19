<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inbox extends Model
{
    //

    protected $table = 'inbox_compose';
    protected  $fillable = [
        'compose_id',
        'user_id',
        'type',
        'is_read',
        'is_important',
        'is_draft',
        'is_archived',
        'is_trash'
    ];

     public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function compose()
    {
        return $this->belongsTo(Compose::class, 'compose_id', 'id');
    }
}
