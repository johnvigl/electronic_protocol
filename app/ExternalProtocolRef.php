<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ExternalProtocolRef extends Model
{
    protected $table = 'external_protocol_refs';

    protected $fillable = [
        'protocol_id',
        'source',
        'external_id',
    ];

    public function protocol()
    {
        return $this->belongsTo(Protocol::class);
    }
}
