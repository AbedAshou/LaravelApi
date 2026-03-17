<?php

namespace App\Http\Controllers\Api;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Api\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Api\LoginRequest;
use Illuminate\Support\Facades\Auth;
class AuthapiController extends Controller
{
    public function register(RegisterRequest $request){
       $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
       ]);
      $data['token']= $user->createToken('API Token')->plainTextToken;
      $data['name']=$request->name ;
      $data['email']=$request->email ;

      return ApiResponse::send(201,true,'تم تسجيل المستخدم بنجاح',$data);
    }

   public function login(LoginRequest $request){
    if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
        $user = Auth::user();
        $data['token']= $user->createToken('API Token')->plainTextToken;
        $data['name']=$user->name ;
        $data['email']=$user->email ;
        return ApiResponse::send(200,true,'تم تسجيل الدخول بنجاح',$data);
    }else{
        return ApiResponse::send(401,false,'بيانات الدخول غير صحيحة',null);
    }
   } 
   public function logout(Request $request){
    $request->user()->currentAccessToken()->delete();
    return ApiResponse::send(200,true,'تم تسجيل الخروج بنجاح',null);
   } 
}
