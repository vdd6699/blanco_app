<?php

namespace App\Http\Controllers\Management\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
        * GET DATA OF PAGE
        *
        * @param request: request parameter
    */
    public function getDataPage(Request $request) {
        try {
            // List of orders
            $lstOrders = \DB::table('orders')
                            ->select(\Helper_Management::getNecessaryColumns('orders', ['created_at']))
                            ->where('is_del', 0);

            if (!empty($request->status)) {
                $lstOrders = $lstOrders->where('status', $request->status);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $lstOrders->whereBetween('fulfillment_date', [$request->start_date, $request->end_date]);
            } else if (!empty($request->start_date)) {
                $lstOrders->whereDate('fulfillment_date', '>=', $request->start_date);
            } else if (!empty($request->end_date)) {
                $lstOrders->whereDate('fulfillment_date', '<=', $request->end_date);
            }

            if (!empty($request->order_by)) {
                $lstOrders = $lstOrders->orderBy($request->order_by, 'asc');
            } else {
                $lstOrders = $lstOrders->orderBy('created_at', 'asc');
            }

            $lstOrders = $lstOrders->get();

            foreach ($lstOrders as $order) {
                $order->order_detail = \DB::table('order_details')
                                          ->select(\Helper_Management::getNecessaryColumns('order_details', []))
                                          ->where('order_no', $order->order_no)
                                          ->get();

                if ($order->order_type == 0) {
                    $order->pickup_information = \DB::table('pickup_orders')
                                                    ->select(\Helper_Management::getNecessaryColumns('pickup_orders', []))
                                                    ->where('order_no', $order->order_no)
                                                    ->first();
                } else if ($order->order_type == 1) {
                    $order->delivery_information = \DB::table('delivery_orders')
                                                      ->select(\Helper_Management::getNecessaryColumns('delivery_orders', []))
                                                      ->where('order_no', $order->order_no)
                                                      ->first();
                }
                
                unset($order->created_at);
            }

            $response = ['success' => true,
                         'lstOrders' => $lstOrders];
            return response($response, 200);
        } catch (\Exception $e) {
            $response = ['success' => false,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }
}
