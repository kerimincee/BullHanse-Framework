<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Get orders directly assigned to this seller or for their products
        $orders = Order::where('seller_id', Auth::id())
            ->orWhereIn('product_id', function($query) {
                $query->select('id')->from('products')->where('seller_id', Auth::id());
            })
            ->with(['customer', 'product'])
            ->get();
        
        return view('orders.index', compact('orders'));
    }

    public function downloadPdf(Order $order)
    {
        if (!$order->pdf_content) {
            abort(404);
        }

        return response($order->pdf_content)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $order->pdf_path . '"');
    }
}
