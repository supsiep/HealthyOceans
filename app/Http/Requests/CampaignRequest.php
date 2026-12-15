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
            'starts_at' => $this->startsAtRules(),
            'location' => ['exclude_unless:allows_participation,1', 'required', 'string', 'max:255'],
            'start_time' => ['exclude_unless:allows_participation,1', 'required', 'date_format:H:i'],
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
            'location.required' => 'Please enter the location where people should meet.',
            'start_time.required' => 'Please enter the time the action starts.',
            'start_time.date_format' => 'Please enter a valid time.',
            'starts_at.required' => 'Please choose a start date.',
            'starts_at.after_or_equal' => 'The start date cannot be in the past.',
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
     * The start date must not be in the past, unless an edit keeps the
     * date that was already saved.
     *
     * @return array<int, string>
     */
    private function startsAtRules(): array
    {
        $rules = ['required', 'date'];

        $campaign = $this->route('campaign');
        $savedDate = $campaign?->versionForEditing()?->starts_at?->toDateString();

        if ($this->input('starts_at') !== $savedDate) {
            $rules[] = 'after_or_equal:today';
        }

        return $rules;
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
        $allowsParticipation = $this->boolean('allows_participation');

        return [
            'title' => $this->validated('title'),
            'starts_at' => $this->validated('starts_at'),
            'description' => $this->validated('description'),
            'goal_amount' => $allowsDonations ? $this->validated('goal_amount') : null,
            'allows_donations' => $allowsDonations,
            'allows_participation' => $allowsParticipation,
            'location' => $allowsParticipation ? $this->validated('location') : null,
            'start_time' => $allowsParticipation ? $this->validated('start_time') : null,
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
