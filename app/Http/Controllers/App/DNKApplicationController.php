<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\DNKApplication;
use App\Models\DNKApplicationToDiscipline;
use Illuminate\Http\Request;

class DNKApplicationController extends Controller
{
    public function store(Request $request){
        try {
            $validatedData = $request->validate([
                'full_name' => 'required|max:255',
                'certificate' => 'string|nullable',
                'class_number' => 'required',
                'school' => 'required',
                'full_name_parent' => 'string|required',
                'phone' => 'string|required',
                'email' => 'required',
                'direction' => 'required',
            ]);

            try {
                $application = DNKApplication::create([
                    'full_name' => $validatedData['full_name'],
                    'full_name_parent' => $validatedData['full_name_parent'],
                    'phone' => $validatedData['phone'],
                    'email' => $validatedData['email'],
                    'certificate' => $validatedData['certificate'] ?? null,
                    'class_number' => $validatedData['class_number'],
                    'school' => $validatedData['school'],
                ]);

                foreach ($validatedData['direction'] as $direction) {
                    DNKApplicationToDiscipline::create([
                        'dnk_application_id' => $application->id,
                        'dnk_discipline_id' => $direction,
                    ]);
                }
            } catch (\Exception $e) {

                return redirect()->back()
                    ->withInput()
                    ->withErrors(['db_error' => 'Ошибка сохранения в базу данных: '.$e->getMessage()]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Данные успешно сохранены!',
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['unexpected_error' => 'Произошла непредвиденная ошибка: '.$e->getMessage()]);
        }
    }
}
