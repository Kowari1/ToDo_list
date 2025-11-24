<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return false;
    }

	public function rules(): array
	{
		return [
			'title' => 'required|string|max:255',
			'description' => 'nullable|string',
			'status_id' => 'required|exists:task_statuses,id',
		];
	}

	public function messages(): array
	{
		return [
			'title.required' => 'Укажите название задачи.',
			'status_id.required' => 'Выберите статус.',
		];
	}
}
