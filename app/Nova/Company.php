<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;

use Laravel\Nova\Http\Requests\NovaRequest;

class Company extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Company::class;

    public static $group='Admin';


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

            // Name of the company
            Text::make('Name')
                ->rules('required', 'max:255')
                ->sortable(),

            // Phone number of the company
            Text::make('Phone Number')
                ->rules('nullable', 'max:20')
                ->sortable(),

            // Address of the company
            Text::make('Address')
                ->rules('nullable', 'max:255'),

            // Country field
            Text::make('Country')
                ->rules('nullable', 'max:100'),

            // Business type (e.g., "Tech", "Retail", etc.)
            Text::make('Business Type')
                ->rules('nullable', 'max:100'),

            // Website field
            Text::make('Website')
                ->rules('nullable', 'url', 'max:255'),

            // Social media handle or link
            Text::make('Social Media')
                ->rules('nullable', 'max:255'),
            
            Boolean::make('contacted'),

            Boolean::make('verified'),

            // Notes field for additional information
            Textarea::make('Notes')
                ->rules('nullable'),
            
            BelongsTo::make('Plan'),

            // Timestamps
            Text::make('Created At', 'created_at')->exceptOnForms(),
            Text::make('Updated At', 'updated_at')->exceptOnForms(),
        ];
    }
}