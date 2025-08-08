<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class FormController extends Controller
{
    //

    public function form()
    {
        return response()->view('form');
    }

    public function submitForm(LoginRequest $request)
    {
        $request->validated();
        Log::info(json_encode($request->all(), JSON_PRETTY_PRINT));
        return response('ok', Response::HTTP_OK);
    }
    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'username' => 'required',
                'password' => 'required',
            ]);

            return response('OK', Response::HTTP_OK);
        } catch (ValidationException $exception) {
            return response($exception->errors(), Response::HTTP_BAD_REQUEST);
        }
    }
}
