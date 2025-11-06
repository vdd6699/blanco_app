<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
        * GET DATA OF PAGE
        *
        * @param request: request parameter
    */
    public function getDataPage(Request $request) {
        try {
            // List of shopping options
            $lstShoppingOptions = \DB::table('shopping_options')
                                     ->select(...array_merge(\Helper_Website::getNecessaryColumns('shopping_options'), ['option_no']))
                                     ->where('is_del', 0)
                                     ->get();

            foreach ($lstShoppingOptions as $shopping_option) {
                $shopping_option->lstShoppingOptionDetails = \DB::table('shopping_option_details')
                                                                ->select('detail_no', 'detail_name')
                                                                ->where('option_no', $shopping_option->option_no)
                                                                ->where('is_del', 0)
                                                                ->get();
            }

            // List of shopping option filters
            $lstShoppingOptionFilters = \DB::table('shopping_option_filters')
                                           ->select(\Helper_Website::getNecessaryColumns('shopping_option_filters'))
                                           ->where('is_del', 0)
                                           ->orderBy('position', 'asc')
                                           ->get();

            foreach ($lstShoppingOptionFilters as $shopping_option_filter) {
                $shopping_option_filter->filter_name = \DB::table('shopping_option_details')
                                                          ->where('detail_no', $shopping_option_filter->detail_no)
                                                          ->value('detail_name');
            }
			
			// List of products
			$lstProducts = \DB::table('products')
							  ->select(\Helper_Website::getNecessaryColumns('products'))
							  ->where('is_del', 0)
							  ->orderBy('created_at', 'desc')
							  ->limit(6)
							  ->get();
							  
			foreach ($lstProducts as $product) {
				$product->product_image_url = config('app.url') . $product->product_image_url;
			}

            // Response data
            $response = ['success' => true,
                         'lstShoppingOptions' => $lstShoppingOptions,
                         'lstShoppingOptionFilters' => $lstShoppingOptionFilters,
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

            // List of shopping options
            $lstShoppingOptions = $data['lstShoppingOptions'];

            // List of shopping option filters
            $lstShoppingOptionFilters = $data['lstShoppingOptionFilters'];

            // List of products
            $lstProducts = $data['lstProducts'];

            return view('index', compact('lstShoppingOptions', 'lstShoppingOptionFilters', 'lstProducts'));
        }
    }
}
