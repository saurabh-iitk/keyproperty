<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\RoleModulePermission;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Auth;

class CheckRole
{
    
    public function handle(Request $request, Closure $next)
    {
        if(!Auth::guard('web')->check()==true){
            return redirect()->route('login')->with('fail', 'Unauthorized Access');
        }else{

                $roleModulePermission = RoleModulePermission::where('role_id', \Auth::user()->role_id)->pluck('module_permission_name');
                $permissions = Session::get('permissions')->toArray();

                if (count($roleModulePermission) !== count($permissions)) {
                    Session::put('permissions', $roleModulePermission);
                    return redirect('/permission-updated');
                } else {
                    $countPermission=count($roleModulePermission);
                    if($countPermission < 1){
                        return redirect('account/login')->with('fail', 'You are not authorised user for Systems');
                    $response = $next($request);
                    $response->headers->set('Access-Control-Allow-Origin' , '*');
                    $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
                    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');
                    return $response;
                    }
                    $route = $request->route();
                    $module_being_accessed = str_replace($route->getPrefix() . '/', "", $route->uri());
                    $module_being_accessed = explode("/", $module_being_accessed)[0];
                    $permission_being_accessed = $route->getActionMethod();
                    if ($permission_being_accessed === 'edit') {
                        $permission_being_accessed = 'update';
                    } else if ($permission_being_accessed === 'create') {
                        $permission_being_accessed = 'store';
                    }

                    $check = $module_being_accessed . '_' . $permission_being_accessed;
                    
                    $response = $next($request);
                    $response->headers->set('Access-Control-Allow-Origin' , '*');
                    $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
                    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');
                    return $response;
                    

                }
            
        }
                $response = $next($request);
                $response->headers->set('Access-Control-Allow-Origin' , '*');
                $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
                $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');
                return $response;
    }
}
