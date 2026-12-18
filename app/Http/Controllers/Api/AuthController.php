<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Hash;
use App\\Models\\User;
class AuthController extends Controller {
    public function login(Request $request) {
        $data = $request->validate(['email'=>'required|email','password'=>'required|string']);
        $user = User::where('email',$data['email'])->where('is_active',true)->first();
        if (!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'اطلاعات ورود صحیح نیست'],422);
        return response()->json(['token'=>$user->createToken('web')->plainTextToken,'user'=>$user->only('id','name','email')]);
    }
    public function me(Request $request) { return response()->json($request->user()->only('id','name','email')); }
    public function logout(Request $request) { $request->user()->currentAccessToken()?->delete(); return response()->noContent(); }
}
