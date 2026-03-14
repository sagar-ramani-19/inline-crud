<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select(['id','name','email','phone']);
            return DataTables::of($data)
                ->addColumn('action', function($row){
                    return '
                        <button class="btn btn-sm btn-info editBtn" data-id="'.$row->id.'">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn" data-id="'.$row->id.'">Delete</button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    // 🔹 CREATE (store)
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => bcrypt('123456'), // default password
        ]);

        return response()->json(['success' => true]);
    }

    // 🔹 UPDATE (from modal)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only(['name','email','phone']));

        return response()->json(['success' => true]);
    }

    public function inlineUpdate(Request $request)
    {
        $request->validate([
            'id'     => 'required|integer|exists:users,id',
            'column' => 'required|in:name,email,phone', // only allowed columns
            'value'  => 'required|string|max:255',
        ]);

        $user = User::findOrFail($request->id);
        $user->{$request->column} = $request->value;
        $user->save();

        return response()->json(['success' => true]);
    }

    // 🔹 DELETE
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}
