<?php

namespace App\Http\Controllers\Website\Order;

use App\Http\Controllers\Controller;
use App\Models\Order\DeliveryOrder;
use App\Models\Order\Order;
use App\Models\Order\OrderDetail;
use App\Models\Order\PickupOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
        * CREATE ORDER
        *
        * @param request: request parameter
    */
    public function createOrder(Request $request) {
        \DB::beginTransaction();
        try {
            $order = $request->order;

            $data = Order::create([
                'orderer_full_name' => $order['orderer_first_name'] . ' ' . $order['orderer_last_name'],
                'orderer_email' => $order['orderer_email'],
                'orderer_phone' => $order['orderer_phone'],
                'order_type' => $order['order_type'],
                'subtotal_price' => $order['subtotal_price'],
                'tax_price' => $order['tax_price'],
                'tip_price' => $order['tip_price'],
                'grand_total_price' => $order['grand_total_price'],
                'order_status' => 0,
                'payment_status' => 0,
                'fulfillment_date' => null,
                'is_del' => 0
            ]);

            foreach ($order['order_detail'] as $order_detail) {
                OrderDetail::create([
                    'order_no' => $data->order_no,
                    'product_no' => $order_detail['product_no'],
                    'product_price' => $order_detail['product_price'],
                    'product_quantity' => $order_detail['product_quantity'],
                    'product_total_price' => $order_detail['product_total_price'],
                    'is_del' => 0
                ]);
            }

            if ($order['order_type'] == 0) {
                $pickup_information = $order['pickup_information'];

                PickupOrder::create([
                    'order_no' => $data->order_no,
                    'pickup_time' => $pickup_information['pickup_time'],
                    'special_time' => $pickup_information['special_time'],
                    'is_del' => 0
                ]);
            } else {
                $delivery_information = $order['delivery_information'];

                DeliveryOrder::create([
                    'order_no' => $data->order_no,
                    'address' => $delivery_information['address'],
                    'building' => $delivery_information['building'],
                    'company' => $delivery_information['company'],
                    'city' => $delivery_information['city'],
                    'postal_code' => $delivery_information['postal_code'],
                    'delivery_time' => $delivery_information['delivery_time'],
                    'special_time' => $delivery_information['special_time'],
                    'is_del' => 0
                ]);
            }

            \DB::commit();
            // Response data
            $response = ['success' => true,
                         'message' => 'Order successfully.'];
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
