<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\HasMany;

use Laravel\Nova\Http\Requests\NovaRequest;

class Plan extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Plan::class;


    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    public static $group='Admin';


    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

    /**
     * The fields displayed by the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            // Name of the plan
            Text::make('Name')
                ->rules('required', 'max:255')
                ->sortable(),

            // Description of the plan
            Textarea::make('Description')
                ->rules('required')
                ->alwaysShow(),

            // Monthly price of the plan
            Text::make('Monthly Price')
                ->rules('required'),

            // Yearly price of the plan
            Text::make('Yearly Price')
                ->rules('required'),

            // 3D items limit of the plan
            Text::make('3D Items Limit', '3d_items_limit')
                ->rules('required'),

            // API limit of the plan
            Text::make('API Limit', 'api_limit')
                ->rules('required'),

            // Storage limit of the plan
            Text::make('Storage Limit', 'storage_limit')
                ->rules('required'),

            // Extra API price of the plan
            Text::make('Extra API Price', 'extra_api_price')
                ->rules('required'),

            // Extra 3D item price of the plan
            Text::make('Extra 3D Item Price', 'extra_3d_item_price')
                ->rules('required'),

            // Extra storage price of the plan
            Text::make('Extra Storage Price', 'extra_storage_price')
                ->rules('required'),

            HasMany::make('Companies'),

            // Timestamps
            Text::make('Created At', 'created_at')->exceptOnForms(),
            Text::make('Updated At', 'updated_at')->exceptOnForms(),
        ];
    }
}