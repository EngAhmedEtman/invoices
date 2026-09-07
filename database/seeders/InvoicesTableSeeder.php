<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class InvoicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::table('invoices')->delete();
        $faker = \Faker\Factory::create();

        $users = User::pluck('id');

if ($users->isEmpty()) {
    $this->command->error('No users found, please seed users first.');
    return;
}


        for ($i = 0; $i < 10; $i++) {
            $user_id = $users->random();
            $amount_collection = $faker->numberBetween(1000, 20000);
            $amount_commission = $amount_collection * 0.10;
            $discount = $faker->numberBetween(0, 500);
            $rate_vat = '5%';
            $value_vat = ($amount_collection + $amount_commission - $discount) * 0.05;
            $total = ($amount_collection + $amount_commission - $discount) + $value_vat;

            $status_type = $faker->randomElement([1, 2, 3]);
            $status = match($status_type) {
                1 => 'مدفوعة',
                2 => 'غير مدفوعة',
                3 => 'مدفوعة جزئيا',
            };
            $payment_date = $status_type == 2 ? null : $faker->date();

            \Illuminate\Support\Facades\DB::table('invoices')->insert([
                  'user_id' => $user_id,
                'invoice_number' => $faker->unique()->bothify('INV-####'),
                'invoice_Date' => $faker->date(),
                'Due_date' => $faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
                'product' => $faker->word,
                'section_id' => 1, // Assuming section 1 exists
                'Amount_collection' => $amount_collection,
                'Amount_Commission' => $amount_commission,
                'Discount' => $discount,
                'Value_VAT' => $value_vat,
                'Rate_VAT' => $rate_vat,
                'Total' => $total,
                'Status' => $status,
                'Value_Status' => $status_type,
                'note' => $faker->sentence,
                'Payment_Date' => $payment_date,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
