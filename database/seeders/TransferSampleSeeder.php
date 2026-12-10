<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferSampleSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('customers')->exists()) {
            return;
        }

        $seededAt = now();

        $aliceId = DB::table('customers')->insertGetId([
            'name' => 'Alice Moyo',
            'email' => 'alice@example.com',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        $brianId = DB::table('customers')->insertGetId([
            'name' => 'Brian Ncube',
            'email' => 'brian@example.com',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        DB::table('customers')->insert([
            'name' => 'Carol Dube',
            'email' => 'carol@example.com',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        $tendaiId = DB::table('recipients')->insertGetId([
            'customer_id' => $aliceId,
            'name' => 'Tendai Moyo',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        $faraiId = DB::table('recipients')->insertGetId([
            'customer_id' => $aliceId,
            'name' => 'Farai Moyo',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        $nyashaId = DB::table('recipients')->insertGetId([
            'customer_id' => $brianId,
            'name' => 'Nyasha Ncube',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        $kudaId = DB::table('recipients')->insertGetId([
            'customer_id' => $brianId,
            'name' => 'Kuda Ncube',
            'created_at' => $seededAt,
            'updated_at' => $seededAt,
        ]);

        DB::table('transfers')->insert([
            [
                'customer_id' => $aliceId,
                'recipient_id' => $tendaiId,
                'amount' => '50.00',
                'fee' => '2.00',
                'total' => '52.00',
                'status' => 'PENDING',
                'created_at' => now()->subHours(2),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $aliceId,
                'recipient_id' => $faraiId,
                'amount' => '200.00',
                'fee' => '6.00',
                'total' => '206.00',
                'status' => 'PAID',
                'created_at' => now()->subDays(5),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $aliceId,
                'recipient_id' => $tendaiId,
                'amount' => '100.00',
                'fee' => '3.00',
                'total' => '103.00',
                'status' => 'FAILED',
                'created_at' => now()->subDays(4),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $aliceId,
                'recipient_id' => $faraiId,
                'amount' => '75.00',
                'fee' => '2.25',
                'total' => '77.25',
                'status' => 'CANCELLED',
                'created_at' => now()->subDays(3),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $aliceId,
                'recipient_id' => $tendaiId,
                'amount' => '250.00',
                'fee' => '7.50',
                'total' => '257.50',
                'status' => 'PAID',
                'created_at' => now()->subDays(6),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $brianId,
                'recipient_id' => $nyashaId,
                'amount' => '500.00',
                'fee' => '15.00',
                'total' => '515.00',
                'status' => 'PENDING',
                'created_at' => now()->subHours(4),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $brianId,
                'recipient_id' => $kudaId,
                'amount' => '130.00',
                'fee' => '3.90',
                'total' => '133.90',
                'status' => 'PAID',
                'created_at' => now()->subDays(2),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $brianId,
                'recipient_id' => $nyashaId,
                'amount' => '80.00',
                'fee' => '2.40',
                'total' => '82.40',
                'status' => 'FAILED',
                'created_at' => now()->subDays(3),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $brianId,
                'recipient_id' => $kudaId,
                'amount' => '40.00',
                'fee' => '2.00',
                'total' => '42.00',
                'status' => 'CANCELLED',
                'created_at' => now()->subDays(5),
                'updated_at' => $seededAt,
            ],
            [
                'customer_id' => $brianId,
                'recipient_id' => $nyashaId,
                'amount' => '300.00',
                'fee' => '9.00',
                'total' => '309.00',
                'status' => 'PAID',
                'created_at' => now()->subDays(7),
                'updated_at' => $seededAt,
            ],
        ]);
    }
}
