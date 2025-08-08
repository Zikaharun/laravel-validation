<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;
use Illuminate\Support\Facades\Validator;

class RegistrationRule implements ValidationRule, DataAwareRule, ValidatorAwareRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    private array $data;

    public function setData(array $data): RegistrationRule
    {
        $this->data = $data;
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //
        $password = $value;
        $username = $this->data['username'];

        if($password == $username) {
            $fail("$attribute must be different with username");
        }
    }

    private \Illuminate\Validation\Validator $validator;

    public function setValidator(\Illuminate\Validation\Validator $validator): RegistrationRule
    {
        $this->validator = $validator;
        return $this;
    }
}
