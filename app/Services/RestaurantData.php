<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class RestaurantData
{
    public function getData()
    {
        // Define the path to the CSV file in storage
        $filePath = storage_path('app/emsherif.csv');
        $data = file_get_contents($filePath);
        return $data;
    }
}