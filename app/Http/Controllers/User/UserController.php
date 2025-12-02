<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function update(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'photo' => 'nullable|string',
        'telephone' => 'nullable|string',
        'telephone_mobile' => 'nullable|string',
    ]);

    $user = User::find($request->user()->id);

    $user->name = $validated['first_name'];
    $user->lastname = $validated['last_name'];
    $user->telephone = $validated['telephone'];
    $user->telephone_mobile = $validated['telephone_mobile'];

    if ($validated['photo']) {
        preg_match("/data:image\/(.*?);base64,(.*)/", $validated['photo'], $matches);
        if (count($matches) === 3) {
            $user->photo = $matches[2];
        }
    }

    $user->save();

    return response()->json(['message' => 'Profilo aggiornato con successo!']);
}
}
