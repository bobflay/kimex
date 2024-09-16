<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasMany;

use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\DateTime;

class Menu extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Menu>
     */
    public static $model = \App\Models\Menu::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

    public static $group='Restaurants';

    public static function indexQuery(NovaRequest $request, $query)
    {
        // Check if the user is authenticated
        if ($request->user()) {
            // Filter menus that belong to the bots of the authenticated user
            return $query->whereHas('bot', function ($botQuery) use ($request) {
                $botQuery->whereHas('users', function ($userQuery) use ($request) {
                    $userQuery->where('user_id', $request->user()->id);
                });
            });
        }

        return $query;
    }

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

            // Name field
            Text::make('Name')
                ->rules('nullable', 'max:255')
                ->sortable(),

            // File field for the path
            File::make('Path')
                ->rules('required')
                ->path('menus') // Replace with the desired storage directory
                ->prunable(),

            // BelongsTo relationship with Bot (assuming a Bot model exists)
            BelongsTo::make('Bot')
                ->rules('required')
                ->sortable(),

            // Currency field
            Text::make('Currency')
                ->rules('nullable', 'max:255')
                ->sortable(),
            
            HasMany::make('MenuItems')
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
