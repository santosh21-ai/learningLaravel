<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home', ['jobs' => [
        [
            'title' => 'Laravel Developer',
            'description' => 'We are looking for a Laravel developer to join our team.',
            'salary' => '5000 USD',
        ],
        [
            'title' => 'React Developer',
            'description' => 'We are looking for a React developer to join our team.',
            'salary' => '6000 USD',
        ],
        [
            'title' => 'Vue Developer',
            'description' => 'We are looking for a Vue developer to join our team.',
            'salary' => '5500 USD',
        ],
    ]]);
});


Route::get('/jobs/{id}', function ($id) {
    // dd($id);

    $jobs = [
         [
            'id' => 1,
            'title' => 'Laravel Developer',
            'description' => 'We are looking for a Laravel developer to join our team.',
            'salary' => '5000 USD',
        ],
       [
        'id' => 2,
            'title' => 'React Developer',
            'description' => 'We are looking for a React developer to join our team.',
            'salary' => '6000 USD',
        ],
         [
            'id' => 3,
            'title' => 'Vue Developer',
            'description' => 'We are looking for a Vue developer to join our team.',
            'salary' => '5500 USD',
        ],
    ];

    $job = \Illuminate\Support\Arr::first($jobs, fn($job) => $job['id'] == $id
    
    // function ($job) use ($id) {
    //     return $job['id'] == $id;
    // }
);

    dd($job);
});


Route::get('/about', function () {
    return view('about');
    // return 'This is about page';
});
