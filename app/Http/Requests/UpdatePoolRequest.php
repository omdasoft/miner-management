<?php

namespace App\Http\Requests;

use App\Models\Miner;
use App\Rules\ValidPoolUrl;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePoolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $miner = $this->route('miner');

        return $miner instanceof Miner
            && $this->user()?->can('updatePool', $miner) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pool_url' => ['required', 'string', 'max:2048', new ValidPoolUrl],
        ];
    }
}
