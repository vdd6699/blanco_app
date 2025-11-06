<?php

namespace App\Http\Controllers\Website\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
        * CHECK USER LOGIN
        *
        * @param request: request parameter
    */
    public function login (Request $request) {
        try {
            if (!is_null($request->username) && !is_null($request->password)) {
                $username = $request->username;
                $password = $request->password;
                if (\Auth::attempt(['username' => $username, 'password' => $request->password, 'role' => 3, 'is_del' => 0])) {
                    $auth = \Auth::user();

                    $token = $auth->createToken('API Token')->accessToken;
                    $auth->update(['login_time' => time()]);

                    $user = $auth->only(['name', 'avatar', 'role', 'phone', 'email']);
                    $user['avatar'] = config('app.url') . $user['avatar'];

                    $response = ['success' => true,
                                 'code' => 0,
                                 'token' => $token,
                                 'user' => $user,
                                 'message' => 'Login successful'];
                    return response($response, 200);
                } else {
                    $response = ['success' => false,
                                 'code' => -3,
                                 'message' => 'Incorrect username or password'];
                    return response($response, 200);
                }
            } else {
                $response = ['success' => false,
                             'code' => -2,
                             'message' => 'Please enter all required information'];
                return response($response, 200);
            }
        } catch (\Exception $e) {
            $response = ['success' => false,
                         'code' => -1,
                         'message' => $e->getMessage()];
            return response($response, 500);
        }
    }
}
