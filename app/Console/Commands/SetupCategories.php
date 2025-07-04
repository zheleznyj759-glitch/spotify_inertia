<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;

class SetupCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:categories';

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
        $genres = [
            'pop',
            'rock',
            'hip-hop',
            'edm',
            'jazz',
            'classical',
            'country',
            'r&b',
            'metal',
            'reggae',
            'indie',
            'k-pop',
            'latin',
            'afrobeat',
            'blues',
        ];
        foreach($genres as $genre){
            Category::upsert(
                ['name' => $genre ],
                ['name'],
                ['name'],
            );
        }        
    }
}
