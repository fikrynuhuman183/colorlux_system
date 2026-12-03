<?php
/*
  ##############################################################################
  # ZeeProduction - Production and Manufacture Management Software
  ##############################################################################
  # AUTHOR:		Zee Soft
  ##############################################################################
  # EMAIL:		info@zeesoft.co
  ##############################################################################
  # COPYRIGHT:		RESERVED BY Zee Soft
  ##############################################################################
  # WEBSITE:		https://www.zeesoft.co
  ##############################################################################
  # This is ProductStockController
  ##############################################################################
 */

namespace App\Http\Controllers;

use App\FinishedProduct;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductStockController extends Controller
{
    public function productStock()
    {
        $title = __('index.product_stocks');
        $obj = FinishedProduct::latest()->where('del_status', 'Live')->get();
        return view('pages.finished_product.product_stock', compact('title', 'obj'));
    }
}
