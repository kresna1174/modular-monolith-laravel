<?php

namespace Core;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DataValidation {

    protected $data;
    protected $attributeNames;

    public function __construct(array $data = [], array $attributeNames = [])
    {
        $this->data = $data;
        $this->attributeNames = $attributeNames;
    }

    public function rules(): array
    {
        return [];
    }

    public function messages(): array
    {
        return [];
    }

    public function validate($action = null) {
        $rules = $this->rules();

        if ($action) {
            $rules = $rules[$action] ?? $rules;
        }
        
        if ($rules) {
            $validator = Validator::make($this->data, $rules, $this->messages());

            if ($this->attributeNames) {
                $attributeNames = $this->attributeNames;
            } else {
                $attributeNames = [];
                
                foreach ($rules as $field => $rule) {
                    $attributeNames[$field] = str_replace(['.*.', '.', '_'], ' ', $field);
                }                
            }

            $validator->setAttributeNames($attributeNames);
            
            if ($validator->fails()) {
                throw new ValidationException($validator);
            }
        }        
    }
}