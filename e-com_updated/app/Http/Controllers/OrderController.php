<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    // Cancel an order (buyer)
    public function cancel(Request $request, Order $order)
    {
        // Only the buyer can cancel their order
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        // Only allow cancel if status is not shipped or delivered
        $cancellableStatuses = ['pending', 'paid', 'confirmed'];
        if (!in_array($order->status, $cancellableStatuses)) {
            return back()->with('error', 'Order cannot be cancelled at this stage.');
        }

        $order->status = 'cancelled';
        $order->save();

        // Optionally, notify seller and admin
        $seller = $order->sellerUser;
        if ($seller && $seller->email) {
            $subject = 'Order Cancelled by Buyer';
            $message = "Order #{$order->id} has been cancelled by the buyer.";
            \Mail::raw($message, function ($mail) use ($seller, $subject) {
                $mail->to($seller->email)
                    ->subject($subject);
            });
        }

        // Optionally, notify admin (if admin email is set in .env)
        $adminEmail = config('mail.admin_email');
        if ($adminEmail) {
            $subject = 'Order Cancelled';
            $message = "Order #{$order->id} has been cancelled by the buyer.";
            \Mail::raw($message, function ($mail) use ($adminEmail, $subject) {
                $mail->to($adminEmail)
                    ->subject($subject);
            });
        }

        return back()->with('success', 'Order cancelled successfully.');
    }
    // Show all orders for the logged-in seller
    public function sellerOrders()
    {
        $orders = Order::with(['product', 'buyerUser'])
            ->where('seller_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.seller-orders', compact('orders'));
    }
    public function track()
    {
        $orders = Order::with(['product', 'sellerUser'])
            ->where('buyer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.track', compact('orders'));
    }
    public function show(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }
        $order->load(['product', 'sellerUser']);
        return view('orders.show', compact('order'));
    }
    public function updateTracking(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:255',
        ]);

        // Allow if user is the seller of this product or is an admin
        $user = Auth::user();
        $isSeller = $order->product->seller_id === $user->id;
        $isAdmin = $user->role === 'admin';
        if (!($isSeller || $isAdmin)) {
            abort(403);
        }

        $order->tracking_number = $request->tracking_number;
        $order->save();

        // Notify buyer by email
        $buyer = $order->buyerUser;
        if ($buyer && $buyer->email) {
            $subject = 'Order Tracking Number Updated';
            $message = "Dear {$buyer->name}, your order #{$order->id} has a new tracking number: {$order->tracking_number}. You can track your package using this number.";
            Mail::raw($message, function ($mail) use ($buyer, $subject) {
                $mail->to($buyer->email)
                    ->subject($subject);
            });
        }

        // Optionally, create a notification as well
        Notification::create([
            'user_id' => $order->buyer_id,
            'type' => 'order_tracking_update',
            'title' => 'Tracking Number Updated',
            'message' => 'Your order tracking number has been updated.',
            'data' => [
                'order_id' => $order->id,
                'tracking_number' => $order->tracking_number
            ]
        ]);
        return back()->with('success', 'Tracking number updated and buyer notified.');
    }
}