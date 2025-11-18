<?php 
namespace App\Traits;

trait WhereLikeTrait
{
    public function scopeWhereLike($query, $columns, $keyword)
    {
        return $query->where(function ($q) use ($columns, $keyword) {
            foreach ((array) $columns as $column) {
                $q->orWhere($column, 'like', "%{$keyword}%");
            }
        });
    }
}

?>