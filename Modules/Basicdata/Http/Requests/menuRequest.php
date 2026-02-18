<?php

namespace Modules\Basicdata\Http\Requests;

use App\helpers\Modules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class menuRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Modules $modules)
    {
        $rules = [
            'link_target' => 'required',
            'parent_id' => 'required|numeric',
            'sub_menu_id' => 'nullable',
        ];

        $type = $modules->getTypes(request()->type);

        $langs = config('supported.langs');

        if ($langs->contains('en')) {
            $rules['title_en'] = ['required', Rule::unique('menus')->where('type', $type)];
            if ($this->request->get('link_en') == '#') {
                $rules['link_en'] = 'required';
            } else {
                $rules['link_en'] = 'required|url';
            }
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = ['required', Rule::unique('menus')->where('type', $type)];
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
