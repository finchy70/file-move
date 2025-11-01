<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;

class Move extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:move';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $folders = scandir('/Users/paulfinch/Desktop/Radarr Movies');
        $folders = array_diff($folders, ['.', '..', '.DS_Store']);
        foreach ($folders as $folder) {
            $filenames = scandir('/Users/paulfinch/Desktop/Radarr Movies/'.$folder);
            $files = array_diff($filenames, ['.', '..', '.DS_Store']);
            foreach ($files as $file) {
                if(str_contains($file, '.mkv') || str_contains($file, '.mp4') || str_contains($file, '.flv') || str_contains($file, '.avi') ) {
                    $filename = '/Users/paulfinch/Desktop/Radarr Movies/'.$folder.'/'.$file;
                    rename($filename,'/Volumes/Movies/'.$file);
                    unset($folder);
                }
            }
            array_map('unlink', glob('/Users/paulfinch/Desktop/Radarr Movies/'.$folder.'/*.*'));
            rmdir('/Users/paulfinch/Desktop/Radarr Movies/'.$folder);
        }
    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        $schedule->command(static::class)->everyFiveMinutes();
    }
}
