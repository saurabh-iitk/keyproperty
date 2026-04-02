<?php
namespace App\Http\Controllers;
use App\Models\RoleModulePermission;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Alert;

class LoginController extends Controller
{
    protected $redirectTo = '/account/portal';

    public function logincheck(Request $request)
    {
       
        $email=$request->email;
        $password=$request->password;

        $validator = Validator::make($request->all(), [
        'email' => 'required',
        'password' => 'required | min:6',
      
        ],
            [
      
                'password.min'=>'Password Should be minimum 6 characters.'
     
            ]
        );

        if ($validator->fails()) {
            $html = "<ul style='list-style: none;'>";
              $message = $validator->messages()->get('*');
              foreach($message as $error) {
                  $html .= "<li>$error[0]</li>";
                }
                $html .= "</ul>";
            
            Alert::html('Error during the form check!', $html, 'error');
            return redirect("/account/login");
            
        }else{

        $user = User::where('email', $request->email)->where('status', '1')->first();
            if (isset($user)) {
                $name=$user->name;
            $credentials = $request->only('email', 'password');
                if (Auth::attempt($credentials, $request->filled('remember'))) {
                    $roleModulePermission = RoleModulePermission::where('role_id', $user->role_id)->pluck('module_permission_name');
                    Session::put('permissions', $roleModulePermission);
                    return redirect()->intended($this->redirectTo);
                } else {
                    return redirect("/account/login")->with('fail', 'Oops! '.$name.' have entered invalid credentials.');
                }
            } else {
            return redirect("/account/login")->with('fail', 'Oops! User Login Restrictions,Please contact to Admin.');
            }
            die;

        }

               
    }
}
