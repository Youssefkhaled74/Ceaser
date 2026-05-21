<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\BranchUpdate;
use Laravel\Nova\Notifications\NovaNotification;

class BranchUpdateObserver
{
    /**
     * Handle the BranchUpdate "created" event.
     */
    public function created(BranchUpdate $branchUpdate): void
    {
        $notification = NovaNotification::make()
        ->message('تم تحديث الفرع: ' . $branchUpdate->name . ' بواسطة ' . $branchUpdate->branch->parentBranch->name)
        ->icon('pencil')
        ->type('info')
        ->action('عرض الفرع المحدث', "/resources/branch-updates/{$branchUpdate->id}");
    
    Admin::all()->each(function ($user) use ($notification) {
        $user->notify($notification);
    });
    }

    /**
     * Handle the BranchUpdate "updated" event.
     */
    public function updated(BranchUpdate $branchUpdate): void
    {
        //
    }

    /**
     * Handle the BranchUpdate "deleted" event.
     */
    public function deleted(BranchUpdate $branchUpdate): void
    {
        //
    }

    /**
     * Handle the BranchUpdate "restored" event.
     */
    public function restored(BranchUpdate $branchUpdate): void
    {
        //
    }

    /**
     * Handle the BranchUpdate "force deleted" event.
     */
    public function forceDeleted(BranchUpdate $branchUpdate): void
    {
        //
    }
}
