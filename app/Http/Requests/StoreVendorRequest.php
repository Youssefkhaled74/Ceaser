<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StoreVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255', // Changed max:225 to max:255
            'email' => 'required|email|max:255|unique:vendors,email',
            'password' => 'required|string|max:255|confirmed',
            'phone' => 'required|string|max:255',
            'phone_two' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'lan' => 'required|string|max:255',
            'lat' => 'required|string|max:255',
            'type' => 'required|in:1,2',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'avaliable_time' => 'required|json',
            'trade_register_image' => 'required|image|mimes:png,jpg,jpeg,gif,svg',
            'tax_card_image' => 'required|image|mimes:png,jpg,jpeg,gif,svg',
            'place_image' => 'required|image|mimes:png,jpg,jpeg,gif,svg',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg',
        ];
    }
}
