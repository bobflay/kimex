<?php

namespace App\Nova\Dashboards;

use Laravel\Nova\Cards\Help;
use Laravel\Nova\Dashboards\Main as Dashboard;
use App\Nova\Metrics\NewClients;
use App\Nova\Metrics\NewMessages;
use App\Nova\Metrics\XpertbotUsers;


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
            new NewClients,
            new NewMessages,
            new XpertbotUsers
        ];
    }
}
