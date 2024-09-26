<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\Textarea;
// use Laravel\Nova\Fields\Json;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\MorphTo;

class Media extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Media::class;

    /**
     * The single value that should be used to represent the resource.
     *
     * @var string
     */
    public static $title = 'type';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'type',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        $fields = [
            ID::make()->sortable(),

            MorphTo::make('Mediable')->types([
                MenuItem::class,
            ])->searchable(),

            Select::make('Type')
                ->options([
                    'photo' => 'Photo',
                    'video' => 'Video',
                    'audio' => 'Audio',
                    'pdf'   => 'PDF',
                ])
                ->sortable()
                ->rules('required')
                ->displayUsingLabels(),
        ];

        // Dynamically add the correct media field based on the type
        if ($this->type === 'photo') {
            $fields[] = Image::make('Media File', 'url')
                ->rules('required', 'image')
                ->creationRules('unique:media,url')
                ->updateRules('unique:media,url,{{resourceId}}');
        } else {
            $fields[] = File::make('Media File', 'url')
                ->rules('required')
                ->creationRules('unique:media,url')
                ->updateRules('unique:media,url,{{resourceId}}');
        }

        $fields[] = Textarea::make('Metadata', 'metadata')
            ->rules('nullable')
            ->hideFromIndex();

        return $fields;
    
    }

    /**
     * Conditionally display the appropriate media field based on the type.
     *
     * @return \Laravel\Nova\Fields\Field
     */
    protected function dynamicMediaField()
    {
        return function () {
            $type = $this->type ?? request()->input('type'); // Determine the type

            if ($type === 'photo') {
                return Image::make('Media File', 'url') // Image field for photos
                    ->rules('required', 'image')
                    ->creationRules('unique:media,url')
                    ->updateRules('unique:media,url,{{resourceId}}');
            }

            return File::make('Media File', 'url') // File field for videos, audios, PDFs
                ->rules('required')
                ->creationRules('unique:media,url')
                ->updateRules('unique:media,url,{{resourceId}}');
        };
    }

    /**
     * Get the cards available for the request.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [];
    }
}