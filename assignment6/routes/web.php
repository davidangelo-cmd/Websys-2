<?php

use Illuminate\Support\Facades\Route;

Route::get('/student/{id}/{name}', function ($id, $name) {
    return view('system', [
        'page' => 'student',
        'id' => $id,
        'name' => $name
    ]);
});

Route::get('/course/{course}/{year?}', function ($course, $year = 'Not Provided') {
    return view('system', [
        'page' => 'course',
        'course' => $course,
        'year' => $year
    ]);
});

Route::get('/ojt/{company}/{city}/{allowance?}', function ($company, $city, $allowance = 'No') {
    return view('system', [
        'page' => 'ojt',
        'company' => $company,
        'city' => $city,
        'allowance' => $allowance
    ]);
});

Route::get('/event/{event}/{participant}/{year}', function ($event, $participant, $year) {
    return view('system', [
        'page' => 'event',
        'event' => $event,
        'participant' => $participant,
        'year' => $year
    ]);
});
