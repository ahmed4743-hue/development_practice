<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name"         => "sometimes|string|max:255",
            "ISBN"         => "sometimes|string|max:255|unique:books,ISBN",
            "author"       => "sometimes|string|max:255",
            "publisher"    => "sometimes|string|max:255",
            "publish_date" => "sometimes|date",
            "category_id"  => "sometimes|exists:categories,id",
        ];
    }
}
