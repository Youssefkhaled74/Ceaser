<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\Branch;
use Laravel\Nova\Nova;
use App\Models\Notification;
use Laravel\Nova\Notifications\NovaNotification;

class BranchObserver
{
    /**
     * Handle the Branch "created" event.
     */
    public function created(Branch $branch): void
    {
        $notification = NovaNotification::make()
            ->message('تم إنشاء فرع جديد: ' . $branch->name . ' بواسطة ' . $branch->parentBranch->name)
            ->icon('branch')
            ->type('success')
            ->action('عرض الفرع', "/resources/branches/{$branch->id}");

        Admin::all()->each(function ($user) use ($notification) {
            $user->notify($notification);
        });
    }



    /**
     * Handle the Branch "updated" event.
     */
 public function updated(Branch $branch): void
    {
        $redeemMessage = $branch->redeem_points == 1
        ? "فرعك {$branch->name} الآن نشط وتم تفعيله بنجاح."
        : "ميزة نقاط الاسترداد لفرعك {$branch->name} غير مفعلة حاليًا.";
    $status = $branch->redeem_points == 1 ? '1' : '0';
    Notification::create([
        'vendor_id' => $branch->parent_branche,
        'message' => $redeemMessage,
        'status' => $status,
    ]);

    $updateMessage = $branch->active == 1
        ? "تم تفعيل فرعك {$branch->name} بنجاح."
        : "تم الغاء تفعيل فرعك {$branch->name}.";
    $status = $branch->active == 1 ? '1' : '0';
    Notification::create([
        'vendor_id' => $branch->parent_branche,
        'message' => $updateMessage,
        'status' => $status,
    ]);
    }

    /**
     * Handle the Branch "deleted" event.
     */
    public function deleted(Branch $branch): void
    {

    }

    /**
     * Handle the Branch "restored" event.
     */
    public function restored(Branch $branch): void
    {
        //
    }

    /**
     * Handle the Branch "force deleted" event.
     */
    public function forceDeleted(Branch $branch): void
    {
        //
    }
}
