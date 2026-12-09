<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmissionRequest extends FormRequest
{
    public static function contentRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function rules(): array
    {
        $rules = self::contentRules();

        if ($this->isMethod('PATCH')) {
            foreach ($rules as $field => $fieldRules) {
                $rules[$field] = ['sometimes', ...$fieldRules];
            }
        }

        return $rules + [
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'is_resolved' => ['sometimes', 'required', 'boolean'],
            'tag_ids' => ['array', 'list', 'max:20'],
            'tag_ids.*' => ['required', 'integer', 'distinct', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите ваше имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Укажите адрес электронной почты.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.max' => 'Email не должен быть длиннее 255 символов.',
            'subject.required' => 'Укажите тему сообщения.',
            'subject.max' => 'Тема не должна быть длиннее 150 символов.',
            'message.required' => 'Введите сообщение.',
            'message.min' => 'Сообщение должно содержать не менее 10 символов.',
            'message.max' => 'Сообщение не должно быть длиннее 2000 символов.',
            'category_id.uuid' => 'Выберите категорию из списка.',
            'category_id.exists' => 'Выбранная категория не найдена.',
            'tag_ids.*.exists' => 'Один из выбранных разделов не найден.',
        ];
    }
}
