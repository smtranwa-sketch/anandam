<?php

namespace App\Http\Requests;

use App\Traits\ResponseAPI;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ServicesRequest extends FormRequest
{
    use ResponseAPI
    ;
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "id"=>"bail|required_if:action,update,enable,disable|nullable|exists:services,id",
            "action"=>"bail|required|in:insert,update,enable,disable",
            "title"=>"bail|nullable|string",
            "short_description"=>"bail|nullable|string",
            "description"=>"bail|nullable|string",
            "meta_keyword"=>"bail|nullable|string",
            "meta_title"=>"bail|nullable|string",
            "meta_description"=>"bail|nullable|string",
            "image"=>"bail|file|image|max:2048|required_if:action,insert",
            "slide_status"=>"required_if:action,update|in:live,disabled",
            "slide_sorting"=>"required_if:action,update,insert|numeric|gt:0"
        ];
    }


    /**
    * Get the error messages for the defined validation rules.*
    * @return array
    */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->error($validator->getMessageBag()->first(),200));
    }
}
