<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
	public function authorize(): bool
	{
		return false;
	}

	public function rules(): array
	{
	return [
		'title' => 'sometimes|required|string|max:255',
		'description' => 'nullable|string',
		'status_id' => 'sometimes|required|exists:task_statuses,id',
	];
	}
}
