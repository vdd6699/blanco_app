<?php

namespace App\Console\Commands\System;

use Illuminate\Console\Command;

class SetupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:setup-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize database and run required seeders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            \Artisan::call('migrate:fresh');
            \Artisan::call('db:seed');
            \Artisan::call('passport:client', [
                '--personal' => true,
                '--name' => 'Blancofloral',
                '--provider' => 'users'
            ]);

            $sql_script = file_get_contents(storage_path('app/databases/default_mysql_database.sql'));
            \DB::unprepared($sql_script);

            $this->components->info('Database setup completed.');
        } catch (\Exception $e) {
            $this->components->error($e->getMessage());
        }
    }
}
