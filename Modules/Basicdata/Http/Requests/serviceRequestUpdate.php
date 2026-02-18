<?php

namespace Modules\Basicdata\Http\Requests;

use App\helpers\Modules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class serviceRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Modules $modules)
    {
        $rules = [
            'image' => 'nullable|image|max:1000|dimensions:max_width=259,max_height=183',
        ];

        $type = $modules->getTypes(request()->type);

        $langs = config('supported.langs');

        $id = request()->route('id');

        if ($langs->contains('en')) {
            $rules['title_en'] = ['required', Rule::unique('services')->ignore($id)->where('type', $type)];
            $rules['link_en'] = 'required|url';
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = ['required', Rule::unique('services')->ignore($id)->where('type', $type)];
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
