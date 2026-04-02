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
use Str;
use Helper;

class LoginController extends Controller
{
    protected $redirectTo = '/account/portal';

    public function logincheck(Request $request)
    {
       
        $phone=$request->phone;
        $password=$request->password;

        $validator = Validator::make($request->all(), [
        'phone' => 'required',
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
            
        }else
        {

        $user = User::where('phone', $request->phone)->where('status', '1')->first();
            if (isset($user)) {
                $name=$user->name;
                $credentials = $request->only('phone', 'password');
                if (Auth::attempt($credentials, $request->filled('remember'))) {
                    $roleModulePermission = RoleModulePermission::where('role_id', $user->role_id)->pluck('module_permission_name');
                    Session::put('permissions', $roleModulePermission);
                    Session::put('user', $user);
                    $redirect = Session::get('redirect');
                    if(isset($redirect))
                    {
                        $redirect = Session::get('redirect');
                        Session::put('redirect', '');
                        Session::put('pid', '');
                        return redirect()->intended($redirect)->with('success', 'Login Successfull');
                    }
                    else
                    {
                        return redirect()->intended($this->redirectTo)->with('success', 'Login Successfull');
                    }
                } else {
                    return redirect("/account/login")->with('fail', 'Oops! You have entered invalid credentials.');
                }
            } else {
            return redirect("/account/login")->with('fail', 'Oops! User Login Restrictions, Please contact Support.');
            }
            die;

        }

               
    }

    
}
