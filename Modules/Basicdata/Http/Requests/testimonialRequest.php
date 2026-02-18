<?php

namespace Modules\Basicdata\Http\Requests;

use App\testimonial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class testimonialRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        $rules = [
            'image' => 'nullable|image|max:1000|dimensions:max_width=352,max_height=325', // 1000 kb == 1MB
        ];

        $langs = config('supported.langs');

        $type = app('types')->getTypes(\request()->type);

        $leader = testimonial::where('type', $type)->first();

        if ($langs->contains('en')) {
            $rules['body_en'] = 'required';
            $rules['position_en'] = 'required';
        }

        if ($langs->contains('ar')) {
            $rules['body_ar'] = 'required';
            $rules['position_ar'] = 'required';
        }

        if ($leader) {
            if ($langs->contains('en')) {
                $rules['name_en'] = ['required', Rule::unique('testimonials')->ignore($leader->id)->where('type', $type)];
            }

            if ($langs->contains('ar')) {
                $rules['name_ar'] = ['required', Rule::unique('testimonials')->ignore($leader->id)->where('type', $type)];
            }
        } else {
            if ($langs->contains('en')) {
                $rules['name_en'] = ['required', Rule::unique('testimonials')->where('type', $type)];
            }
            if ($langs->contains('ar')) {
                $rules['name_ar'] = ['required', Rule::unique('testimonials')->where('type', $type)];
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
