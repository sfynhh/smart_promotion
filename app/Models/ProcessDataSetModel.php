<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessDataSetModel extends Model
{
    use HasFactory;

    protected $table = 'process_data_set';
    protected $primaryKey = 'id_process';
    protected $keyType = 'string';

    protected $fillable = [
        'id_process',
        'min_support_process',
        'min_confidence_process',
        'created_at',
        'updated_at'
    ];

     public function master_data_set()
    {
        return $this->hasMany(DataSetModel::class, 'id_group_set', 'id_process');
    }

    public function result_data_set()
    {
        return $this->hasMany(ResultDataSetModel::class, 'id_process_data_set_fk', 'id_process');
    }
}
