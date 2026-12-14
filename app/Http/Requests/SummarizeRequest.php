<?php

namespace App\Http\Requests;

use App\Enums\SummaryLength;
use App\Services\Ai\SummarizerManager;
use App\Rules\MinWords;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SummarizeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Guests are allowed to summarize (guest mode); authenticated users are
     * always allowed.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string', new MinWords(50), 'max:20000'],
            'length' => ['sometimes', 'nullable', Rule::in(array_map(fn ($c) => $c->value, SummaryLength::cases()))],
            'language' => ['sometimes', 'nullable', 'string', 'max:10'],
            'mode' => ['sometimes', 'nullable', Rule::in([SummarizerManager::MODE_TFIDF, SummarizerManager::MODE_GEMINI])],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'text' => 'notes',
            'length' => 'summary length',
            'mode' => 'summarization mode',
        ];
    }

    /**
     * Resolve the summary length, defaulting to Medium.
     */
    public function length(): SummaryLength
    {
        return SummaryLength::fromRequest($this->string('length', SummaryLength::Medium->value));
    }

    /**
     * Resolve the language, defaulting to English.
     */
    public function language(): string
    {
        return $this->string('language', 'en');
    }

    /**
     * Resolve the summarization mode, defaulting to TF-IDF.
     */
    public function mode(): string
    {
        return $this->string('mode', SummarizerManager::MODE_TFIDF);
    }
}
