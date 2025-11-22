<?php

namespace App\Services;

use App\Models\WpSite;
use phpseclib3\Net\SSH2;
use phpseclib3\Net\SFTP;

class PhpSecureShellService
{
    public function __construct(
        protected WpSite $site,
        protected ?SSH2 $sshConnection = null,
        protected ?SFTP $sftpConnection = null,
    ) {
        $this->connect();
    }

    private function connect()
    {
        $this->sshConnection = new SSH2($this->site->server_ip, $this->site->server_port);

        if (!$this->sshConnection->login($this->site->server_user, $this->site->server_password)) {
            throw new \Exception('SSH Login Failed');
        }

        $this->sftpConnection = new SFTP($this->site->server_ip, $this->site->server_port);

        if (!$this->sftpConnection->login($this->site->server_user, $this->site->server_password)) {
            throw new \Exception('SSH Login Failed');
        }
    }

    public function execute(string $command): array|bool
    {
        $output = $this->sshConnection->exec($command);

        if ($this->sshConnection->getExitStatus() !== 0) {
            return false;
        }

        return explode("\n", trim($output));
    }

    public function uploadFile(string $remotePath, string $content): bool
    {
        return $this->sftpConnection->put($remotePath, $content);
    }

    public function generateDockerCompose(): string
    {
        $domain = $this->site->domain;
        $dbName = $this->site->db_name;
        $dbUser = $this->site->db_user;
        $dbPass = $this->site->db_password;

        return <<<YAML
services:
  {$domain}_db:
    image: mysql:8.0
    command: --default-authentication-plugin=mysql_native_password
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: {$dbPass}
      MYSQL_DATABASE: {$dbName}
      MYSQL_USER: {$dbUser}
      MYSQL_PASSWORD: {$dbPass}
    volumes:
      - mysql:/var/lib/mysql

  {$domain}_wordpress:
    depends_on:
      - {$domain}_db
    image: wordpress:latest
    restart: always
    ports:
      - "80:80"
    environment:
      WORDPRESS_DB_HOST: {$domain}_db
      WORDPRESS_DB_USER: {$dbUser}
      WORDPRESS_DB_PASSWORD: {$dbPass}
      WORDPRESS_DB_NAME: {$dbName}
    volumes:
      - "./wp-content:/var/www/html/wp-content"

  {$domain}_phpmyadmin:
    image: phpmyadmin/phpmyadmin
    restart: always
    ports:
      - "8080:80"
    environment:
      PMA_HOST: {$domain}_db
      PMA_USER: {$dbUser}
      PMA_PASSWORD: {$dbPass}

volumes:
  mysql: {}
YAML;
    }

    public function generateMonitoringBashScript()
    {
        $domain = $this->site->domain;
        $apiUrl = url('/api/v1/monitor-status');

        return <<<BASH
#!/bin/bash

LOG_FILE="/var/log/docker-monitor.log"
API_URL="{$apiUrl}"

log() {
  echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" | sudo tee -a \$LOG_FILE
}

log "Starting container status check..."

CONTAINER_NAMES=\$(docker ps --format "{{.Names}}" | grep "{$domain}_wordpress")
SITE_STATUS="3"
LOG_MSG="Container not found."

if [ -z "\$CONTAINER_NAMES" ]; then
  log "No WordPress containers found running."
fi

for CONTAINER in \$CONTAINER_NAMES; do
  STATUS=\$(docker inspect --format='{{.State.Status}}' \$CONTAINER 2>/dev/null)

  if [ "\$STATUS" == "running" ]; then
    SITE_STATUS="1"
    LOG_MSG="Container is running."
  elif [ "\$STATUS" == "exited" ] || [ "\$STATUS" == "created" ]; then
    SITE_STATUS="2"
    LOG_MSG="Container is stopped/exited."
  fi
done

RESPONSE=\$(curl -s -X POST \$API_URL \
    -H "Content-Type: application/json" \
    -d "{
        \"domain\": \"{$domain}\",
        \"status\": \"\$SITE_STATUS\",
        \"log_message\": \"\$LOG_MSG\"
    }")

log "API Response: \$RESPONSE"

log "Status check complete."
BASH;
    }
}
