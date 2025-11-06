<?php

namespace App\Http\Controllers\Management\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\Category;
use App\Models\Product\Product;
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
            // List of categories
            $lstCategories = \DB::table('categories')
                                ->select(\Helper_Management::getNecessaryColumns('categories', []))
                                ->where('is_del', 0)
                                ->get();

            // List of products
            $lstProducts = \DB::table('products')
                              ->select(\Helper_Management::getNecessaryColumns('products', []))
                              ->where('is_del', 0)
                              ->get();

            foreach ($lstProducts as $product) {
                $product->product_image_url = config('app.url') . $product->product_image_url;

                $product->category_name = \DB::table('categories')
                                             ->where('category_no', $product->category_no)
                                             ->value('category_name');

                $product->product_images = \DB::table('product_images')
                                              ->select(\Helper_Management::getNecessaryColumns('product_images', []))
                                              ->where('product_no', $product->product_no)
                                              ->where('is_del', 0)
                                              ->get();

                foreach ($product->product_images as $product_image) {
                    $product_image->product_image_url = config('app.url') . $product_image->product_image_url;
                }
            }

            $response = ['success' => true,
                         'lstCategories' => $lstCategories,
                         'lstProducts' => $lstProducts];
            return response($response, 200);
        } catch (\Exception $e) {
            $response = ['success' => false,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }

    /**
        * UPDATE CATEGORY
        *
        * @param request: request parameter
    */
    public function updateCategory(Request $request) {
        \DB::beginTransaction();
        try {
            $user_no = \Auth::id();  

            if (!is_null($request->category) && !empty($request->category)) {
                $category = $request->category;

                if ($category['category_no'] == 0) {
                    if (\DB::table('categories')->where('category_id', $category['category_id'])->where('is_del', 0)->exists()) {
                        \DB::rollBack();
                        $response = ['success' => false,
                                     'code' => -3,
                                     'message' => 'category_id = ' . $category['category_id'] . ' has duplicated data'];
                        return response($response, 409);
                    }

                    $data = Category::create([
                                'category_id' => $category['category_id'],
                                'category_name' => $category['category_name'],
                                'created_by' => $user_no,
                                'updated_by' => $user_no
                            ]);

                    $category['category_no'] = $data->category_no;
                } else {
                    if (\DB::table('categories')->where('category_no', '!=', $category['category_no'])->where('category_id', $category['category_id'])->where('is_del', 0)->exists()) {
                        \DB::rollBack();
                        $response = ['success' => false,
                                     'code' => -3,
                                     'message' => 'category_id = ' . $category['category_id'] . ' has duplicated data'];
                        return response($response, 409);
                    }

                    Category::where('category_no', $category['category_no'])
                            ->update([
                                'category_id' => $category['category_id'],
                                'category_name' => $category['category_name'],
                                'updated_by' => $user_no
                            ]);
                }
            } else if (!is_null($request->lstCategories) && !empty($request->lstCategories)) {
                $lstCategories = $request->lstCategories;

                foreach ($lstCategories as &$category) {
                    Category::where('category_no', $category['category_no'])
                            ->update([
                                'is_del' => 1
                            ]);
                }
            }

            \DB::commit();

            $lstCategories = \DB::table('categories')
                                ->select(\Helper_Management::getNecessaryColumns('categories', []))
                                ->where('is_del', 0)
                                ->get();

            $response = ['success' => true,
                         'code' => 0,
                         'message' => 'Update successful',
                         'lstCategories' => $lstCategories];
            return response($response, 200);
        } catch (\Exception $e) {
            \DB::rollBack();
            $response = ['success' => false,
                         'code' => -1,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }

    /**
        * UPDATE PRODUCT
        *
        * @param request: request parameter
    */
    public function updateProduct(Request $request) {
        \DB::beginTransaction();
        try {
            $user_no = \Auth::id();  

            if (!is_null($request->product) && !empty($request->product)) {
                $product = $request->product;

                if ($product['product_no'] == 0) {
                    if (\DB::table('products')->where('product_id', $product['product_id'])->where('is_del', 0)->exists()) {
                        \DB::rollBack();
                        $response = ['success' => false,
                                     'code' => -3,
                                     'message' => 'product_id = ' . $product['product_id'] . ' has duplicated data'];
                        return response($response, 409);
                    }

                    if (!empty($product['product_image_base64'])) {
                        $product['product_image_url'] = '/' . \Helper_Management::uploadFile('storage/images/products/', '', $product['product_image_base64']);
                    }
                    unset($product['product_image_base64']);

                    $data = Product::create([
                                'product_id' => $product['product_id'],
                                'product_name' => $product['product_name'],
                                'product_description' => $product['product_description'],
                                'product_image_url' => $product['product_image_url'],
                                'quantity' => $product['quantity'],
                                'sold_quantity' => $product['sold_quantity'],
                                'standard_price' => $product['standard_price'],
                                'deluxe_price' => $product['deluxe_price'],
                                'luxury_price' => $product['luxury_price'],
                                'category_no' => $product['category_no'],
                                'created_by' => $user_no,
                                'updated_by' => $user_no
                            ]);

                    $product['product_no'] = $data->product_no;
                } else {
                    if (\DB::table('products')->where('product_no', '!=', $product['product_no'])->where('product_id', $product['product_id'])->where('is_del', 0)->exists()) {
                        \DB::rollBack();
                        $response = ['success' => false,
                                     'code' => -3,
                                     'message' => 'product_id = ' . $product['product_id'] . ' has duplicated data'];
                        return response($response, 409);
                    }

                    if (!empty($product['product_image_base64'])) {
                        $product['product_image_url'] = '/' . \Helper_Management::uploadFile('storage/images/products/', $product['product_image_url'], $product['product_image_base64']);
                    }
                    unset($product['product_image_base64']);

                    Product::where('product_no', $product['product_no'])
                           ->update([
                               'product_id' => $product['product_id'],
                               'product_name' => $product['product_name'],
                               'product_description' => $product['product_description'],
                               'product_image_url' => $product['product_image_url'],
                               'quantity' => $product['quantity'],
                               'sold_quantity' => $product['sold_quantity'],
                               'standard_price' => $product['standard_price'],
                               'deluxe_price' => $product['deluxe_price'],
                               'luxury_price' => $product['luxury_price'],
                               'category_no' => $product['category_no'],
                               'updated_by' => $user_no
                           ]);
                }
            } else if (!is_null($request->lstProducts) && !empty($request->lstProducts)) {
                $lstProducts = $request->lstProducts;

                foreach ($lstProducts as &$product) {
                    Product::where('product_no', $product['product_no'])
                           ->update([
                               'is_del' => 1
                           ]);
                }
            }

            \DB::commit();

            $lstProducts = \DB::table('products')
                              ->select(\Helper_Management::getNecessaryColumns('products', []))
                              ->where('is_del', 0)
                              ->get();

            foreach ($lstProducts as $product) {
                $product->product_image_url = config('app.url') . $product->product_image_url;

                $product->category_name = \DB::table('categories')
                                             ->where('category_no', $product->category_no)
                                             ->value('category_name');

                $product->product_images = \DB::table('product_images')
                                              ->select(\Helper_Management::getNecessaryColumns('product_images', []))
                                              ->where('product_no', $product->product_no)
                                              ->where('is_del', 0)
                                              ->get();

                foreach ($product->product_images as $product_image) {
                    $product_image->product_image_url = config('app.url') . $product_image->product_image_url;
                }
            }

            $response = ['success' => true,
                         'code' => 0,
                         'message' => 'Update successful',
                         'lstProducts' => $lstProducts];
            return response($response, 200);
        } catch (\Exception $e) {
            \DB::rollBack();
            $response = ['success' => false,
                         'code' => -1,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }
}
