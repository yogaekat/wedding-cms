<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Tnd\Wedding\Models\Presence;

Route::prefix('api/v1')->group(function (){
    // Presence
    Route::get('presence', function (Request $request) {
        $presence = Presence::where('published', '1')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json([
            'status' => 'success',
            'message' => 'data retrieved successfully',
            'data' => $presence,
        ]);
    });

    Route::post('presence', function (Request $request) {
        $presence = new Presence();
        $presence->name     = $request->input('name');
        $presence->present  = $request->input('present');
        $presence->wishes   = $request->input('wishes');
        $presence->published = 1; // default publish, kalau perlu

        $presence->save(); // otomatis isi created_at & updated_at

        return response()->json([
            'status'  => 'success',
            'message' => 'Data saved successfully',
            'data'    => $presence
        ], 201);
    });
});

?>