<?php 

namespace App\Services;

interface BotHandlerInterface
{
    public function handleConversation($value, $accessToken, $phoneNumberId);
}