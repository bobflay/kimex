<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\HasManyThrough;

use Laravel\Nova\Fields\Select;

use Laravel\Nova\Http\Requests\NovaRequest;

class Bot extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Bot>
     */
    public static $model = \App\Models\Bot::class;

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
        'phone_number',
        'phone_number_id'
    ];

    public static $group='Bots';

    public static function indexQuery(NovaRequest $request, $query)
    {
        if(!auth()->user()->isAdmin())
        {
            // Check if the user is authenticated
            if ($request->user()) {
                // Filter bots related to the authenticated user
                return $query->whereHas('users', function ($q) use ($request) {
                    $q->where('user_id', $request->user()->id);
                });
            }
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
            Text::make('Name')
            ->rules('required', 'max:255')
            ->sortable(),

        Text::make('Phone Number')
            ->rules('required', 'max:255')
            ->sortable(),

        Text::make('Phone Number ID')
            ->rules('required', 'max:255')
            ->sortable(),

        Textarea::make('Access Token')
            ->rules('required')
            ->hideFromIndex(), // You might want to hide this field from the index view for security reasons
        
        Text::make('Model')
            ->rules('required')
            ->hideFromIndex(),
        
        Text::make('Temperature')
            ->rules('required')
            ->hideFromIndex(),

        Textarea::make('prompt')
            ->rules('required')
            ->hideFromIndex()
            ->alwaysShow(),

        Boolean::make('Status')
            ->default(false)
            ->rules('required')
            ->sortable(),
        Select::make('Main Language')->options([
            'English'=>'English',
            'Arabic'=>'Arabic',
            'French'=>'French'
        ]),
        Text::make('Main Location'),
        Textarea::make('Opening Hours'),
        Text::make('Unavailable Message'),
        Text::make('limit'),
        BelongsTo::make('Category'),
        BelongsToMany::make('Users'),
        HasMany::make('Chats'),
        HasMany::make('Menus'),
        HasMany::make('Knowledges'),
        HasManyThrough::make('Clients', 'clients', User::class),
        HasMany::make('Restaurants')->sortable()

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
