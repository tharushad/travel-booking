<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Market;
use App\Models\Agent;

class MarketSeeder extends Seeder
{
    public function run()
    {
        $indianMarket = Market::create(['name' => 'Indian Market', 'code' => 'IND']);
        $ukMarket = Market::create(['name' => 'UK Market', 'code' => 'UK']);

        Agent::create(['market_id' => $indianMarket->id, 'name' => 'Travel Agent A', 'contact_person' => 'Rahul']);
        Agent::create(['market_id' => $indianMarket->id, 'name' => 'Travel Agent B', 'contact_person' => 'Priya']);
        Agent::create(['market_id' => $ukMarket->id, 'name' => 'London Travels', 'contact_person' => 'John']);
    }
}
