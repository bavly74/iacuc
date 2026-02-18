<?php

namespace Modules\Basicdata\Http\Requests;

use App\PageSideMenu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageSideMenuRequestUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [];

        $langs = config('supported.langs');

        $id = request()->route('id');

        $pageId = PageSideMenu::findOrFail($id)->page_id;

        if ($langs->contains('en')) {
            $rules['item_en'] = ['required',
                Rule::unique('page_side_menus')
                    ->where('page_id', $pageId)
                    ->where('item_en', request()->item_ar)
                    ->ignore($id),
            ];
            $rules['content_ar'] = ['required'];
        }

        if ($langs->contains('ar')) {
            $rules['item_ar'] = ['required',
                Rule::unique('page_side_menus')
                    ->where('page_id', $pageId)
                    ->where('item_ar', request()->item_ar)
                    ->ignore($id),
            ];
            $rules['content_ar'] = ['required'];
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
