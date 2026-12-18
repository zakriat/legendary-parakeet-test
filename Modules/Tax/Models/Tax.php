<?php

namespace Modules\Tax\Models;

use App\Models\BaseModel;
use App\Trait\CommonQuery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tax extends BaseModel
{
    use HasFactory;
    use SoftDeletes;
    use CommonQuery;

    protected $table = 'taxes';

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Tax\database\factories\TaxFactory::new();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Active extra (exclusive) taxes that apply to services: no module set, or the services module.
     * The OR is grouped so status and tax_type apply to both cases.
     */
    public function scopeServiceExclusive($query)
    {
        return $query->where('status', 1)
            ->where('tax_type', 'exclusive')
            ->where(function ($q) {
                $q->whereNull('module_type')->orWhere('module_type', 'services');
            });
    }
    public function taxServices()
    {
        return $this->hasMany(TaxService::class, 'tax_id');
    }
}
