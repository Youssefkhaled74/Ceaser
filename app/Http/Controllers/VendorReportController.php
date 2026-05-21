<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Barryvdh\Snappy\Facades\SnappyPdf;

class VendorReportController extends Controller
{
    /**
     * Generate a PDF report of orders for a vendor's branches.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $vendor_id
     * @return \Illuminate\Http\Response
     */
    public function generatePdf(Request $request, $vendor_id)
    {
        try {
            $vendor = Vendor::findOrFail($vendor_id);
            
            $branches = $vendor->branches;
            
            $branchIds = $branches->pluck('id');
            
            $orders = Order::whereIn('branch_id', $branchIds)
                ->with('orderDetails') 
                ->get();

            // Configure PDF options
            $options = [
                'encoding' => 'UTF-8',
                'page-size' => 'A4',
                'margin-top' => '20',
                'margin-right' => '15',
                'margin-bottom' => '20',
                'margin-left' => '15',
                'orientation' => 'Portrait',
                'title' => 'Vendor Report',
                'enable-local-file-access' => true,
                'disable-smart-shrinking' => true,
                'dpi' => '300',
            ];

            $pdf = SnappyPdf::loadView('vendor_orders_report', [
                'vendor' => $vendor,
                'orders' => $orders,
            ])
            ->setOptions($options);

            return $pdf->inline('vendor_orders_report_' . $vendor->id . '.pdf');

        } catch (\Exception $e) {
            \Log::error('Error generating vendor report: ' . $e->getMessage());
            return back()->with('error', 'Unable to generate report: ' . $e->getMessage());
        }
    }
}