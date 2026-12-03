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
  # This is FPrmitem Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FPrmitem extends Model
{
    protected $table = "tbl_finished_products_rmaterials";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Get Finish Product Raw Material
     */

    public function getFinishProductRM($fproduct_id){
        $result = DB::select("SELECT * FROM tbl_finished_products_rmaterials WHERE del_status='Live' AND finish_product_id='$fproduct_id' ORDER BY id DESC");
        return $result;
    }

    /**
     * Relationship with Raw Material
     */
    public function rawMaterials()
    {
        return $this->belongsTo(RawMaterial::class, 'rmaterials_id');
    }

}
