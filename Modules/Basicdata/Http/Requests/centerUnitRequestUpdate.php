<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class centerUnitRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|max:1000|dimensions:max_width=370,max_height=240',
        ];

        $langs = config('supported.langs');

        $id = request()->route('id');

        if ($langs->contains('en')) {
            $rules['title_en'] = ['required' , Rule::unique('center_and_units')->ignore($id)];
            $rules['link_en'] = 'required|url';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = ['required' , Rule::unique('center_and_units')->ignore($id)];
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
