<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create(['name' => 'Client 1', 'ticket_type' => 'vé1', 'events' => json_encode(['sự kiện1', 'sự kiện2']), 'gender' => 'nam']);
        Client::create(['name' => 'Client 2', 'ticket_type' => 'vé2', 'events' => json_encode(['sự kiện2']), 'gender' => 'nữ']);
        Client::create(['name' => 'Client 3', 'ticket_type' => 'vé3', 'events' => json_encode(['sự kiện1', 'sự kiện3']), 'gender' => 'nam']);
        Client::create(['name' => 'Client 4', 'ticket_type' => 'vé1', 'events' => json_encode(['sự kiện3']), 'gender' => 'nữ']);
        Client::create(['name' => 'Client 5', 'ticket_type' => 'vé2', 'events' => json_encode(['sự kiện1', 'sự kiện2', 'sự kiện3']), 'gender' => 'nam']);
    }
}