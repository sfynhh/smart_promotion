<?php

namespace App\Models;
use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientModel extends Model
{
    use HasFactory;
    protected $table = 'client';
    protected $fillable = [
        'id_client',
        'full_name_client',
        'email',
        'phone',
        'status_client'
    ];
    protected $primaryKey = 'id_client';

    protected $keyType = 'string';

   public function user()
    {
        return $this->hasOne(User::class, 'id_client_fk', 'id_client');
    }

    public function setting_rule()
    {
        return $this->hasOne(RulesModel::class, 'id_client_set_rule', 'id_client');
    }

    
}
