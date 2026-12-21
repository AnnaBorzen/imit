<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Authors;
use App\Models\User;
use Illuminate\Http\Request;

class AvtorController extends Controller
{
    public function __invoke()
    {
        $authors = Authors::all();
        return view('admin.avtors.index', compact('authors'));
    }

    public function edit($id) {
        $author = Authors::findOrFail($id);
        $user = User::whereId($author->user_id)->first();
        $author->role = $user->role;
        return view('admin.avtors.edit', compact('author'));
    }

    public function update(Request $request, $id)
    {
        $author = Authors::findOrFail($id);
        $user = User::findOrFail($author->user_id);
        if($request['role'] === 'on'){
            $user->update([
                'role' => 'redactor',
            ]);
        } else {
            $user->update([
                'role' => 'author',
            ]);
        }

        return view('admin.avtors.edit', compact('author'));
    }

    public function destroy($id)
    {
        $author = Authors::findOrFail($id);
        $author->delete();
        $authors = Authors::all();

        return view('admin.avtors.index', compact('authors'));
    }

}
