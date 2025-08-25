<?php

namespace App\Commands;

use App\Application;
use App\Telegram\TelegramApiImpl;

class TgMessagesCommand extends Command
{
    protected Application $app;

    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    function run(array $options = []): void
    {
        $token = $this->app->env('TELEGRAM_TOKEN');
        
        if ($token === null) {
            echo json_encode(['error' => 'TELEGRAM_TOKEN not set']);
            return;
        }
        
        $tgApi = new TelegramApiImpl($token);
        echo json_encode($tgApi->getMessages(0));
    }
}