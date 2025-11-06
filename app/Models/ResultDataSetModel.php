<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultDataSetModel extends Model
{
    use HasFactory;
    protected $table = 'result_data_set';
    protected $primaryKey = 'id_result_data_set';
    protected $keyType = 'string';

    protected $fillable = [
        'id_result_data_set',
        'antecedent',
        'consequent',
        'support',
        'confidence',
        'id_process_data_set_fk',
        'id_client_result',
        'status_result',
        'created_at',
        'updated_at'
    ];

    public function process_data_set()
    {
        return $this->belongsTo(ProcessDataSetModel::class, 'id_process_data_set_fk', 'id_process');
    }
}
