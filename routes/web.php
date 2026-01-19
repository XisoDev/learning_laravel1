<?php

use App\Models\LgOrg\Division;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/list',function(){
	$divisions = Division::with('departments.corporations')->get();

    return view('some_file', [
        'b' => 'hihihihihihi',
        'a' => $divisions
    ]);
});
