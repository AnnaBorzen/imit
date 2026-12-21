<?php

namespace App\Console\Commands;

use App\Services\VkService as Vk;
use Illuminate\Console\Command;

class updateNewsVk extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-news-vk';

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
        Vk::saveDBNewsVk(35670173);
        Vk::saveDBNewsVk(8147056);
        Vk::saveDBNewsVk(133227728);
    }
}
