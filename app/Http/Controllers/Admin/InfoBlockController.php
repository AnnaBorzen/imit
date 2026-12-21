<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInfoBlockRequest;
use App\Models\InfoBlock;
use Illuminate\Support\Facades\DB;

class InfoBlockController extends Controller
{
    public function index(){
        $infoBlock = InfoBlock::all();
        return view('admin.info-block.edit', compact('infoBlock'));
    }

    public function update(UpdateInfoBlockRequest $request){
        // серия updateOrCreate — одна транзакция, чтобы не сохранить половину блоков
        DB::transaction(function () use ($request) {
            foreach ($request->infoBlocks() as $item) {
                InfoBlock::updateOrCreate(
                    ['id' => $item->id],
                    $item->toArray()
                );
            }
        });

        return redirect()->route('admin.info-block')
            ->with('success', 'Информационные блоки сохранены');
    }
}
