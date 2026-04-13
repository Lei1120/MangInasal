<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of users (Admin only)
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = User::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new user (Admin only)
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user in storage (Admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role' => 'sometimes|in:admin,staff,customer'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign role if provided (you need to add role column to users table)
        if (isset($validated['role'])) {
            $user->role = $validated['role'];
            $user->save();
        }

        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        // Check if user is viewing their own profile or is admin
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        // Check if user is editing their own profile or is admin
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage
     */
    public function update(Request $request, User $user)
    {
        // Check if user is updating their own profile or is admin
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        // Only admin can update role
        if (Auth::user()->isAdmin() && $request->has('role')) {
            $request->validate([
                'role' => 'in:admin,staff,customer'
            ]);
            $user->role = $request->role;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified user from storage (Admin only)
     */
    public function destroy(User $user)
    {
        // Prevent admin from deleting themselves
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }

    /**
     * Show change password form
     */
    public function showChangePasswordForm(User $user)
    {
        // Check if user is changing their own password or is admin
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('users.change-password', compact('user'));
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request, User $user)
    {
        // Check if user is updating their own password or is admin
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $rules = [
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];

        // If user is not admin and changing their own password, require current password
        if (Auth::id() === $user->id && !Auth::user()->isAdmin()) {
            $rules['current_password'] = 'required|current_password';
        }

        $validated = $request->validate($rules);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('users.show', $user)
            ->with('success', 'Password updated successfully');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect based on role
            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/kiosk');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect('/kiosk');
    }

    /**
     * User profile dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $orders = session()->get('orders', []);
        $userOrders = collect($orders)->where('customer_name', $user->name)->values();

        return view('users.dashboard', compact('user', 'userOrders'));
    }

    /**
     * API: Get authenticated user
     */
    public function apiGetUser(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * API: Get all users (Admin only)
     */
    public function apiGetUsers()
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $users = User::all();
        return response()->json($users);
    }

    /**
     * API: Create user via API
     */
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json($user, 201);
    }

    /**
     * API: Update user via API
     */
    public function apiUpdate(Request $request, User $user)
    {
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => [
                'sometimes',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    /**
     * API: Delete user via API (Admin only)
     */
    public function apiDestroy(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (Auth::id() === $user->id) {
            return response()->json(['error' => 'Cannot delete own account'], 400);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}