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
  # This is AdminSettings Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class AdminSettings extends Model
{
    protected $table = "tbl_admin_settings";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name_company_name', 'contact_person', 'phone', 'email', 'address', 'currency', 'time_zone', 'web_site', 'date_format', 'logo', 'address', 'user_name', 'password', 'status', 'approval_status'
    ];
}
