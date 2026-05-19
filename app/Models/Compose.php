<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sender_id', 'receiver_id', 'subject', 'message'])]
#[Table('tbl_compose')]


class Compose extends Model
{
    //

     public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }   
        public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}