<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
$students =[

    [
        'name'=>'Fatima Sheikh',
        'email'=> 'fatima@gmail.com'

    ],
    [
        'name'=>'Fatima',
        'email'=> 'fatima101@gmail.com'

    ],
    [
        'name'=>'fizz ',
        'email'=> 'fizz101@gmail.com'
    ]
];
student::create([
        'name'=>'Shagufta Munir',
        'email'=> 'shagufta.munir@numl.edu.pk'
    ]);
    }
}
