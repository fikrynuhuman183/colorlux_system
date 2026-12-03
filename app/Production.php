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
  # This is Production Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $table = "tbl_productions";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id','reference_no','production_stage','production_stage_text','start_date','completion_date','finished_product','quantity','rmcost_total','noninitem_total','total_cost','sale_price','note','added_by','file_paths','del_status'
    ];
}
