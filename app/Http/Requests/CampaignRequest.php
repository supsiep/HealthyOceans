<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validates the campaign form. Used both for creating a campaign
 * (no campaign in the route) and for editing one.
 */
class CampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        $campaign = $this->route('campaign');

        return $campaign === null || $this->user()->can('update', $campaign);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'allows_donations' => ['required', 'boolean'],
            'allows_participation' => ['required', 'boolean'],
            'goal_amount' => [
                'exclude_unless:allows_donations,1',
                'required',
                'numeric',
                'gt:0',
                'max:99999999.99',
            ],
            'media' => ['nullable', 'array', 'max:5'],
            'media.*' => ['file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'max:51200'],
            'keep_media' => ['nullable', 'array', 'max:5'],
            'keep_media.*' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'goal_amount.required' => 'Please enter a donation target.',
            'media.max' => 'You can upload a maximum of 5 files.',
            'media.*.mimes' => 'Only JPG, PNG, WEBP, MP4, MOV or WEBM files are allowed.',
            'media.*.max' => 'Each file can be a maximum of 50 MB.',
        ];
    }

    /**
     * A campaign must offer at least one way to support it.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->boolean('allows_donations') && ! $this->boolean('allows_participation')) {
                    $validator->errors()->add(
                        'action_type',
                        'You must select at least one support option.'
                    );
                }
            },
        ];
    }

    /**
     * The validated campaign attributes, ready to be stored on a campaign
     * or a campaign version.
     *
     * @return array<string, mixed>
     */
    public function campaignData(): array
    {
        $allowsDonations = $this->boolean('allows_donations');

        return [
            'title' => $this->validated('title'),
            'description' => $this->validated('description'),
            'goal_amount' => $allowsDonations ? $this->validated('goal_amount') : null,
            'allows_donations' => $allowsDonations,
            'allows_participation' => $this->boolean('allows_participation'),
        ];
    }

    /**
     * @return array<int, \Illuminate\Http\UploadedFile>
     */
    public function mediaFiles(): array
    {
        return $this->validated('media', []);
    }

    /**
     * @return array<int, int>
     */
    public function keepMediaIds(): array
    {
        return array_values(array_unique(
            array_map('intval', $this->validated('keep_media', []))
        ));
    }
}
