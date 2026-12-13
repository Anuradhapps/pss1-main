<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearLog extends Command
{
    protected $signature = 'log:clear';
    protected $description = 'empty error log';

    public function handle()
    {
        $logPath = storage_path('logs/laravel.log');
        if (file_exists($logPath)) {
            $f = fopen($logPath, "r+");
            if ($f !== false) {
                ftruncate($f, 0);
                fclose($f);
            }
        }

        $this->comment('Logged cleared');
    }
}
