<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\HasMany;

use Laravel\Nova\Http\Requests\NovaRequest;

class Flow extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Flow>
     */
    public static $model = \App\Models\Flow::class;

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

    public static $group='AI';


    public static function indexQuery(NovaRequest $request, $query)
    {
        // Check if the user is authenticated
        if ($request->user()) {
            // Filter flows that are linked to the bots of the authenticated user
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

            // BelongsTo relationship with the Bot model
            BelongsTo::make('Bot')
            ->rules('required')
            ->sortable(),

            // Name field for the flow
            Text::make('Name')
                ->rules('required', 'max:255')
                ->sortable(),

            // Description field for the flow (optional)
            Textarea::make('Description')
                ->nullable()
                ->alwaysShow(),

            // HasMany relationship with the State model
            HasMany::make('States')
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
