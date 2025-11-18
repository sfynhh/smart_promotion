<?php

namespace App\Models;

use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\WhereLikeTrait;

class DataSetModel extends Model
{
    use HasFactory;
    use WhereLikeTrait;

    protected $table = 'master_data_set';
    protected $primaryKey = 'id_data_set';
    protected $keyType = 'string';
//  public $timestamps = true;

    protected $fillable = [
        'id_data_set',
        'no_sales',
        'value_data_set',
        'id_client_data_set',
        'created_at',
        'updated_at'
    ];

      public function process_data_set()
        {
            return $this->belongsTo(ProcessDataSetModel::class, 'id_group_set', 'id_process');
        }

}
