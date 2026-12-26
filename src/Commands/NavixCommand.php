<?php

namespace Abolaradev\Navix\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class NavixCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'navix:install';

    /**
     * The console command description.
     */
    protected $description = 'Install the Navix navigation configuration file into the application.';

    public function handle(): int
    {
        $this->components->task('Publishing Navigation File', function () {
            $navigation = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'stubs';

            $files = File::files($navigation);

            foreach ($files as $file) {
                $fileName = $file->getFilename();
                $filePath = $file->getPathname();

                $stub = File::get($filePath);

                $navigationPath = Str::of($fileName)
                    ->start(base_path('routes\\'))
                    ->remove('.stub');

                File::put($navigationPath, $stub);
            }
        });

        $this->newLine();

        $this->components->info('Navix has been successfully installed.');

        return self::SUCCESS;
    }
}
