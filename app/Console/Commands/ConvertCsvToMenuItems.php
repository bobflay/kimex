<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MenuItem;
use App\Models\Menu;
use Storage;

class ConvertCsvToMenuItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'csv:menuItems';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $csvFile = storage_path('app/septtable.csv');
        $menuId = 4;

        // Check if the Menu exists
        $menu = Menu::find($menuId);
        if (!$menu) {
            $this->error("Menu with ID {$menuId} not found.");
            return 1;
        }


        $path = $csvFile;
        if (($handle = fopen($path, 'r')) !== false) {
            // Get the header row
            $header = fgetcsv($handle, 1000, ",");

            // Validate the CSV headers
            if ($header !== ['Item', 'Price (FCFA)', 'Calories (kcal)', 'Description']) {
                $this->error('Invalid CSV headers. Expected: Item, Price (FCFA), Calories (kcal), Description.');
                fclose($handle);
                return 1;
            }

            // Process each row
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                // Map the CSV columns to the MenuItem fields
                [$itemName, $price, $calories, $description] = $data;

                // Validate required fields
                if (!$itemName || !$price) {
                    $this->error("Skipping row with missing required data: " . json_encode($data));
                    continue;
                }

                // Create a new MenuItem
                MenuItem::create([
                    'menu_id' => $menu->id,
                    'name' => $itemName,
                    'price' => floatval($price), // Convert price to float
                    'calories' => intval($calories), // Convert calories to integer
                    'description' => $description,
                ]);

                $this->info("Imported item: {$itemName}");
            }

            // Close the file handle
            fclose($handle);

            $this->info('Import completed successfully.');
        } else {
            $this->error("Failed to open CSV file: {$path}");
            return 1;
        }

    }
}
