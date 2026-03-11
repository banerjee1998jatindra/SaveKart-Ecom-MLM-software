<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CircleCode;

class CircleCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['state' => 'Andaman And Nicobar', 'circle_code' => null],
            ['state' => 'Andhra Pradesh', 'circle_code' => 13],
            ['state' => 'Arunachal Pradesh', 'circle_code' => null],
            ['state' => 'Assam', 'circle_code' => 24],
            ['state' => 'Bihar', 'circle_code' => 17],
            ['state' => 'Chandigarh', 'circle_code' => null],
            ['state' => 'Chhattisgarh', 'circle_code' => 27],
            ['state' => 'Dadra Nagar Haveli', 'circle_code' => null],
            ['state' => 'Daman And Diu', 'circle_code' => null],
            ['state' => 'Goa', 'circle_code' => null],
            ['state' => 'Gujarat', 'circle_code' => 12],
            ['state' => 'Haryana', 'circle_code' => 20],
            ['state' => 'Himachal Pradesh', 'circle_code' => 21],
            ['state' => 'Jammu And Kashmir', 'circle_code' => 25],
            ['state' => 'Jharkhand', 'circle_code' => 22],
            ['state' => 'Karnataka', 'circle_code' => 9],
            ['state' => 'Kerala', 'circle_code' => 14],
            ['state' => 'Lakshadweep', 'circle_code' => null],
            ['state' => 'Madhya Pradesh', 'circle_code' => 16],
            ['state' => 'Maharashtra', 'circle_code' => 4],
            ['state' => 'Manipur', 'circle_code' => null],
            ['state' => 'Meghalaya', 'circle_code' => null],
            ['state' => 'Mizoram', 'circle_code' => null],
            ['state' => 'Nagaland', 'circle_code' => null],
            ['state' => 'New Delhi', 'circle_code' => null],
            ['state' => 'Orissa', 'circle_code' => 23],
            ['state' => 'Pondicherry', 'circle_code' => null],
            ['state' => 'Punjab', 'circle_code' => 1],
            ['state' => 'Rajasthan', 'circle_code' => 18],
            ['state' => 'Sikkim', 'circle_code' => null],
            ['state' => 'Tamil Nadu', 'circle_code' => 8],
            ['state' => 'Tripura', 'circle_code' => null],
            ['state' => 'Uttar Pradesh East', 'circle_code' => 10],
            ['state' => 'Uttaranchal', 'circle_code' => null],
            ['state' => 'West Bengal', 'circle_code' => 2],
            ['state' => 'Uttar Pradesh West', 'circle_code' => 11],
            ['state' => 'Mumbai', 'circle_code' => 3],
            ['state' => 'Delhi', 'circle_code' => 5],
            ['state' => 'Chennai', 'circle_code' => 7],
            ['state' => 'North East', 'circle_code' => 26],
            ['state' => 'Kolkata', 'circle_code' => 6],
        ];

        foreach ($data as $row) {
            CircleCode::updateOrCreate(
                ['state' => $row['state']],
                $row
            );
        }
    }
}
