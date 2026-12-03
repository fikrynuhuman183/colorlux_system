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
  # This is Company Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = "tbl_companies";
    public $timestamps = false;

    protected $guarded = ["id"];
}
