<?php

namespace App\Http\Controllers\Website\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
        * GET DATA OF PAGE
        *
        * @param request: request parameter
    */
    public function getDataPage(Request $request) {
        try {
			// List of products
			$lstProducts = \DB::table('products')
							  ->select(\Helper_Website::getNecessaryColumns('products'))
							  ->where('is_del', 0)
							  ->orderBy('created_at', 'desc')
							  ->get();
							  
			foreach ($lstProducts as $product) {
				$product->product_image_url = config('app.url') . $product->product_image_url;
			}

            // Response data
            $response = ['success' => true,
						 'lstProducts' => $lstProducts];
            return response($response, 200);
        } catch (\Exception $e) {
            $response = ['success' => false,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }
	
	/**
        * LOAD PAGE
        *
        * @param request: request parameter
    */
    public function loadPage(Request $request) {
        $response = $this->getDataPage($request);
        if ($response->status() == 200) {
            $data = $response->original;

            // List of products
            $lstProducts = $data['lstProducts'];

            return view('prosper-florist-flower-delivery', compact('lstProducts'));
        }
    }
}
