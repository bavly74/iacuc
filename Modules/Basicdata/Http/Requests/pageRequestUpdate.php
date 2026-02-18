<?php

namespace Modules\Basicdata\Http\Requests;

use App\helpers\Modules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class pageRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:1000|dimensions:min_width=1920,min_height=300|dimensions:max_width=1920,max_height=700', // 1000 kb == 1MB
            'is_published' => 'required',
        ];

        $langs = config('supported.langs');

        $id = request()->route('id');

        if ($langs->contains('en')) {
            $rules['title_en'] = ['required', Rule::unique('pages')->ignore($id)->where('type' , (new Modules())->getTypes(request()->type))];
            $rules['body_en'] = 'required';
            $rules['tags_en'] = 'required';
            $rules['desc_seo_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = ['required', Rule::unique('pages')->ignore($id)->where('type' , (new Modules())->getTypes(request()->type))];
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
