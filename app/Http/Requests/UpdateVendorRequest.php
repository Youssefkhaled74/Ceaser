<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255|confirmed',
            'phone' => 'required|string|max:255',
            'phone_two' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'lan' => 'nullable|string|max:255',
            'lat' => 'nullable|string|max:255',
            'type' => 'nullable|in:1,2',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'avaliable_time' => 'nullable|json',
            'place_image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string'   => __('The name must be a string.'),
            'name.max'      => __('The name must not exceed 255 characters.'),
            'description.string' => __('The description must be a string.'),

            'hospitals.array' => __('The hospitals field must be an array.'),
            'hospitals.*.numeric' => __('Each hospital price must be a numeric value.'),
            'hospitals.*.min' => __('Each hospital price must be at least 0.'),
        ];
    }
}
