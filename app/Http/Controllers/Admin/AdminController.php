<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\PayHistory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    //diect admin dashboard page
    public function dashboard(){
        $totalSaleAmt=PayHistory::sum('total_amt');
        $orderCount=Order::whereIn('status',[0,1])->count('status');
        $registerUser=User::where('role','user')->count('id');
     $pendingCount=Order::whereIn('status',[0])->count('status');

      return view('admin.dashboard.main',compact('totalSaleAmt','orderCount','registerUser','pendingCount'));
    }

    //new admin page
    public function createAdminPage(){
       return view('admin.account.newAdmin');
    }

    //new admin account
    public function createAdmin(Request $request){
       $this->checkAccountValidation($request);

       User::create([
        'name' =>$request->name,
        'email' =>$request->email,
        'password' =>Hash::make($request->password),
        'role' => 'admin',
       ]);
         Alert::success('Success Title', 'New Admin Account Created Successfully');
        return back();

    }

    //admin list
    public function adminList(){
        $admin=User::select('id','name','nickname','email','address','phone','provider','profile','role','created_at')
                     ->whereIn('role',['admin','superadmin'])

                    ->when(request('searchKey'),function($query){
                        $query->whereAny(['name','email','address','phone','provider','role'],'like','%'.request('searchKey').'%');
                    })
                     ->paginate(4);
        return view('admin.account.adminList',compact('admin'));
    }



    //admin delete
    public function adminDelete($id){
        User::where('id',$id)->delete();
        return back();
    }

    public function userList(){
        $user=User::select('id','name','nickname','email','address','phone','provider','profile','role','created_at')
                     ->where('role','user')

                    ->when(request('searchKey'),function($query){
                       $query->whereAny(['name','email','address','phone','provider','role'],'like','%'.request('searchKey').'%');
                   })
                     ->paginate(4);
        return view('admin.account.userList',compact('user'));
    }

    //delete user
    public function userDelete($id){
        User::where('id',$id)->delete();
        return back();
    }

    //check validation
    private function checkAccountValidation($request){
     $request->validate([
         'name' => 'required',
        'email' => 'required|unique:users,email',
        'password' => 'required|min:6|max:12',
        'confirmPassword' => 'required|min:6|max:12|same:password',
     ]);
    }
}
