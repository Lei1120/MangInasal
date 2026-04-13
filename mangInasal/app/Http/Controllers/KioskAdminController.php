<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KioskAdminController extends Controller
{
    public function dashboard(): View
    {
        $orders = session()->get('orders', []);
        $pendingOrders = collect($orders)->where('status', 'pending')->values();
        $preparingOrders = collect($orders)->where('status', 'preparing')->values();
        $readyOrders = collect($orders)->where('status', 'ready')->values();
        $completedOrders = collect($orders)->where('status', 'served')
            ->where('created_at', '>=', now()->subHours(24))->values();
        
        return view('admin.dashboard', compact('pendingOrders', 'preparingOrders', 'readyOrders', 'completedOrders'));
    }
    
    public function getOrdersData(): JsonResponse
    {
        $orders = session()->get('orders', []);
        return response()->json([
            'pending' => collect($orders)->where('status', 'pending')->values(),
            'preparing' => collect($orders)->where('status', 'preparing')->values(),
            'ready' => collect($orders)->where('status', 'ready')->values(),
            'completed' => collect($orders)->where('status', 'served')->values(),
        ]);
    }
    
    public function updateStatus(Request $request, $orderNumber): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,cancelled'
        ]);
        
        $orders = session()->get('orders', []);
        $found = false;
        
        foreach ($orders as $key => $order) {
            if ($order['order_number'] === $orderNumber) {
                $orders[$key]['status'] = $request->status;
                $orders[$key]['updated_at'] = now()->format('Y-m-d H:i:s');
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }
        
        session()->put('orders', $orders);
        return response()->json(['success' => true, 'message' => 'Order status updated']);
    }
    
    public function clearCompletedOrders(): RedirectResponse
    {
        $orders = session()->get('orders', []);
        $activeOrders = collect($orders)->filter(function($order) {
            return !in_array($order['status'], ['served', 'cancelled']);
        })->values()->all();
        
        session()->put('orders', $activeOrders);
        return redirect()->route('admin.dashboard')->with('success', 'Completed orders cleared successfully');
    }
}