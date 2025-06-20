<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssistantThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'wa_id',
        'bot_id', 
        'thread_id',
        'last_activity'
    ];

    protected $casts = [
        'last_activity' => 'datetime'
    ];

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    public static function getOrCreateThread($waId, $botId, $openAiAssistant)
    {
        // Find existing thread
        $assistantThread = self::where('wa_id', $waId)
                               ->where('bot_id', $botId)
                               ->first();

        if (!$assistantThread) {
            // Create new thread via OpenAI
            $threadId = $openAiAssistant->createThread();
            
            // Store in database
            $assistantThread = self::create([
                'wa_id' => $waId,
                'bot_id' => $botId,
                'thread_id' => $threadId
            ]);
            
            \Log::info("Created new thread for user", [
                'wa_id' => $waId,
                'bot_id' => $botId, 
                'thread_id' => $threadId
            ]);
        } else {
            // Update last activity
            $assistantThread->touch('last_activity');
            
            \Log::info("Using existing thread for user", [
                'wa_id' => $waId,
                'bot_id' => $botId,
                'thread_id' => $assistantThread->thread_id
            ]);
        }

        return $assistantThread->thread_id;
    }
}
