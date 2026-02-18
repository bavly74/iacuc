<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class sliderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'required|image|dimensions:max_width=1280,max_height=648|max:2000', // 1000 kb == 1MB
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['title_en'] = 'nullable|unique:sliders';
            $rules['body_en'] = 'nullable';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = 'nullable|unique:sliders';
            $rules['body_ar'] = 'nullable';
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
