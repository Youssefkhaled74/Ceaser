<?php

namespace App\Exports;

use App\Models\Order;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Cell\NumericCell;
use OpenSpout\Common\Entity\Style\Style;

class OrderExport
{
    protected $orders;
    protected $writer;

    public function __construct($orders)
    {
        $this->orders = $orders;
        $this->writer = new Writer();
    }

    protected function createCell($value, ?Style $style = null)
    {
        if (is_numeric($value) && !is_string($value)) {
            return new NumericCell($value, $style);
        }
        return new StringCell((string)$value, $style);
    }

    protected function createRow(array $values, ?Style $style = null)
    {
        $cells = array_map(fn($value) => $this->createCell($value, $style), $values);
        return new Row($cells);
    }

    public function export($filename)
    {
        // Create a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'order_export_') . '.xlsx';
        $this->writer->openToFile($tempFile);

        // Add header row with style
        $style = (new Style())->setFontBold();
        $headerRow = $this->createRow([
            'Order ID',
            'User Name',
            'Product Name',
            'Category',
            'Quantity',
            'Serial Number',
            'Created At'
        ], $style);
        $this->writer->addRow($headerRow);

        // Add data rows
        foreach ($this->orders as $order) {
            // Get order details with relationships
            $orderDetails = $order->orderDetails()
                ->with(['product', 'category'])
                ->get();

            foreach ($orderDetails as $detail) {
                $row = $this->createRow([
                    $order->id,
                    $order->user->name ?? 'N/A',
                    $detail->product->name ?? 'N/A',
                    $detail->category->name ?? 'N/A',
                    $detail->quantity ?? 0,
                    $detail->product->serial_number ?? 'N/A',
                    $order->created_at->format('Y-m-d H:i:s')
                ]);
                $this->writer->addRow($row);
            }
        }

        $this->writer->close();

        // Ensure the file exists and is readable
        if (!file_exists($tempFile) || !is_readable($tempFile)) {
            throw new \Exception('Failed to create export file');
        }

        return $tempFile;
    }
} 