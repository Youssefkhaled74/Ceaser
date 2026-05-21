<?php

namespace App\Nova\Dashboards;

use Laravel\Nova\Cards\Help;
use App\Nova\Metrics\NewCars;

use App\Nova\Metrics\CarCount;
use App\Nova\Metrics\NewUsers;
use App\Nova\Metrics\NewWinchs;
use App\Nova\Metrics\NewBranshs;
use App\Nova\Metrics\NewSliders;
use App\Nova\Metrics\NewProducts;
use Laravel\Nova\Dashboards\Main as Dashboard;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [ 
            new NewCars(),
            new NewUsers(),
            new NewBranshs(),
            new NewProducts(),
            new NewWinchs(),
            new NewSliders(),
        ];
    }
}
