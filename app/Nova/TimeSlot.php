<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;

class TimeSlot extends Resource
{
    public static $model = \App\Models\TimeSlot::class;

    public static $title = 'id';

    public static $search = [
        'id',
        'day',
        'start_time',
        'end_time',
    ];

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('Maintenance Center', 'maintenanceCenter', MaintenanceCenter::class)
                ->rules('required'),

            Select::make('Day')
                ->options([
                    'Monday' => 'Monday',
                    'Tuesday' => 'Tuesday',
                    'Wednesday' => 'Wednesday',
                    'Thursday' => 'Thursday',
                    'Friday' => 'Friday',
                    'Saturday' => 'Saturday',
                    'Sunday' => 'Sunday',
                ])
                ->rules('required')
                ->default('Monday'),

            Select::make('Start Time')
                ->options([
                    '08:00:00' => '8:00 AM',
                    '09:00:00' => '9:00 AM',
                    '10:00:00' => '10:00 AM',
                    '11:00:00' => '11:00 AM',
                    '12:00:00' => '12:00 PM',
                    '13:00:00' => '1:00 PM',
                    '14:00:00' => '2:00 PM',
                    '15:00:00' => '3:00 PM',
                    '16:00:00' => '4:00 PM',
                    '17:00:00' => '5:00 PM',
                ])
                ->rules('required')
                ->default('12:00:00'),

            Select::make('End Time')
                ->options([
                    '17:00:00' => '5:00 PM',
                    '18:00:00' => '6:00 PM',
                    '19:00:00' => '7:00 PM',
                    '20:00:00' => '8:00 PM',
                    '21:00:00' => '9:00 PM',
                    '22:00:00' => '10:00 PM',
                    '23:00:00' => '11:00 PM',
                    '24:00:00' => '12:00 AM',
                ])
                ->rules('required')
                ->default('21:00:00'),
        ];
    }
}
