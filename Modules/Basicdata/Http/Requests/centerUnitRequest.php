<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class centerUnitRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'required|image|max:1000|dimensions:max_width=370,max_height=240',
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['title_en'] = 'required|unique:center_and_units';
            $rules['link_en'] = 'required|url';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = 'required|unique:center_and_units';
            $rules['link_ar'] = 'required|url';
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
