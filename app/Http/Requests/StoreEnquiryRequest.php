<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+()\-\s]{7,32}$/'],
            'location' => ['nullable', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(config('site.enquiry_types')))],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            // Honeypot: real visitors never see or fill this field.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter your full name.',
            'email.required' => 'Enter your email address so we can reply.',
            'email.email' => 'Enter an email address in the format name@example.com.',
            'phone.required' => 'Enter a contact number.',
            'phone.regex' => 'Enter a contact number using digits, spaces, + or -.',
            'type.required' => 'Choose what your enquiry is about.',
            'type.in' => 'Choose what your enquiry is about.',
            'message.required' => 'Tell us how we can help.',
            'message.min' => 'Add a little more detail to your message (at least 10 characters).',
        ];
    }
}
