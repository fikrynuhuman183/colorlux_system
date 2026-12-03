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
  # This is SaleDetail Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $table = 'tbl_sale_details';
    protected $primaryKey = 'id';
    public $timestamps = true;

    /**
     * Relation with Finished Product
     */
    public function product()
    {
        return $this->belongsTo('App\FinishedProduct', 'product_id');
    }
    /**
     * Relation with Sale
     */
    public function sale()
    {
        return $this->belongsTo('App\Sales', 'sale_id');
    }
}
