<?php

namespace App\Http\Requests;

class UpdateNoteRequest extends StoreNoteRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['deadline'] = 'nullable|date';   // старий дедлайн можна залишити

        return $rules;
    }
}
