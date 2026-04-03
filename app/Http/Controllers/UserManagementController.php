<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(): Response
    {
        $users = User::query()
            ->orderBy('name')
            ->with('roles:id,name')
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'roles' => $u->roles->pluck('name')->values()->all(),
            ]);

        return Inertia::render('Users/Index', [
            'users' => $users,
            'roleOptions' => $this->roleOptionsForForm(),
        ]);
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $allowed = $this->assignableRoleNames();

        $validated = $request->validate([
            'roles' => ['present', 'array'],
            'roles.*' => ['string', Rule::in($allowed)],
        ]);

        $next = $validated['roles'];

        if ($user->hasRole('super_admin') && ! in_array('super_admin', $next, true)) {
            $remaining = User::role('super_admin')->where('id', '!=', $user->id)->count();
            if ($remaining < 1) {
                return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus peran super admin dari pengguna terakhir.');
            }
        }

        $user->syncRoles($next);

        return redirect()->route('users.index')->with('success', 'Peran pengguna diperbarui.');
    }

    public function updateProfile(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        $user->save();

        return redirect()->route('users.index')->with('success', 'Profil pengguna diperbarui.');
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('users.index')->with('success', 'Kata sandi pengguna diperbarui.');
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    protected function roleOptionsForForm(): array
    {
        $q = Role::query()->where('guard_name', 'web')->orderBy('name');

        if (! auth()->user()?->hasRole('super_admin')) {
            $q->where('name', '!=', 'super_admin');
        }

        return $q->get(['id', 'name'])->map(fn (Role $r) => [
            'id' => $r->id,
            'name' => $r->name,
        ])->values()->all();
    }

    /**
     * @return array<int, string>
     */
    protected function assignableRoleNames(): array
    {
        return array_column($this->roleOptionsForForm(), 'name');
    }
}
