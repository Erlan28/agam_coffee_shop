<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.menu');
        return view('admin.order.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status order berhasil diperbarui');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.order.index')->with('success', 'Order berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $orders = Order::latest()->with('items.menu')->get();

        $data = compact('orders');

        // Generate PDF dan download
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.order.pdf', $data);
        return $pdf->download('laporan_pesanan_'.date('Ymd_His').'.pdf');
    }

}
