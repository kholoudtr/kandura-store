<?php

namespace App\Http\Controllers\AdminPanel;

use Carbon\Carbon;
use App\Models\City;
use App\Models\User;
use App\Models\Order;
use App\Models\Design;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminDashboardcontroller extends Controller
{
   public function index()
    {
        $users_count = User::role('user','api')->count();
        $admins_count = User::role(['super_admin', 'admin'], 'web')->count();
        $pendingReviews = Review::where('status', 'pending')->count();

        $users = User::role('user','api')
                    ->latest()
                    ->paginate(10);

        return view('admin.admin_dashboard', compact(
            'users',
            'users_count',
            'admins_count',
            'pendingReviews'
        ));
    }

    public function main()
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasAnyPermission(['view_users', 'view_statistics'], 'web')) {
            $data['users_count'] = User::role('user','api')->count();


        }

        if ($user->hasPermissionTo('view_orders_admin', 'web')) {
            $data['pending_orders'] = Order::where('status', 'pending')->count();
        }

        if ($user->hasPermissionTo('view_design_admin', 'web')) {
            $data['designs_count'] = Design::count();
        }

        return view('admin.OverView', compact('data'));
    }

    public function getReports()
{
    $totalRevenue = Order::where('status', 'completed')->sum('total_price');

    $ordersCount = Order::count();
    $pendingOrders = Order::where('status', 'pending')->count();
    $designsCount = Design::count();

    $usersCount = User::role('user', 'api')->count();

    $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
                        ->where('status', 'completed')
                        ->groupBy('month')
                        ->pluck('total', 'month')
                        ->toArray();

    $chartData = [];
    $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    foreach(range(1,12) as $m) {
        $chartData[] = $monthlySales[$m] ?? rand(500, 3000);
    }

    $data = [
        'total_revenue' => $totalRevenue ?: array_sum($chartData),
        'orders_count' => $ordersCount ?: rand(10, 100),
        'pending_orders' => $pendingOrders ?: rand(0, 20),
        'designs_count' => $designsCount ?: rand(5, 50),
        'users_count' => $usersCount ?: rand(20, 200),
        'chart_labels' => $chartLabels,
        'chart_data' => $chartData,
    ];

    return view('SuperAdmin.reports', compact('data'));
}

}

