<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use App\Models\Review;
use Carbon\Carbon;

use Illuminate\Http\Request;
use App\Models\DeliveryBoy;


class AdminController extends Controller
{
    public function dashboard()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $today = Carbon::today();

        return view('pages.dashboard', [
            // Categories
            'totalCategories' => Category::count(),
            'newCategories' => Category::where('created_at', '>=', $startOfMonth)->count(),

            // Products
            'totalProducts' => Product::count(),
            'newProducts' => Product::where('created_at', '>=', $startOfMonth)->count(),

            // Users
            'totalUsers' => User::count(),
            'newUsers' => User::where('created_at', '>=', $startOfMonth)->count(),

            // Orders
            'totalOrders' => Order::count(),
            'newOrdersToday' => Order::whereDate('created_at', $today)->count(),

            // Recent Activities 
            'activities' => Activity::latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function managecategory()
    {
        $categories = Category::select('id', 'name', 'updated_at')->get();

        return view('pages.manage-category', compact('categories'));
    }




    public function manageproduct()
    {
        $products = Product::select(
            'id',
            'name',
            'category_id',
            'price',
            'stock'
        )
            ->with('category:id,name')
            ->get();

        return view('pages.manage-product', compact('products'));
    }

    public function manageuser()
    {
        // Month start
        $startOfMonth = Carbon::now()->startOfMonth();

        // Stats
        $totalUsers = User::count();
        $newUsers = User::where('created_at', '>=', $startOfMonth)->count();

        // Users with order count
        $users = User::withCount('orders')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.manage-user', compact(
            'users',
            'totalUsers',
            'newUsers'
        ));
    }

    public function manageorder()
    {
        $orders = Order::withCount('orderItems')
            ->with('user')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.manage-order', compact('orders'));
    }
    public function managepayment()
    {
        //Table Data
        $payments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->select(
                'payments.transaction_id',
                'orders.order_number',
                'orders.name',
                'payments.payment_method',
                'payments.amount',
                'payments.payment_status',
                'payments.created_at'
            )
            ->get();


        $totalCardPayments = DB::table('payments')
            ->where('payment_method', 'card')
            ->count();

        $successfulPayments = DB::table('payments')
            ->where('payment_method', 'card')
            ->where('payment_status', 'success')
            ->count();

        $pendingPayments = DB::table('orders')
            ->where('payment_method', 'card')
            ->where('payment_status', 'pending')
            ->count();

        return view('pages.view-payment', compact(
            'payments',
            'totalCardPayments',
            'successfulPayments',
            'pendingPayments'
        ));
    }

    public function managefeedback()
    {
        $reviews = Review::with(['product', 'user'])
            ->orderBy('id', 'desc')
            ->get();

        // Total reviews
        $totalReviews = Review::count();

        //todays 
        $todayReviews = Review::whereDate('created_at', today())->count();


        // New reviews this week
        $newThisWeek = Review::where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        return view('pages.view-feedback', compact(
            'reviews',
            'todayReviews',
            'totalReviews',
            'newThisWeek'
        ));
    }

    public function managedelivery()
    {
        // Har delivery boy ki total deliveries
        $deliveryBoys = DeliveryBoy::select(
            'id',
            'name',
            'mobile',
            'vehicle_type',
            'status'
        )
            ->withCount('orders')
            ->get();

        //  Total Active Delivery Boys
        $totalActiveDeliveryBoys = DeliveryBoy::where('status', 'active')->count();

        // Today's Total Deliveries
        $todaysDeliveries = Order::whereDate('created_at', Carbon::today())->count();

        return view('pages.manage-delivery', compact(
            'deliveryBoys',
            'totalActiveDeliveryBoys',
            'todaysDeliveries'
        ));
    }
    public function destroydeliverboy($id)
    {
        $deliveryBoy = DeliveryBoy::findOrFail($id);

        $deliveryBoy->delete();

        return redirect()->back()->with('success', 'Delivery boy deleted successfully.');
    }


    public function deliveryboy()
    {
        $orders = Order::select(
            'id',
            'order_number',
            'name',
            'address',
            'total_amount'
        )
            ->whereIn('order_status', [
                'confirmed',
                'pending',
                'payment_pending'
            ])
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.deliveryboy', compact('orders'));
    }



    public function adminlogin()
    {
        return view('adminlogin.login');
    }

    public function forgotpassword()
    {
        $admin = Admin::first();
        return view('adminlogin.forgotpassword', ['email' => $admin->email]);
    }

    public function resetpassword()
    {
        return view('adminlogin.resetpassword');
    }

    public function addcategory()
    {
        return view('adddata.addcategory');
    }

    public function addproduct()
    {
        $categories = Category::select('id', 'name')->get();

        return view('adddata.addproducts', compact('categories'));
    }

    public function adddeliveryboy()
    {
        return view('adddata.adddeliveryboy');
    }



    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully');
    }

    public function delete($id)
    {
        Review::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Feedback deleted');
    }


    public function editorderpage()
    {
        return view('adddata.editorder');
    }

    public function manageprofile()
    {
        $adminemail = Admin::first();
        return view('pages.profile', ['email' => $adminemail]);
    }


    public function deliveryboyforgotpassword()
    {
        return view('dlogin.dboyforgotpassword');
    }

    public function deliveryboyfgverifyotp()
    {
        return view('dlogin.verifyotp');
    }

    public function deliveryboyresetpass()
    {
        return view('dlogin.resetpassword');
    }

}
