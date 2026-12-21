<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAuthorRoleRequest;
use App\Models\Authors;
use App\Models\User;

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
        return view('admin.avtors.edit', [
            'author' => $author,
            'role' => $user?->role,
        ]);
    }

    public function update(UpdateAuthorRoleRequest $request, $id)
    {
        $author = Authors::findOrFail($id);
        $user = User::findOrFail($author->user_id);

        // администратора нельзя понизить до автора/редактора
        abort_if($user->isAdmin(), 403, 'Нельзя изменить роль администратора.');

        $user->update([
            'role' => $request->boolean('role') ? UserRole::Redactor : UserRole::Author,
        ]);

        return redirect()->route('admin.author.edit', $author->id)
            ->with('success', 'Права пользователя обновлены');
    }

    public function destroy($id)
    {
        $author = Authors::findOrFail($id);
        $author->delete();

        return redirect()->route('admin.author')
            ->with('success', 'Автор удалён');
    }

}
