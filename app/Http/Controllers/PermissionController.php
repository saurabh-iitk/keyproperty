<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\User;
use App\Models\State;
use App\Models\Module;
use App\Models\RoleModulePermission;
use App\Models\Permission;
use Auth;
use Alert;

class PermissionController extends Controller
{
    public function edit($id){
        
        $uid=Auth::user()->id;
        $user=User::where('id',$uid)->first();
        $title=$user->name." : Permission";
        $roles = Role::with(['modules.permission', 'modules.module'])->where('id', $id)->get();
        $modulePermissions = [];
        $roleName = '';
        
        $roles->transform(function($role) use(&$modulePermissions, &$roleName)
        {
            $roleName = $role->name;
            
            $role->modules->map(function($module) use(&$modulePermissions) {
                $modulePermissions[] = $module->module_id.'_'.$module->permission_id;
            });
        });
        
        $role = json_decode(json_encode([
            'name' => $roleName,
            'id' => $id,
            'permissions' => $modulePermissions
        ]));
        
        $modulesWithPermissions = Module::with('permissions')->get();
        
        return view('admin.permission.index',compact('title','role','modulesWithPermissions'));
    }
    public function update(Request $request, $id)
    {
        $role = Role::where('id', $id)->first();
        
        $modules_permissions = $request->modules_permissions;
        RoleModulePermission::where('role_id', $id)->delete();
        
        foreach ($modules_permissions as $module_permission)
        {
            $permission = explode('_', $module_permission);
            $module_permission_name = Permission::where('id', $permission[1])->first();
            
            RoleModulePermission::create([
                'role_id' => $id,
                'module_id' => $permission[0],
                'permission_id' => $permission[1],
                'module_permission_name' => $module_permission_name->name
            ]);
        }
        
        if(\Auth::user()->role_id === $role->id)
        {
            $roleModulePermission = RoleModulePermission::where('role_id', \Auth::user()->role_id)->pluck('module_permission_name');
        
            Session::put('permissions', $roleModulePermission);
        }
        

            return back()->with('pass', 'Permission updated Successfully...!'); 
  
     
    }
}
