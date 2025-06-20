<?php

namespace App\Console\Commands;

use App\Models\Bot;
use App\Models\Knowledge;
use Illuminate\Console\Command;

class ImportKnowledge extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'knowledge:import';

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
        $csvFile = storage_path('app/push.csv');
        $botId = 7;

        // Check if the CSV file exists
        if (! file_exists($csvFile)) {
            $this->error("CSV file does not exist at: {$csvFile}");

            return 1;
        }

        // Check if the Bot exists
        $bot = Bot::find($botId);
        if (! $bot) {
            $this->error("Bot with ID {$botId} not found.");

            return 1;
        }

        if (($handle = fopen($csvFile, 'r')) !== false) {
            // Get the header row
            $header = array_map('trim', array_map('strtolower', fgetcsv($handle, 1000, ',')));

            // Validate the CSV headers
            if ($header !== ['question', 'answer']) {
                $this->error('Invalid CSV headers. Expected: question, answer');
                fclose($handle);

                return 1;
            }

            // Begin database transaction
            \DB::beginTransaction();

            try {
                // Process each row
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    [$question, $answer] = $data;

                    if (! $question || ! $answer) {
                        $this->error('Skipping row with missing required data: '.json_encode($data));

                        continue;
                    }

                    // Create a new Question
                    Knowledge::create([
                        'question' => $question,
                        'answer' => $answer,
                        'bot_id' => $bot->id,
                    ]);

                    $this->info("Imported question: {$question}");
                }

                // Commit transaction
                \DB::commit();
                $this->info('Import completed successfully.');

            } catch (\Exception $e) {
                \DB::rollBack();
                $this->error('Import failed: '.$e->getMessage());

                return 1;
            }

            fclose($handle);
        } else {
            $this->error("Failed to open CSV file: {$csvFile}");

            return 1;
        }

        return 0; // Successful execution
    }
}
