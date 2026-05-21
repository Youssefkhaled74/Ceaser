<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class VendorOrdersReport extends Action
{
    use InteractsWithQueue, Queueable;

    /**
     * The displayable name of the action.
     *
     * @var string
     */
    public $name = 'Vendors Reports';

    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        if ($models->count() !== 1) {
            return Action::message(__('Please select exactly one vendor to generate the report.'));
        }

        $vendorId = $models->first()->id;
        return Action::redirect(route('vendor.orders.report', ['vendor_id' => $vendorId]));
    }

    /**
     * Get the fields available on the action.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [];
    }

    /**
     * Indicate that this action should be available on the index view.
     *
     * @return bool
     */
    public function showOnIndex()
    {
        return true; // Ensures visibility on the index page
    }

    /**
     * Optionally hide from the detail view if desired.
     *
     * @return bool
     */
    public function showOnDetail()
    {
        return false; // Optional: Hides from detail page if you only want it on index
    }
}