<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|dimensions:max_width=100,max_height=100|max:2000', // 1000 kb == 1MB
            'theme_color' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:11|max:11'
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['name_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['name_ar'] = 'required';
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
