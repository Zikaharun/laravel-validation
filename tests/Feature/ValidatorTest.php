<?php

namespace Tests\Feature;

use App\Rules\RegistrationRule;
use App\Rules\Uppercase;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\In;
use Tests\TestCase;

class ValidatorTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function testValidator()
    {
        $data = [
            'username' => 'admin',
            'password'=> '12345'
        ];

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertNotNull($validator);

        $this->assertTrue($validator->passes());
        $this->assertFalse($validator->fails());

    }

        public function testValidatorInvalid()
    {
        $data = [
            'username' => '',
            'password'=> ''
        ];

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertNotNull($validator);

        $this->assertFalse($validator->passes());
        $this->assertTrue($validator->fails());

        $message = $validator->getMessageBag();
        $message->get('username');
        $message->get('password');
        $message->toJson(JSON_PRETTY_PRINT);

        Log::info($message->toJson(JSON_PRETTY_PRINT));
    }

    public function testValidationException()
    {
        $data = [
            'username'=> '',
            'password' => ''
        ];

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertNotNull($validator);

        try {
            $validator->validate();
            $this->fail('ValidationException not thrown');
        } catch (ValidationException $exception) {
            $this->assertNotNull($exception->validator);
            $message = $exception->validator->errors();
            Log::error($message->toJson(JSON_PRETTY_PRINT));
        }
    }

    public function testValidationRulesFails()
    {
        $data = [
            'username' => 'admin',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:20']
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testValidationRulesTrue()
    {
        $data = [
            'username' => 'admin@localhost.com',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:20']
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->passes());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

        public function testValidData()
    {
        $data = [
            'username'=> 'admin@localhost.com',
            'password' => 'rahasia',
            'admin' => true,
            'others' => 'xxx'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => 'required|min:6|max:20'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertNotNull($validator);

        try {
            $valid = $validator->validate();

            Log::info(json_encode($valid, JSON_PRETTY_PRINT));
        } catch (ValidationException $exception) {
            $this->assertNotNull($exception->validator);
            $message = $exception->validator->errors();
            Log::error($message->toJson(JSON_PRETTY_PRINT));
        }
    }

    public function testValidDataMessage()
    {

        App::setLocale('id');

        $data = [
            'username'=> 'admin',
            'password' => 'rahasia',
            'admin' => true,
            'others' => 'xxx'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => 'required|min:6|max:20'
        ];

        $validator = Validator::make($data, $rules);
        $this->assertNotNull($validator);

        try {
            $valid = $validator->validate();

            Log::info(json_encode($valid, JSON_PRETTY_PRINT));
        } catch (ValidationException $exception) {
            $this->assertNotNull($exception->validator);
            $message = $exception->validator->errors();
            Log::error($message->toJson(JSON_PRETTY_PRINT));
        }
    }

    public function testValidatorInlineMessage()
    {
        $data = [
            'username' => 'admin',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:20']
        ];

        $messages = [
            'requirede' => 'perlu diisi',
            'email' => ':attribute berupa email',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter' 
        ];

        $validator = Validator::make($data, $rules, $messages );

        $this->assertFalse($validator->passes());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testAdditionalValidation()
    {
         $data = [
            'username' => 'rahasia',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => 'required|email|max:100',
            'password' => ['required', 'min:6', 'max:20']
        ];

        $validator = Validator::make($data, $rules);
        $validator->after(function (\Illuminate\Validation\Validator $validator) {
            $data = $validator->getData();
            if ($data['username'] == $data['password']) {
                $validator->errors()->add('password', 'Password tidak boleh sama dengan username');
            }
        });

        $this->assertFalse($validator->passes());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testValidationCustomRule()
    {
         $data = [
            'username' => 'admin@localhost.com',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => ["required","email","max:100", new Uppercase()],
            'password' => ['required', 'min:6', 'max:20']
        ];

        $validator = Validator::make($data, $rules);
        
        $this->assertFalse($validator->passes());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

     public function testValidationCustomRegistrationRule()
    {
         $data = [
            'username' => 'admin@localhost.com',
            'password' => 'admin@localhost.com'
        ];

        $rules = [
            'username' => ["required","email","max:100", new Uppercase()],
            'password' => ['required', 'min:6', 'max:20', new RegistrationRule()],
        ];

        $validator = Validator::make($data, $rules);
        
        $this->assertFalse($validator->passes());
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testValidationCustomFunctionRule()
    {
         $data = [
            'username' => 'admin@localhost.com',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => ["required","email","max:100", function (string $attribute, string $value, \Closure $fail) {
                if (strtoupper($value) != $value) {
                    $fail("The field $attribute must be UPPERCASE");
                }
            }],
            'password' => ['required', 'min:6', 'max:20', new RegistrationRule()]
        ];

        $validator = Validator::make($data, $rules);
        
        $this->assertFalse($validator->passes());
    
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testValidationRuleClasses()
    {
         $data = [
            'username' => 'admin@localhost.com',
            'password' => 'rahasia'
        ];

        $rules = [
            'username' => ['required', new In(['Zika', 'Alzika', 'Muhamad Alzika'])],
            'password' =>['required', Password::min(6)->letters()->numbers()->symbols()]
        ];

        $validator = Validator::make($data, $rules);
        
        $this->assertFalse($validator->passes());
    
        Log::info($validator->errors()->toJson(JSON_PRETTY_PRINT));
    }

    public function testNestedArray()
    {
        $data = [

            'name' => [
                'first' => 'Zika',
                'last' => 'Harun'
            ],
            
                'address' => [
                    'street' => 'Jalan, Duku',
                    'city' => 'Jakarta',
                    'country' => 'Indonesia'
                ]
            
        ];

        $rules = [
            'name.first' => ['required', 'max:100'],
            'name.last' => ['max:100'],
            'address.street' => ['max:200'],
            'address.city' => ['required', 'max:100'],
            'address.country' => ['required', 'max:100'],
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->passes());
    }

    public function testNestedIndexedArray()
    {
        $data = [

            'name' => [
                'first' => 'Zika',
                'last' => 'Harun'
            ],
            
                'address' => [
                    [
                    'street' => 'Jalan, Duku',
                    'city' => 'Jakarta',
                    'country' => 'Indonesia'
                    ],[
                        'street' => 'Jalan, Langsat',
                        'city' => 'Jakarta',
                        'country' => 'Indonesia'
                    ]
                ]
            
        ];

        $rules = [
            'name.first' => ['required', 'max:100'],
            'name.last' => ['max:100'],
            'address.*.street' => ['max:200'],
            'address.*.city' => ['required', 'max:100'],
            'address.*.country' => ['required', 'max:100'],
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->passes());
    }




}
