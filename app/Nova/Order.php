<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Order extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Order>
     */
    public static $model = \App\Models\Order::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'customer_name', 'customer_phone', 'wa_id',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('Bot'),

            Text::make('Customer Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Customer Phone')
                ->sortable()
                ->rules('required', 'max:20'),

            Text::make('WhatsApp ID', 'wa_id')
                ->sortable()
                ->rules('required', 'max:50'),

            Select::make('Status')
                ->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'preparing' => 'Preparing',
                    'ready' => 'Ready',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ])
                ->displayUsingLabels()
                ->sortable(),

            Number::make('Total Amount')
                ->step(0.01)
                ->sortable(),

            Textarea::make('Delivery Address')
                ->alwaysShow(),

            Textarea::make('Special Instructions')
                ->alwaysShow(),

            DateTime::make('Estimated Delivery Time')
                ->sortable(),

            HasMany::make('Order Items', 'orderItems', OrderItem::class),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
