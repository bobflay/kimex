<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\BelongsTo;
class Restaurant extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Restaurant>
     */
    public static $model = \App\Models\Restaurant::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';
    public static $group='Restaurants';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name','location','country','village','address','phone_numbers'
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Welcome Message')
                ->nullable(),

            Image::make('Logo')
                ->nullable(),

            Textarea::make('Menu')
                ->help('Provide details about the menu.'),

            Text::make('Location')
                ->nullable(),

            Text::make('Country')
                ->rules('required'),

            Text::make('Village')
                ->nullable(),

            Text::make('Address')
                ->nullable(),

            Text::make('Latitude')
                ->nullable(),

            Text::make('Longitude')
                ->nullable(),

            Textarea::make('Opening Hours')
                ->nullable(),

            Text::make('Phone Numbers')
                ->help('Comma-separated or JSON format.'),

            Textarea::make('menu_json')
                ->nullable(),
            
            BelongsTo::make('Bot')
                ->nullable()
                ->searchable()
                ->sortable(),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
