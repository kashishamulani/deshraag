<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('admin_name')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'admin_name' => 'required|string',
            'admin_pass' => 'required|string',
        ]);

        $admin = AdminMaster::where('admin_name', $data['admin_name'])->first();

        if (!$admin || !$this->passwordMatches($admin, $data['admin_pass'])) {
            return back()
                ->withErrors(['admin_name' => 'Invalid username or password.'])
                ->onlyInput('admin_name');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_id', $admin->admin_id);
        $request->session()->put('admin_name', $admin->admin_name);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Supports bcrypt hashes, and legacy plain-text/MD5 passwords from the old
     * PHP system. Legacy passwords are upgraded to bcrypt on successful login.
     */
    private function passwordMatches(AdminMaster $admin, string $input): bool
    {
        $stored = $admin->admin_pass;

        // Already bcrypt
        if (str_starts_with($stored, '$2y$')) {
            return Hash::check($input, $stored);
        }

        // Legacy: plain text or md5
        if (hash_equals($stored, $input) || hash_equals($stored, md5($input))) {
            $admin->admin_pass = Hash::make($input);
            $admin->save();
            return true;
        }

        return false;
    }
}