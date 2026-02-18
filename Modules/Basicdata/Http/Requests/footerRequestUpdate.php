<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class footerRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $langs = config('supported.langs');

        $rules = [
            'category' => 'required',
        ];

        $id = request()->route('id');

        if ($langs->contains('en')) {
            $rules['name_en'] = 'required|unique:footer_links,id,' . $id;
            if ($this->request->get('link_en') == '#') {
                $rules['link_en'] = 'required';
            } else {
                $rules['link_en'] = 'required|url';
            }
        }

        if ($langs->contains('ar')) {
            $rules['name_ar'] = 'required|unique:footer_links,id,' . $id;
            if ($this->request->get('link_ar') == '#') {
                $rules['link_ar'] = 'required';
            } else {
                $rules['link_ar'] = 'required|url';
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
