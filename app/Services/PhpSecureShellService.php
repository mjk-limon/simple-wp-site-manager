<?php

namespace App\Services;

use App\Models\WpSite;
use phpseclib3\Net\SSH2;

class PhpSecureShellService
{
    public function __construct(
        protected WpSite $site,
        protected $sshConnection = null,
    ) {
        $this->sshConnection = $this->connect();
    }

    private function connect()
    {
        $ssh = new SSH2($this->site->server_ip, $this->site->server_port);

        if (!$ssh->login($this->site->server_user, $this->site->server_password)) {
            throw new \Exception('SSH Login Failed');
        }

        return $ssh;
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
        $sftp = $this->sshConnection->sftp();

        return $sftp->put($remotePath, $content);
    }

    public function generateDockerCompose(): string
    {
        $domain = $this->site->domain;
        $dbName = $this->site->db_name;
        $dbUser = $this->site->db_user;
        $dbPass = $this->site->db_password;

        return <<<YAML
version: "3"
services:
  {$domain}_db:
    image: mysql:latest
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: MySQLRootPassword
      MYSQL_DATABASE: {$dbName}
      MYSQL_USER: {$dbUser}
      MYSQL_PASSWORD: {$dbPass}

  {$domain}_wordpress:
    depends_on:
      - db
    image: wordpress:latest
    restart: always
    ports:
      - "80:80"
    environment:
      WORDPRESS_DB_HOST: {$domain}_db:3306
      WORDPRESS_DB_USER: {$dbUser}
      WORDPRESS_DB_PASSWORD: {$dbPass}
      WORDPRESS_DB_NAME: {$dbName}
    volumes:
      - "./:/var/www/html"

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
}
