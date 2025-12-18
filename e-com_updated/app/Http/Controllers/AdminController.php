<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

use Illuminate\Support\Facades\Mail;




class AdminController extends Controller
{

    // Show bulk product upload form
    public function showBulkProductUpload()
    {
        $sellers = User::where('role', 'seller')->pluck('email');
        return view('admin.bulk-product-upload', compact('sellers'));
    }

    // Handle bulk product upload
    public function handleBulkProductUpload(Request $request)
    {
        $request->validate([
            'seller_email' => 'required|email',
            'products_file' => 'required|file|mimes:csv,txt,xlsx,xls',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $seller = User::where('email', $request->seller_email)->where('role', 'seller')->first();
        if (!$seller) {
            return back()->withErrors(['seller_email' => 'Command: seller not exist']);
        }

        $file = $request->file('products_file');
        $ext = $file->getClientOriginalExtension();
        $rows = [];
        if (in_array($ext, ['csv', 'txt'])) {
            $rows = array_map('str_getcsv', file($file->getRealPath()));
        } else {
            // Excel support (requires maatwebsite/excel if you want full support)
            return back()->withErrors(['products_file' => 'Only CSV is supported in this demo.']);
        }
        $header = array_map('trim', array_map('strtolower', $rows[0]));
        unset($rows[0]);
        $imageMap = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageMap[strtolower($filename)] = $image;
            }
        }
        $count = 0;
        $updatedImages = 0;
        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            if (!$data) continue;
            $data['seller_id'] = $seller->id;
            // Skip if unique_id already exists
            if (isset($data['unique_id']) && Product::where('unique_id', $data['unique_id'])->exists()) {
                continue;
            }
            // Attach image if available
            $uid = isset($data['unique_id']) ? strtolower($data['unique_id']) : null;
            if ($uid && isset($imageMap[$uid])) {
                $img = $imageMap[$uid];
                $folder = "admin/{$seller->id}/{$data['category_id']}/{$data['subcategory_id']}";
                $path = $img->store($folder, 'public');
                $data['image'] = $path;
                $updatedImages++;
            }
            Product::create($data);
            $count++;
        }
        $msg = "$count products uploaded for $seller->email. $updatedImages images assigned.";
        return back()->with('success', $msg);
    }
    public function transactions()
    {
        $products = Product::all();

        $ordersCount = Order::all();
        $sellersCount = User::where('role', 'seller')->count();
        $buyersCount = User::where('role', 'buyer')->count();

        return view('admin.dashboard', compact(
            'products',
            'ordersCount',
            'sellersCount',
            'buyersCount'
        ));
    }

    public function orders()
    {
        $ordersCount = Order::all();
        return view('admin.orders', compact('ordersCount'));

    }

    public function products()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));


    }
    public function users()
    {
        // Fetch all users
        $users = User::all();

        // Pass users to the view
        return view('admin.manageuser', compact('users'));
    }
    public function destroy($id)
    {
        // Find the user by ID
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Optional: Prevent deleting admin or self
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'You cannot delete an admin.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }


    // Admin: Update order status

    // Admin: Update order status
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:Pending,Shipped,Delivered,Cancelled',
        ]);
        $order->status = $request->status;
        $order->save();

        // Send notification email to admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Mail::raw(
                "Order #{$order->id} status updated to: {$order->status}",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                        ->subject('Order Status Updated');
                }
            );
        }
        return back()->with('success', 'Order status updated successfully.');
    }

    // Admin: Update tracking number
    public function updateTracking(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'nullable|string|max:255',
        ]);
        $order->tracking_number = $request->tracking_number;
        $order->save();

        // Send notification email to admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Mail::raw(
                "Order #{$order->id} tracking number updated to: {$order->tracking_number}",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                        ->subject('Order Tracking Number Updated');
                }
            );
        }
        return back()->with('success', 'Tracking number updated successfully.');
    }

}

