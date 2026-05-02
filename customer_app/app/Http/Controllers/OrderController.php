<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('customer_id', Auth::id())->with('product')->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:10240', // 10MB limit
        ]);

        $pdfFile = $request->file('pdf');
        $pdfContent = file_get_contents($pdfFile->getRealPath());

        // Assign to the first seller found in the system for general orders
        $seller = \App\Models\User::where('role', 'seller')->first();

        Order::create([
            'customer_id' => Auth::id(),
            'seller_id' => $seller ? $seller->id : null,
            'pdf_content' => $pdfContent,
            'pdf_path' => $pdfFile->getClientOriginalName(), // Keep original name as reference
            'status' => 'pending',
        ]);

        return redirect()->route('orders.index')->with('success', 'File sent and saved to database successfully.');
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
