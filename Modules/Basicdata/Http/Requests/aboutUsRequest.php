<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class aboutUsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|max:1000|dimensions:max_width=531,max_height=470',
        ];

        $langs = config('supported.langs');

        $type = app('types')->getTypes(\request()->type);
        if ($langs->contains('en')) {
            $rules['about_title_en'] = 'required';
            if ($type == 1) {
                $rules['about_vission_en'] = 'required';
                $rules['about_mission_en'] = 'required';
            } else {
                $rules['about_desc_en'] = 'required';
                if ($this->request->get('link_en') == '#') {
                    $rules['link_en'] = 'required';
                } else {
                    $rules['link_en'] = 'required:url';
                }
            }
        }

        if ($langs->contains('ar')) {
            $rules['about_title_ar'] = 'required';
            if ($type == 1) {
                $rules['about_vission_ar'] = 'required';
                $rules['about_mission_ar'] = 'required';
            } else {
                $rules['about_desc_ar'] = 'required';
                if ($this->request->get('link_ar') == '#') {
                    $rules['link_ar'] = 'required';
                } else {
                    $rules['link_ar'] = 'required|url';
                }
            }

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
