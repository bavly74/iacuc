<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class eventRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'required|image|mimes:png,jpg,jpeg|max:1000', // 1000 kb == 1MB
            'is_published' => 'required',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ];

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['title_en'] = 'required|unique:events';
            $rules['body_en'] = 'required';
            $rules['tags_en'] = 'required';
            $rules['desc_seo_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = 'required|unique:events';
            $rules['body_ar'] = 'required';
            $rules['tags_ar'] = 'required';
            $rules['desc_seo_ar'] = 'required';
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
