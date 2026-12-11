<?php

namespace App\Http\Requests\Admin;

use App\Models\Statistik;
use Illuminate\Validation\Rule;

class StatistikRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $this->merge([
            'tampil' => $this->boolean('tampil'),
            'sumber' => $this->input('sumber', 'manual'),
        ]);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:60'],
            'sumber' => ['required', Rule::in(array_keys(Statistik::SUMBER))],
            'nilai' => ['required_if:sumber,manual', 'nullable', 'integer', 'min:0', 'max:1000000'],
            'ikon' => ['nullable', 'string', 'max:50'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:100'],
            'tampil' => ['boolean'],
        ];
    }
}
