<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OpenAi;
use App\Models\Restaurant;
use Log;

class ChatController extends Controller
{

    protected $openai;
    protected $restaurant_id;
    protected $message;

    public function __construct(OpenAi $openai)
    {
        // $this->middleware('auth:sanctum');
        $this->openai = $openai;
        $this->restaurant_id = null;
        $this->message = null;
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'restaurant_id' => 'required',
        ]);

        Log::info("session id: " . session()->getId());

        $this->message = $request->message;
        $this->restaurant_id = $request->restaurant_id;

        $prompt = $this->getPrompt();

        $response = $this->openai->getResponse($prompt);
        
        
        return response()->json([
            'response' => $response,
        ]);
    }

    public function getPrompt()
    {
        $restaurant = Restaurant::find($this->restaurant_id);

        $menu = $restaurant->bot->menus->first();
        $items = $menu->menuItems;
        $items_csv = $items->map(function($item){
            $imageUrls = $item->media()->where('type', 'photo')->pluck('url')->toArray();
            //for each url add the following prefix ''https://xpertbot.online/storage/'.
            $imageUrls = array_map(function($url){
                return 'https://xpertbot.online/storage/' . $url;
            }, $imageUrls);
            $images = implode('|', $imageUrls); // Concatenate image URLs with a separator
            return implode(',', array_merge($item->only(['name', 'price', 'calories', 'description']), ['images' => $images]));
        })->implode("\n");

        $opening_hours = $restaurant->opening_hours;
        $location = $restaurant->location . ', ' . $restaurant->village . ', ' . $restaurant->country;
        $map = 'https://maps.google.com/?q=' . $restaurant->latitude . ',' . $restaurant->longitude;
        $phone = $restaurant->phone_numbers;

        $prompt = "You are a restaurant bot assistant. 
                  The restuarant name is $restaurant->name.
                  The restaurant is located at $location. 
                  The opening hours are $opening_hours. 
                  The phone number is $phone. 
                  You can view the menu here: $items_csv. 
                  You can find the location on the map here: $map. 
                  The user says: $this->message
                  if menu_item image is availabe send it to the user";
        
        return $prompt;


    }


}
