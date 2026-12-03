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
  # This is CustomerDueReceive Model
  ##############################################################################
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class CustomerDueReceive extends Model
{
    protected $table = "tbl_customer_due_receives";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    public $timestamps = false;

    protected $guarded = ["id"];

    /**
     * Get Customer Name
     */
    public function customerName($value='')
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * Scope For Single Date
     */
    public function scopeSingleDate($query, $date)
    {
        if($date && $date != '')
        {
            return $query->whereDate('only_date', $date);
        }
    }
}
