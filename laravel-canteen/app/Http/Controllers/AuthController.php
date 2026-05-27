<?php

namespace App\Http\Controllers;

use App\Support\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = DB::table('loginusers')
            ->where('Username', $data['username'])
            ->where('PasswordHash', Canteen::sha256($data['password']))
            ->where('IsActive', true)
            ->first();

        if (!$user) {
            return back()->withInput(['username' => $data['username']])->with('error', 'Invalid username or password.');
        }

        $sessionUser = [
            'id' => $user->Id,
            'username' => $user->Username,
            'role' => $user->Role,
            'full_name' => Canteen::fullName($user->Username, $user->Role),
            'must_change_password' => (bool) $user->MustChangePassword,
        ];

        session()->regenerate();
        session(['user' => $sessionUser]);

        if ($user->Role !== 'SuperAdmin' && $user->MustChangePassword) {
            return redirect()->route('password.change')->with('info', 'For security, please change your password before using the system.');
        }

        return match ($user->Role) {
            'SuperAdmin' => redirect()->route('superadmin.dashboard'),
            'Staff' => redirect()->route('employee.dashboard'),
            default => redirect()->route('portal.dashboard'),
        };
    }

    public function logout()
    {
        session()->flush();
        session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgot()
    {
        return view('auth.forgot');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:Student,Teacher,Employee'],
            'user_id' => ['required', 'string'],
            'new_password' => ['required', 'confirmed', 'min:4'],
        ]);

        $hash = Canteen::sha256($data['new_password']);
        $role = $data['role'] === 'Employee' ? 'Staff' : $data['role'];

        $updated = DB::table('loginusers')
            ->where('Username', $data['user_id'])
            ->where('Role', $role)
            ->update(['PasswordHash' => $hash, 'MustChangePassword' => true]);

        if (!$updated) {
            return back()->with('error', 'Account not found.');
        }

        return redirect()->route('login')->with('info', 'Password reset successfully. You can now log in.');
    }

    public function changeForm()
    {
        return view('auth.change-password');
    }

    public function change(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'confirmed', 'min:4'],
        ]);

        $user = Canteen::user();
        $login = DB::table('loginusers')->where('Id', $user['id'])->first();

        if (!$login || $login->PasswordHash !== Canteen::sha256($data['current_password'])) {
            return back()->with('error', 'Current password is incorrect.');
        }

        DB::table('loginusers')->where('Id', $user['id'])->update([
            'PasswordHash' => Canteen::sha256($data['new_password']),
            'MustChangePassword' => false,
        ]);

        session(['user.must_change_password' => false]);

        return match ($user['role']) {
            'SuperAdmin' => redirect()->route('superadmin.dashboard')->with('info', 'Password changed successfully.'),
            'Staff' => redirect()->route('employee.dashboard')->with('info', 'Password changed successfully.'),
            default => redirect()->route('portal.dashboard')->with('info', 'Password changed successfully.'),
        };
    }
}
