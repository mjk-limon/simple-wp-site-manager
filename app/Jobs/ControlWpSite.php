<?php

namespace App\Jobs;

use App\Models\WpSite;
use App\Services\PhpSecureShellService;
use App\WpSiteStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ControlWpSite implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public WpSite $site,
        public string $action
    ) {
        //
    }

    public function handle(): void
    {
        $ssh = new PhpSecureShellService($this->site);
        $domain = $this->site->domain;
        $sitePath = "/var/www/html/{$domain}";

        try {
            switch ($this->action) {
                case WpSiteStatus::RUNNING->value:
                    $command = "cd {$sitePath} &&
                        docker compose -p {$domain} up -d";
                    $this->site->status = WpSiteStatus::RUNNING;
                    break;

                case WpSiteStatus::STOPPED->value:
                    $command = "cd {$sitePath} &&
                        docker compose -p {$domain} stop ";
                    $this->site->status = WpSiteStatus::STOPPED;
                    break;

                case WpSiteStatus::FAILED->value:
                    $command = "cd {$sitePath} &&
                        docker compose -p {$domain} down -v &&
                        rm -rf {$sitePath}";
                    $this->site->status = WpSiteStatus::FAILED;
                    break;

                default:
                    throw new \InvalidArgumentException("Invalid command");
            }

            $output = $ssh->execute($command);

            if ($output !== false) {
                $this->site->save();
                return;
            }

            throw new \Exception("Control command failed: {$this->action}");
        } catch (\Exception $e) {
            Log::error("Control failed for {$domain} [{$this->action}]: {$e->getMessage()}");

            $this->site->update(['status' => WpSiteStatus::FAILED]);
            $this->fail($e);
        }
    }
}
