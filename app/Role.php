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
  # This is Role Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'tbl_roles';

    /**
     * Append extra field
     */
    protected $appends = array('menu_ids','activity_ids');

    /**
     * Get menu ids
     */
    public function getMenuIdsAttribute() {
        return RolePermission::where('role_id',$this->id)->pluck('menu_id')->toArray();
    }

    /**
     * Get menu ids
     */
    public function getActivityIdsAttribute() {
        return RolePermission::where('role_id',$this->id)->pluck('activity_id')->toArray();
    }
}
