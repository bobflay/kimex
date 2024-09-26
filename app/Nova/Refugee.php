<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\File;

class Refugee extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Refugee::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'full_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'full_name', 'unique_id'
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Full Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Date::make('Date of Birth')
                ->rules('required', 'date'),

            Select::make('Gender')
                ->options([
                    'male' => 'Male',
                    'female' => 'Female',
                    'other' => 'Other',
                ])
                ->rules('required'),

            Text::make('Nationality')
                ->sortable()
                ->rules('nullable', 'max:255'),

            Text::make('Location')
                ->sortable()
                ->rules('nullable', 'max:255'),

            Text::make('Contact Number')
                ->rules('nullable', 'max:255'),

            Text::make('Emergency Contact')
                ->rules('nullable', 'max:255'),

            Textarea::make('Health Info')
                ->rules('nullable'),

            Number::make('Dependents Count')
                ->rules('nullable', 'min:0'),

            Textarea::make('Dependents Details')
                ->rules('nullable'),

            Textarea::make('Aid Required')
                ->rules('nullable'),

            File::make('Photo Path', 'photo_path')
                ->disk('public')
                ->nullable()
                ->rules('nullable'),

            Text::make('Unique ID')
                ->sortable()
                ->rules('required', 'max:255')
                ->creationRules('unique:refugees,unique_id')
                ->updateRules('unique:refugees,unique_id,{{resourceId}}'),

            Date::make('Created At')
                ->onlyOnDetail(),

            Date::make('Updated At')
                ->onlyOnDetail(),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}