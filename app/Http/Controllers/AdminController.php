<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'mahasiswa')->count();
        $totalBooks = Book::count();
        $activeLoans = Loan::whereIn('status', ['approved', 'pending'])->count(); // Count active loans including pending?
        $pendingLoans = Loan::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalUsers', 'totalBooks', 'activeLoans', 'pendingLoans'));
    }

    public function users()
    {
        $users = User::where('role', 'mahasiswa')->latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|integer|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_user',
            'description' => 'Created user: ' . $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Alert::success('Success', 'User created successfully!');
        return redirect()->route('admin.users.index');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|integer|unique:users,nim,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $userData = [
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_user',
            'description' => 'Updated user: ' . $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Alert::success('Success', 'User updated successfully!');
        return redirect()->route('admin.users.index');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_user',
            'description' => 'Deleted user: ' . $user->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Alert::success('Success', 'User deleted successfully!');
        return redirect()->route('admin.users.index');
    }

    public function logs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.logs', compact('logs'));
    }
}
