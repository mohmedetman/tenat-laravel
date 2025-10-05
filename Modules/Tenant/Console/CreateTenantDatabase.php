<?php

namespace Modules\Tenant\Console;

use Illuminate\Console\Command;
use Modules\Tenant\Helpers\TenantHelper;
use PDO;
use PDOException;

class CreateTenantDatabase extends Command
{
    protected $signature = 'db:create {name}';
    protected $description = 'Create a new database';

    public function handle()
    {
        $this->info("***************** Console Command ********************");
        $database = $this->argument('name');
        $dbConnection = config()->get('database.connections.mysql');
        $dbHost = $dbConnection['host'];
        $localUsername = $dbConnection['username'];
        $pdo = TenantHelper::getRootDatabasePDO();

        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS $database");
            $pdo->exec("USE $database");
            // $pdo->exec("GRANT ALL PRIVILEGES ON $database.* TO $localUsername@'$dbHost'"); // added privileges from server sql users
            // $pdo->exec('FLUSH PRIVILEGES');

            $this->info("Database {$database} created successfully.");

        } catch (PDOException $e) {
            $pdo->exec('DROP DATABASE IF EXISTS ' . $database);
            $this->error("Error: " . $e->getMessage());
        } finally {
            $pdo = null;
        }
    }
}
