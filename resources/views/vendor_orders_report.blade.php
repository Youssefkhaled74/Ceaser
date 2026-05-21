<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>تقرير البائع</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            margin: 20px;
            background-color: #fff;
        }
        * {
            font-family: 'Cairo', sans-serif;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: right;
        }
        th { 
            background-color: #f2f2f2; 
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .page-break {
            page-break-after: always;
        }
        h1, h2, h3, h4 {
            color: #333;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير البائع</h1>
        <p>تاريخ التقرير: {{ now()->format('Y-m-d') }}</p>
    </div>

    <div class="summary-box">
        <h2>معلومات البائع</h2>
        <table>
            <tr>
                <th>الاسم</th>
                <td>{{ $vendor->name }}</td>
            </tr>
            <tr>
                <th>البريد الإلكتروني</th>
                <td>{{ $vendor->email }}</td>
            </tr>
            <tr>
                <th>الهاتف</th>
                <td>{{ $vendor->phone }}</td>
            </tr>
        </table>
        <h2>Vendor Information</h2>
        <p><strong>Name:</strong> {{ $vendor->name }}</p>
        <p><strong>Email:</strong> {{ $vendor->email }}</p>
        <p><strong>Phone:</strong> {{ $vendor->phone }}</p>
        <p><strong>Total Branches:</strong> {{ $vendor->branches->count() }}</p>
        <p><strong>Total Orders:</strong> {{ $orders->count() }}</p>
        <p><strong>Wallet Points:</strong> {{ $vendor->wallet_points ?? 0 }}</p>
    </div>

    <div class="summary-box">
        <h2>Overall Statistics</h2>
        <table>
            <tr>
                <th>Total Revenue</th>
                <th>Total Products Sold</th>
                <th>Average Order Value</th>
            </tr>
            <tr>
                <td>{{ $orders->sum('total_amount') ?? 0 }} SAR</td>
                <td>{{ $orders->sum(function($order) { 
                    return $order->orderDetails->sum('quantity');
                }) }}</td>
                <td>{{ $orders->avg('total_amount') ? number_format($orders->avg('total_amount'), 2) : 0 }} SAR</td>
            </tr>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- Page 2: Branch Details -->
    <h2>Branch Details</h2>
    @foreach ($vendor->branches as $branch)
    <div class="branch-section">
        <div class="summary-box">
            <h3>Branch #{{ $branch->id }} - {{ $branch->name }}</h3>
            <p><strong>Location:</strong> {{ $branch->address }}</p>
            
            @php
                $branchOrders = $orders->where('branch_id', $branch->id);
                $totalOrders = $branchOrders->count();
                $totalRevenue = $branchOrders->sum('total_amount');
                $totalProducts = $branchOrders->sum(function($order) {
                    return $order->orderDetails->sum('quantity');
                });
            @endphp

            <table>
                <tr>
                    <th>Total Orders</th>
                    <th>Total Revenue</th>
                    <th>Products Sold</th>
                </tr>
                <tr>
                    <td>{{ $totalOrders }}</td>
                    <td>{{ number_format($totalRevenue, 2) }} SAR</td>
                    <td>{{ $totalProducts }}</td>
                </tr>
            </table>

            @if($totalOrders > 0)
            <h4>Recent Orders</h4>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
                @foreach ($branchOrders->take(5) as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ number_format($order->total_amount, 2) }} SAR</td>
                </tr>
                @endforeach
            </table>
            @else
            <p>No orders found for this branch.</p>
            @endif
        </div>
    </div>
    @endforeach
</body>
</html>