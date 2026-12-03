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
  # This is Mstages model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Mstages extends Model
{
    protected $table = "tbl_manufactures_stages";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id','productionstage_id','manufacture_id','stage_check','stage_month','stage_day','stage_hours','stage_minute','del_status'
    ];
}
