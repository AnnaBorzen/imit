<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\App\StoreDNKApplicationRequest;
use App\Models\DNKApplication;
use App\Models\DNKApplicationToDiscipline;
use Illuminate\Support\Facades\DB;

class DNKApplicationController extends Controller
{
    public function store(StoreDNKApplicationRequest $request){
        // 422 с errors формирует сам FormRequest — FormSchool.vue ждёт именно такой ответ
        $validatedData = $request->validated();

        try {
            // заявка и выбранные направления сохраняются вместе или не сохраняются вовсе
            DB::transaction(function () use ($validatedData) {
                $application = DNKApplication::create([
                    'full_name' => $validatedData['full_name'],
                    'full_name_parent' => $validatedData['full_name_parent'],
                    'phone' => $validatedData['phone'],
                    'email' => $validatedData['email'],
                    'certificate' => $validatedData['certificate'],
                    'class_number' => (string) $validatedData['class_number'],
                    'school' => $validatedData['school'],
                ]);

                foreach ($validatedData['direction'] as $direction) {
                    DNKApplicationToDiscipline::create([
                        'dnk_application_id' => $application->id,
                        'dnk_discipline_id' => $direction,
                    ]);
                }
            });
        } catch (\Exception $e) {
            // форма отправляется через axios и ошибки читает из JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Ошибка сохранения в базу данных',
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['db_error' => 'Ошибка сохранения в базу данных: '.$e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Данные успешно сохранены!',
        ], 200);
    }
}
