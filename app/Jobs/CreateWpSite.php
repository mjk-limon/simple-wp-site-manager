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

class CreateWpSite implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private WpSite $site
    ) {
        //
    }

    public function handle(): void
    {
        $ssh = new PhpSecureShellService($this->site);
        $domain = $this->site->domain;
        $sitePath = "/var/www/{$domain}";

        try {
            $ssh->execute("mkdir -p {$sitePath}");

            $dockerComposeContent = $ssh->generateDockerCompose();

            $uploadSuccess = $ssh->uploadFile("{$sitePath}/docker-compose.yml", $dockerComposeContent);

            if ($uploadSuccess === false) {
                throw new \Exception("Failed to upload docker-compose.yml to remote server.");
            }

            $command = "cd {$sitePath} &&
                docker compose -f docker-compose.yml up -d --project-name {$domain}";
            $output = $ssh->execute($command);

            if ($output === false) {
                throw new \Exception(json_encode($output));
            }

            $this->site->update([
                'status' => WpSiteStatus::RUNNING,
                'container_id' => "{$domain}_wp_container_123",
            ]);
        } catch (\Exception $e) {
            Log::error("{$domain} initialization failed. " . $e->getMessage());

            $this->site->update(['status' => WpSiteStatus::FAILED]);
            $this->fail($e);
        }
    }
}
