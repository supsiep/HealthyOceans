<?php

namespace App\Http\Requests;

use App\Enums\JoinReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JoinCampaignRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'join_reason' => ['required', Rule::enum(JoinReason::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'join_reason.required' => 'Please choose why you want to join this action.',
            'join_reason.enum' => 'Please choose one of the available answers.',
        ];
    }

    public function joinReason(): JoinReason
    {
        return $this->enum('join_reason', JoinReason::class);
    }
}
