<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $bookId = $this->route('book')->id;
        return [
            'author_id' => ['sometimes', 'required', 'integer', 'exists:authors,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'isbn' => ['sometimes', 'required', 'string', 'max:20', "unique:books,isbn,{$bookId}"],
            'description' => ['nullable', 'string', 'max:5000'],
            'published_at' => ['nullable', 'date'],
            'genre' => ['nullable', 'string', 'max:100'],
        ];
    }
}
