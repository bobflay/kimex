<?php

namespace App\Nova;

use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Http\Request;
use Str;

class ObjectItem extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\ObjectItem::class;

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
        'id', 'name'
    ];

    public static $group='Restaurants';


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
                ->rules('required', 'max:255'),

            // File upload field for .zip files that are stored as .usdz files in public/3dobjects
            File::make('Path')
                ->rules('required') // No mime type check, allows zip
                ->store(function (Request $request, $model) {
                    // Get the original filename without the extension
                    $filenameWithoutExtension = pathinfo($request->file('path')->getClientOriginalName(), PATHINFO_FILENAME);

                    // Generate a unique filename with .usdz extension
                    $usdzFilename = Str::slug($filenameWithoutExtension) . '.usdz';

                    // Store the file in the public/3dobjects directory with the .usdz extension
                    return $request->file('path')->storeAs(
                        '3dobjects', $usdzFilename, 'public'
                    );
                })
                ->path('3dobjects') // Specify the directory where files are stored
                ->prunable(),

            // Read-only created_at and updated_at fields
            Text::make('Created At', 'created_at')->exceptOnForms(),
            Text::make('Updated At', 'updated_at')->exceptOnForms(),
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