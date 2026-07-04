<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDailyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $userId     = $this->user()->id;
        $activityId = $this->input('activity_id');
        $updateDate = $this->input('update_date', today()->toDateString());

        return [
            'activity_id' => [
                'required',
                'exists:activities,id',
                // Prevent duplicate: same activity, same user, same date (unless editing)
                Rule::unique('daily_updates')->where(function ($query) use ($userId, $updateDate) {
                    return $query
                        ->where('updated_by', $userId)
                        ->where('update_date', $updateDate);
                })->ignore($this->route('dailyUpdate')),
            ],
            'status'  => ['required', 'in:done,pending'],
            'remark'  => ['required', 'string', 'min:5', 'max:1000'],
            'update_date' => ['sometimes', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'activity_id.required'        => 'Please select an activity.',
            'activity_id.unique'          => 'You have already submitted an update for this activity today. Please edit the existing update.',
            'status.required'             => 'Please select a status (Done or Pending).',
            'status.in'                   => 'Status must be Done or Pending.',
            'remark.required'             => 'A remark is required to describe the update.',
            'remark.min'                  => 'Remark must be at least 5 characters.',
            'update_date.before_or_equal' => 'Update date cannot be in the future.',
        ];
    }
}
