<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\GlobalConfig;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Spatie\Permission\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view, or redirect away when registration is closed.
     */
    public function create(): Response|RedirectResponse
    {
        if (! $this->registrationOpen()) {
            return redirect()->route('login')->with('error', 'Registration is currently closed.');
        }

        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (! $this->registrationOpen()) {
            return redirect()->route('login')->with('error', 'Registration is currently closed.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $roleName = GlobalConfig::get('default_role', 'member');
        $role = Role::findByName($roleName, 'web');
        if ($role) {
            $user->assignRole($role);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    private function registrationOpen(): bool
    {
        return filter_var(GlobalConfig::get('registration_open', '1'), FILTER_VALIDATE_BOOLEAN);
    }
}
