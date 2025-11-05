<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RulesModel extends Model
{
    use HasFactory;

    protected $table = 'setting_rule';
    protected $primaryKey = 'id_set_rule';
    protected $keyType = 'string';

    protected $fillable = [
        'id_set_rule',
        'min_support',
        'min_confidence',
        'created_at',
        'updated_at'
    ];


    public function client()
    {
        return $this->belongsTo(ClientModel::class, 'id_client_set_rule', 'id_client');
    }
}
