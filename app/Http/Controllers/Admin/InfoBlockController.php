<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InfoBlock;
use Illuminate\Http\Request;

class InfoBlockController extends Controller
{
    public function index(){
        $infoBlock = InfoBlock::all();
        return view('admin.info-block.edit', compact('infoBlock'));
    }

    public function update(Request $request){
        $schedule_data = $request->info_block;
        foreach ($schedule_data as $schedule) {
            InfoBlock::updateOrCreate(
                ['id' => $schedule['id'] ?? null],
                [
                    'text' => $schedule['text'],
                    'color' => $schedule['color'],
                    'type' => $schedule['type'],
                ]
            );
        }

        $infoBlock = InfoBlock::all();
        return view('admin.info-block.edit', compact('infoBlock'));
    }
}
