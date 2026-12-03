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
  # This is SaleReturn Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    protected $table = 'tbl_sale_return';
    public $timestamps = false;

    protected $guarded = ["id"];
}
