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
  # This is PurchaseReturn Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $table = "tbl_purchase_return";
    public $timestamps = false;
    protected $guarded = ["id"];
}
