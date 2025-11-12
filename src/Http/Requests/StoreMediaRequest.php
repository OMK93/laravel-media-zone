<?php

namespace OKamal\LaravelMediaZone\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    /**
     * Indicates whether validation should stop after the first rule failure.
     */
    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // You can add custom authorization logic here
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $maxSize = config('media-zone.validation.max_file_size');
        $mimeTypes = implode(',', config('media-zone.validation.allowed_mime_types'));

        return [
            'model' => ['required', 'string'],
            'zone' => ['required', 'string'],
            $this->zone => [
                'required',
                'file',
                "max:{$maxSize}",
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'model.required' => 'Model type is required.',
            'zone.required' => 'Media zone is required.',
            $this->zone . '.required' => 'Please select a file to upload.',
            $this->zone . '.file' => 'The uploaded file is invalid.',
            $this->zone . '.max' => 'The file size must not exceed ' . (config('media-zone.validation.max_file_size') / 1024) . 'MB.',
        ];
    }
}