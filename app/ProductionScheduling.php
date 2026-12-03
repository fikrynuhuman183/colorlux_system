<?php
/*
  ##############################################################################
  # ZeeProduction - Production and Manufacture Management
  ##############################################################################
  # AUTHOR:		Zee Soft
  ##############################################################################
  # EMAIL:		info@zeesoft.co
  ##############################################################################
  # COPYRIGHT:		RESERVED BY Zee Soft
  ##############################################################################
  # WEBSITE:		https://www.zeesoft.co
  ##############################################################################
  # This is ProductionScheduling Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionScheduling extends Model
{
    use HasFactory;

    protected $table = 'tbl_production_scheduling';

    /**
     * Relationship with Manufacture Stage
     */
    public function stage()
    {
        return $this->belongsTo('App\Mstages', 'production_stage_id');
    }
}
