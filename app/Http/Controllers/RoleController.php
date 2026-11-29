<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\role;
use App\Models\role_user;
use App\Models\permision;
use App\Models\role_permision;
use App\classes\homeSetting;
use App\Models\partnerRequests;

class RoleController extends Controller
{

    public function create( ){
        $permisions=Permision::all();
        $setting = homeSetting::document(); 
        return view('admin.roles.create',['permisions'=>$permisions,'setting'=>$setting]);
        dd('create');
    }
    public function store( Request $request){
        // dd($request->all());
        $createdRole=role::create([
            "fa_title" => $request->fa_title,
            "en_title" => $request->en_title,
        ]);
        if(isset($request->permisions)){
            foreach ($request->permisions as $permision_id) {
                Role_permision::create([
                    'role_id'=>$createdRole->id,
                    'permision_id'=>$permision_id,
                ]);
            }
        }
        return to_route('role.list');
        dd('list');
    }
    public function list(){
        $roles=role::all();
        $permisions=Permision::all();
        $setting = homeSetting::document(); 
        return view('admin.roles.list',['roles'=>$roles , 'permisions'=>$permisions,'setting'=>$setting]);
        dd('list');
    }
    public function update( Request $request ){
        // dd($request->all());
        $role=role::find($request->role_id);
        $role->fa_title=$request->fa_title;
        $role->en_title=$request->en_title;
        $role->save();
        if(isset($request->permisions_selected)){
            Role_permision::where('role_id',$request->role_id)->delete();
            foreach ($request->permisions_selected as $permision_id) {
                Role_permision::create([
                    'role_id'=>$role->id,
                    'permision_id'=>$permision_id,
                ]);
            }
        }
        return to_route('role.list');
        dd('update');
    }
    public function delete( role $role ){
        
        foreach ($role->permisions as $permision) {
            $permision->pivot->delete();
        }
        $roles=role_user::where('role_id',$role->id)->get();
        foreach ($roles as $roleUser) {
            $roleUser->role_id=2;
            $roleUser->save();
        }
        $role->delete();
        return to_route('role.list');
        dd('delete');
    }
    public function getRole(role $role){
        $role->permisions;
        return response()->json($role);
    }
    public function getUsers(role $role){        
        return response()->json($role->users);
    }
    public function getpermisions(role $role){
        
        return response()->json($role->permisions);
    }
}
