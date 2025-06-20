<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RestaurantAssistantService;
use App\Models\Bot;

class SetupRestaurantAssistant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assistant:setup {bot_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup OpenAI Assistant with Vector Store for restaurant bot';

    protected $restaurantAssistant;

    public function __construct(RestaurantAssistantService $restaurantAssistant)
    {
        parent::__construct();
        $this->restaurantAssistant = $restaurantAssistant;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botId = $this->argument('bot_id');
        
        if ($botId) {
            $this->setupBot($botId);
        } else {
            $bots = Bot::whereNull('assistant_id')->get();
            
            if ($bots->isEmpty()) {
                $this->info('No bots found without assistant setup.');
                return;
            }

            foreach ($bots as $bot) {
                $this->setupBot($bot->id);
            }
        }
    }

    private function setupBot($botId)
    {
        try {
            $bot = Bot::find($botId);
            if (!$bot) {
                $this->error("Bot with ID {$botId} not found.");
                return;
            }

            $this->info("Setting up assistant for bot: {$bot->name} (ID: {$botId})");
            
            $assistantId = $this->restaurantAssistant->setupRestaurantAssistant($botId);
            
            $this->info("✓ Assistant setup completed!");
            $this->info("Assistant ID: {$assistantId}");
            
        } catch (\Exception $e) {
            $this->error("Failed to setup assistant for bot {$botId}: " . $e->getMessage());
        }
    }
}
