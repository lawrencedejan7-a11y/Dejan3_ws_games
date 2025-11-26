<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request){
        $search = $request->input('search');
        $platform_users = User::when($search,function($query,$search){
             $query->where('username','LIKE','%' . $search . '%')
            ->orWhere('email','LIKE','%' . $search . '%');
        })  
            ->paginate(10)
            ->withQueryString();
    return view('admin.users.index', compact('platform_users'));
    }

    public function show(User $user){
        //we don't need to query the user by username anymore
        //because of getRouteKeyName in User model
        return view('admin.users.show',compact('user'));
    }

     public function block(User $user, Request $request)
    {
        $request->validate([
            'block_reason' => 'required|string|max:255',
        ]);

        $user->is_blocked = true;
        $user->block_reason = $request->input('block_reason');
        $user->save();

        return redirect()->back()->with('success', 'User blocked successfully.');
    }
}