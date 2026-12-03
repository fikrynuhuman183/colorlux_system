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
  # This is RMWaste Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class RMWaste extends Model
{
    protected $table = "tbl_wastes";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id','reference_no','responsible_person','added_by','date','total_loss','note','del_status'
    ];
}
