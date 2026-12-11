<?php

namespace App\Http\Requests;

use App\Enums\Move;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlayRoundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'move' => ['required', 'string', Rule::enum(Move::class)],
        ];
    }
}
