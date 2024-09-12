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
            Text::make('Question')
            ->displayUsing(function ($text) {
                return Str::limit($text, 100);
            }),            
            Textarea::make('Answer')->alwaysShow(),
            BelongsTo::make('Client'),
            BelongsTo::make('Bot'),
            Text::make('type'),
            Image::make('Image', 'image_url')
                ->disk('public') // Specify the disk you configured in filesystems.php
                ->path('images') // Specify the directory where photos are stored
                ->rules( 'mimes:jpg,jpeg,png,heic'),


            Text::make('Audio', function () {
                return '
                    <button onclick="window.open(\'https://xflight.xpertbotacademy.online/storage/' . $this->audio_url . '\', \'_blank\')">Play in New Tab</button>
                ';
            })->asHtml(),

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
