<?php

namespace App\Console\Commands;

use App\Services\Mirror;
use Illuminate\Console\Command;

class PushMirror extends Command
{
    protected $signature = 'tera:mirror-push {--dry : Print the payload size instead of sending it}';

    protected $description = 'Push the full directory snapshot to the Tera mirror host';

    public function handle(): int
    {
        if (! Mirror::enabled()) {
            $this->warn('Mirror is off: set TERA_MIRROR_ENABLED and TERA_MIRROR_CREDENTIALS in .env first.');

            return self::FAILURE;
        }

        if ($this->option('dry')) {
            $json = json_encode(Mirror::snapshot(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $this->info('Payload: '.strlen((string) $json).' bytes');

            return self::SUCCESS;
        }

        if (Mirror::push()) {
            $this->info('Mirror updated.');

            return self::SUCCESS;
        }

        $this->error('Mirror push failed. See storage/logs/laravel.log.');

        return self::FAILURE;
    }
}
