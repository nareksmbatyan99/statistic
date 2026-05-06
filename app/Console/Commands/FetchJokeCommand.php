<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:fetch-joke')]
#[Description('Fetches a random joke from the official joke API and saves it to the database')]
class FetchJokeCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $response = \Illuminate\Support\Facades\Http::get('https://official-joke-api.appspot.com/random_joke');
            
            if ($response->successful()) {
                $data = $response->json();
                
                \App\Models\Joke::create([
                    'type' => $data['type'] ?? null,
                    'setup' => $data['setup'] ?? null,
                    'punchline' => $data['punchline'] ?? null,
                    'external_id' => $data['id'] ?? null,
                ]);
                
                $this->info('Joke fetched and saved successfully.');
            } else {
                $this->error('Failed to fetch joke. API returned status: ' . $response->status());
            }
        } catch (\Exception $e) {
            $this->error('Exception occurred: ' . $e->getMessage());
        }
    }
}
