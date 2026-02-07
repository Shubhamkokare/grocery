<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    // Print View
    public function print($id)
    {
        $order = Order::with('orderItems.product', 'customer')->findOrFail($id);
        return view('invoices.order', compact('order'));
    }

    // Download PDF
    public function download($id)
    {
        $order = Order::with('orderItems.product', 'customer')->findOrFail($id);

        $pdf = Pdf::loadView('invoices.order', compact('order'));

        return $pdf->download('invoice-order-'.$order->id.'.pdf');
    }
}
