<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user')->withCount('items')->latest();
        $query->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));
        $query->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.trim($request->string('q')).'%';
            $q->where(fn ($inner) => $inner->where('number', 'ilike', $term)->orWhere('customer_name', 'ilike', $term)->orWhere('customer_email', 'ilike', $term)->orWhere('customer_document', 'ilike', $term)->orWhere('tracking_number', 'ilike', $term));
        });
        $query->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')));
        $query->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')));
        return view('admin.orders.index', [
            'orders' => $query->paginate(25)->withQueryString(), 'statuses' => Order::STATUSES,
            'stats' => ['pending' => Order::where('status', 'pending')->count(), 'preparing' => Order::whereIn('status', ['confirmed', 'preparing', 'ready'])->count(), 'dispatched' => Order::where('status', 'dispatched')->count(), 'delivered' => Order::where('status', 'delivered')->count()],
        ]);
    }

    public function show(Order $order): View { $order->load(['items', 'histories.user', 'user']); return view('admin.orders.show', ['order' => $order, 'statuses' => Order::STATUSES]); }

    public function export(Request $request): StreamedResponse
    {
        $query = Order::query()->latest();
        $query->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));

        return response()->streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Pedido', 'Fecha', 'Cliente demo', 'Correo demo', 'Estado', 'Total ficticio', 'Transportista', 'Seguimiento']);
            $query->chunkById(200, function ($orders) use ($output): void {
                foreach ($orders as $order) {
                    fputcsv($output, [$order->number, $order->created_at?->toIso8601String(), $order->customer_name, $order->customer_email, $order->status_label, $order->total, $order->carrier, $order->tracking_number]);
                }
            });
            fclose($output);
        }, 'pedidos-demo-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))], 'carrier' => ['nullable', 'string', 'max:120'], 'tracking_number' => ['nullable', 'string', 'max:120'], 'admin_notes' => ['nullable', 'string', 'max:3000'], 'status_note' => ['nullable', 'string', 'max:1000']]);
        $from = $order->status;
        $extra = ['dispatched_at' => $data['status'] === 'dispatched' ? now() : $order->dispatched_at, 'delivered_at' => $data['status'] === 'delivered' ? now() : $order->delivered_at, 'cancelled_at' => $data['status'] === 'cancelled' ? now() : $order->cancelled_at];
        $order->update(array_merge(collect($data)->except('status_note')->all(), $extra));
        if ($from !== $data['status']) OrderStatusHistory::create(['order_id' => $order->id, 'changed_by' => $request->user()->id, 'from_status' => $from, 'to_status' => $data['status'], 'note' => $data['status_note'] ?? null, 'created_at' => now()]);
        return back()->with('success', 'Pedido actualizado.');
    }
}
