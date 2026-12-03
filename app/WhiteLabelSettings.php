<?php
/*
##############################################################################
# ZeeProduction - Production and Manufacture Management
##############################################################################
# AUTHOR:        Zee Soft
##############################################################################
# EMAIL:        info@zeesoft.co
##############################################################################
# COPYRIGHT:        RESERVED BY Zee Soft
##############################################################################
# WEBSITE:        https://www.zeesoft.co
##############################################################################
# This is WhiteLabelSettings Model
##############################################################################
 */

namespace App;

use Illuminate\Database\Eloquent\Model;

class WhiteLabelSettings extends Model
{
    protected $table = "tbl_white_label_settings";

    public $timestamps = false;

    protected $guarded = ["id"];
}

