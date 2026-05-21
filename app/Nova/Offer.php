<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Http\Requests\NovaRequest;

class Offer extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Offer::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name'; // Updated to use 'name' instead of 'id'

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'offer_type',
        'name', // Added 'name' for searchability
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name', 'name')
                ->rules('required', 'string', 'max:255')
                ->sortable()
                ->help('Enter a descriptive name for the offer.'),

            Select::make('Offer Type', 'offer_type')
                ->options([
                    'regular_offer' => 'Regular Offer',
                    'new_arrival' => 'New Arrival',
                ])
                ->rules('required', 'string', 'in:regular_offer,new_arrival')
                ->sortable()
                ->displayUsingLabels(),

            //Number::make('Product Count', 'product_count')
             //   ->rules('required', 'integer', 'min:1')
             //   ->sortable(),

            Number::make('Price', 'price')
                ->rules('required', 'numeric', 'min:0')
                ->sortable()
                ->step(0.01) // Allows two decimal places
                ->help('Specify the total price of the offer.'),

            BelongsToMany::make('Products', 'products', Product::class)
                ->searchable()
                ->rules('required')
                ->help('Select the products included in this offer.')
                ->fields(function () {
                    return [
                        Number::make('Quantity', 'quantity')
                            ->rules('required', 'integer', 'min:1')
                            ->help('Specify the quantity of this product in the offer.'),
                    ];
                }),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}