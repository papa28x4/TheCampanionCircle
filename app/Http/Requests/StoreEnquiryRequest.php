<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'min:2', 'max:120'],
            'phone'   => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s.\-]{6,30}$/'],
            'email'   => ['nullable', 'email:rfc', 'max:255'],
            'subject' => ['required', Rule::in(['myself', 'relative'])],

            'area'    => ['nullable', 'string', 'max:120'],
            'type'    => ['nullable', 'string', Rule::in([
                'One-to-one companionship',
                'Friendly home visits',
                'Telephone companionship',
                'Social activities',
                'Accompanied walks and outings',
                'Shopping companionship',
                'Appointment accompaniment',
                'Hobbies, games and conversation',
                'Not sure yet',
            ])],
            'method'  => ['nullable', Rule::in(['Telephone', 'Email', 'WhatsApp', 'Either is fine'])],
            'times'   => ['nullable', 'string', 'max:255'],
            'notes'   => ['nullable', 'string', 'max:2000'],

            'consent' => ['accepted'],

            // honeypot: must be empty
            'website' => ['nullable', 'max:0'],
        ];
    }

     public function messages(): array
    {
        return [
            'name.required'    => 'Please enter your name.',
            'phone.required'   => 'Please enter a telephone number we can reach you on.',
            'phone.regex'      => 'Please enter a telephone number we can reach you on.',
            'email.email'      => 'Please check the email address and try again.',
            'subject.required' => 'Please tell us who this enquiry is for.',
            'consent.accepted' => 'Please confirm you are happy for us to contact you.',
            'website.max'      => 'Submission rejected.',
        ];
    }
}
