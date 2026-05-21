<?php
use Illuminate\Database\Seeder;
use App\Models\Notification;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        Notification::create([
            'vendor_id' => 1,
            'message' => 'Your order has been shipped!',
            'status' => 'unread',
        ]);
    }
}
