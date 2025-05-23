<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
    //  */
    public function rules(): array
    {
        // dd($this->all());
        return [
            'user_id'         => 'required|exists:users,id',
            'charity_id'      => 'nullable|exists:charities,id',
            'category_id'     => 'required|exists:categories,id',
            'type_id'         => 'nullable|exists:types,id',
            'status_id'       => 'nullable|exists:statuses,id',
            'title'           => 'required|string|max:255',
            'goal_amount'     => 'required|numeric|min:1',
            // 'current_amount'  => 'nullable|numeric|min:0',
            'description'     => 'required|string',
            // 'start_date'      => 'required|date|after:today',
            // 'end_date'        => 'required|date|after:start_date',
            // 'approved_by'     => 'nullable|exists:users,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime|max:51200',
        ];
    }

}
