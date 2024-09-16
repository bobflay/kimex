<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;

use Laravel\Nova\Http\Requests\NovaRequest;

class State extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\State>
     */
    public static $model = \App\Models\State::class;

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
        'name','message_content'
    ];

    public static $group='AI';

    public static function indexQuery(NovaRequest $request, $query)
    {
        // Check if the user is authenticated
        if ($request->user()) {
            // Filter states that are linked to flows of the bots owned by the authenticated user
            return $query->whereHas('flow.bot', function ($botQuery) use ($request) {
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

                        // BelongsTo relationship with Flow
                        BelongsTo::make('Flow')
                        ->rules('required')
                        ->sortable(),
        
                    // Name field for the state
                    Text::make('Name')
                        ->rules('required', 'max:255')
                        ->sortable(),
        
                    // Select field for message type (text, image, button, list, etc.)
                    Select::make('Message Type')
                        ->options([
                            'text' => 'Text',
                            'image' => 'Image',
                            'button' => 'Button',
                            'list' => 'List',
                            // Add more message types as needed
                        ])
                        ->rules('required')
                        ->displayUsingLabels(),
        
                    // Textarea for message content (e.g., the message text, image URL, etc.)
                    Textarea::make('Message Content')
                        ->rules('required')
                        ->alwaysShow(),
        
                    // BelongsTo relationship for linking to the next state in the flow
                    BelongsTo::make('Next State', 'nextState', State::class)
                        ->nullable()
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
