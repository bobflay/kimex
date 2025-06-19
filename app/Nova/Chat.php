<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\BelongsTo;
use Str;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\Audio;
use App\Nova\Filters\BotFilter;
use App\Nova\Filters\ChatType;

class Chat extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Chat>
     */
    public static $model = \App\Models\Chat::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'question';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'question','answer'
    ];


    public static $group='Bots';


    public static function indexQuery(NovaRequest $request, $query)
    {
        // Check if the user is authenticated
        if ($request->user()) {
            // Filter chats related to the bots owned by the authenticated user
            return $query->whereHas('bot', function ($q) use ($request) {
                $q->whereHas('users', function ($userQuery) use ($request) {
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
            // Truncate the 'Question' field to 100 characters on the index view and show full text in the detail view
            Text::make('Question')
            ->displayUsing(function ($value) {
                return strlen($value) > 100 ? substr($value, 0, 100) . '...' : $value;
            })
            ->onlyOnIndex(), // Show this field only on the index view

            Text::make('Question')
                ->onlyOnDetail()
                ->showOnPreview(),
            
            Textarea::make('Answer')
                ->onlyOnDetail()
                ->alwaysShow()
                ->showOnPreview(),
                 // Show full text only on the detail view            Textarea::make('Answer')->alwaysShow(),
            BelongsTo::make('Client'),
            BelongsTo::make('Bot'),
            Text::make('type'),
            Image::make('Image', 'image_url')
                ->disk('public') // Specify the disk you configured in filesystems.php
                ->path('images') // Specify the directory where photos are stored
                ->rules( 'mimes:jpg,jpeg,png,heic')
                ->canSee(function(){
                    return $this->type==='image';
                }),
                
            
            Audio::make('Audio','audio_url')
                ->disk('public')
                ->path('audio')
                ->preload('auto')
                ->canSee(function(){
                    return $this->type==='audio';
                }),

            Text::make('Audio', function () {
                return '
                    <button onclick="window.open(\'https://xflight.xpertbotacademy.online/storage/' . $this->audio_url . '\', \'_blank\')">Play in New Tab</button>
                ';
            })->asHtml()->canSee(function(){
                return $this->type==='audio';
            }),

            DateTime::make('created_at')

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
        return [
            new BotFilter,
            new ChatType
        ];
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
