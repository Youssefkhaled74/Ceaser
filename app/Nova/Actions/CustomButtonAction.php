<?php
namespace App\Nova\Actions;

use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Illuminate\Support\Collection;

class CustomButtonAction extends Action
{
    public function handle(ActionFields $fields, Collection $models)
    {
        return Action::redirect(url('/MapForWinch'));
    }

    public function name()
    {
        return 'Go to Custom Page';
    }

    // Ensure the action appears on the detail page
    public function availableForDetail()
    {
        return true;
    }

    // Hide action from index view if needed
    public function availableForIndex()
    {
        return false;
    }
}
