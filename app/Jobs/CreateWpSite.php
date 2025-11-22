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
        $sitePath = "/var/www/html/{$domain}";

        try {
            $ssh->execute("mkdir -p {$sitePath}");

            $dockerComposeContent = $ssh->generateDockerCompose();

            $ssh->uploadFile("{$sitePath}/docker-compose.yml", $dockerComposeContent);

            $command = "cd {$sitePath} &&
                docker compose -f docker-compose.yml -p {$domain} up -d";
            $output = $ssh->execute($command);

            Log::info($output);

            if ($output === false) {
                throw new \Exception(json_encode($output));
            }

            $monitorScriptContent = $ssh->generateMonitoringBashScript();
            $ssh->uploadFile("{$sitePath}/monitor.sh", $monitorScriptContent);

            $command = "chmod a+x {$sitePath}/monitor.sh";
            $ssh->execute($command);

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
