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
  # This is FPproductionstage Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FPproductionstage extends Model
{
    protected $table = "tbl_finished_products_productionstage";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id','productionstage_id','finish_product_id','stage_month','stage_day','stage_hours','stage_minute','del_status'
    ];
    
    /**
     * Get Finish Product Stages
     */
    public function getFinishProductStages($fproduct_id){
        $result = DB::select("SELECT * FROM tbl_finished_products_productionstage WHERE del_status='Live' AND finish_product_id='$fproduct_id'");
        return $result;
    }
}
