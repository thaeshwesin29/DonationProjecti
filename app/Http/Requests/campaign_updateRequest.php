<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class campaign_updateRequest extends FormRequest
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
            'campaign_id'    => 'required|exists:campaigns,id',
            'description'     => 'required|string',
            'image'           => 'required|array|min:1',
            'image.*'         => 'image|mimes:jpeg,png,jpg,avif|max:2048',
            'video' => 'required|mimetypes:video/mp4,video/quicktime|max:51200',
        ];
    }

}
