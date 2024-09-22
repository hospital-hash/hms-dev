<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiUser;

class ApiUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('api_users')->insert([
        //     'name' => "NMC",
        //     'auth_id' => 'Xfdffe56bc2b864d8b89ea43bc301e240c0Qw',
        //     'secret_key' =>'d1mhXcTfns0Wx',
        //     'email'=> 'nmc@gmail.com',
        //     'password'=>Hash::make('d1mhXcTfns0Wx'),
        // ]);
        $data['name'] = "NMC";
        $data['auth_id'] = 'Xfdffe56bc2b864d8b89ea43bc301e240c0Qw';
        $data['secret_key'] = 'd1mhXcTfns0Wx';
        $data['email'] = 'nmc@gmail.com';
        $data['password']= bcrypt('d1mhXcTfns0Wx');
        ApiUser::create($data);
        
    }
}
