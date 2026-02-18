<?php

namespace Modules\Basicdata\Http\Requests;

use App\Block;
use Illuminate\Foundation\Http\FormRequest;

class blockRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:1000', // 1000 kb == 1MB
            'published' => 'required',
        ];

        $langs = config('supported.langs');

        $type = Block::find(request()->route('id'))->type;

        if ($langs->contains('en')) {
            $rules['title_en'] = 'required';
            $rules['body_en'] = 'required';
            if ($type !== 3) {
                if ($this->request->get('link_en') == '#') {
                    $rules['link_en'] = 'required';
                } else {
                    $rules['link_en'] = 'required|url';
                }
            }
        }

        if ($langs->contains('ar')) {
            $rules['title_ar'] = 'required';
            $rules['body_ar'] = 'required';
            if ($type !== 3) {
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
