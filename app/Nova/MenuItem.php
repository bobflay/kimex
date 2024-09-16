<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\HasMany;

use Laravel\Nova\Http\Requests\NovaRequest;

class MenuItem extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\MenuItem>
     */
    public static $model = \App\Models\MenuItem::class;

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
        if ($request->user()) {
            // Filter menu items based on menus that belong to the authenticated user's bots
            return $query->whereHas('menu.bot', function ($botQuery) use ($request) {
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

            // Relation to the Menu model
            BelongsTo::make('Menu')
            ->rules('required'),

            // Name of the menu item
            Text::make('Name')
                ->rules('required', 'max:255')
                ->sortable(),

            // Price in FCFA
            Number::make('Price', 'price')
                ->rules('required', 'min:0')
                ->sortable(),

            // Calories in kcal
            Number::make('Calories (kcal)', 'calories')
                ->rules('required', 'min:0')
                ->step(1)
                ->sortable(),

            // Description of the menu item
            Text::make('Description')
                ->rules('nullable', 'max:500')
                ->hideFromIndex(),
            
            HasMany::make('ObjectItems')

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
