<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);

        $query = User::query()
            ->with(['creator', 'account'])
            ->where('role', '!=', 'SUPER_ADMIN');

        if ($loginUser->role === 'ADMIN') {
            $query->where('account_id', $loginUser->account_id);
        }

        if (
            $loginUser->role === 'SUPER_ADMIN'
            && $request->filled('account_id')
        ) {
            $query->where('account_id', $request->integer('account_id'));
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('name', 'ILIKE', '%' . $search . '%')
                    ->orWhere('email', 'ILIKE', '%' . $search . '%');
            });
        }

        $users = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $accounts = collect();

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accounts = Account::query()
                ->orderBy('name')
                ->get();
        }

        $baseStatsQuery = User::query()
            ->where('role', '!=', 'SUPER_ADMIN')
            ->when(
                $loginUser->role === 'ADMIN',
                fn (Builder $builder) => $builder->where(
                    'account_id',
                    $loginUser->account_id
                )
            );

        $totalUsers = (clone $baseStatsQuery)->count();
        $totalAdmins = (clone $baseStatsQuery)
            ->where('role', 'ADMIN')
            ->count();
        $totalOperators = (clone $baseStatsQuery)
            ->whereIn('role', ['CUSTOMER_CARE', 'TECHNICIAN'])
            ->count();

        return view(
            'settings.users.index',
            compact(
                'users',
                'accounts',
                'totalUsers',
                'totalAdmins',
                'totalOperators'
            )
        );
    }

    public function create(): View
    {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);

        $accounts = collect();

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accounts = Account::query()
                ->where('status', 'ACTIVE')
                ->orderBy('name')
                ->get();
        }

        return view('settings.users.create', compact('accounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => [
                'required',
                Rule::in(['ADMIN', 'CUSTOMER_CARE', 'TECHNICIAN']),
            ],
        ];

        if ($loginUser->role === 'SUPER_ADMIN') {
            $rules['account_id'] = [
                'required',
                Rule::exists('accounts', 'id')->where('status', 'ACTIVE'),
            ];
        }

        $validated = $request->validate($rules);

        $accountId = $loginUser->role === 'SUPER_ADMIN'
            ? (int) $validated['account_id']
            : (int) $loginUser->account_id;

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'account_id' => $accountId,
            'created_by' => $loginUser->id,
        ]);

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'User tenant berhasil dibuat.');
    }

    public function edit(User $user): View|RedirectResponse
    {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);
        $this->ensureCanManageTarget($user);

        if ($user->role === 'SUPER_ADMIN') {
            return redirect()
                ->route('settings.users.index')
                ->with(
                    'error',
                    'Super Admin platform tidak dapat diedit dari menu ini.'
                );
        }

        $accounts = collect();

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accounts = Account::query()
                ->where('status', 'ACTIVE')
                ->orderBy('name')
                ->get();
        }

        return view('settings.users.edit', compact('user', 'accounts'));
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);
        $this->ensureCanManageTarget($user);

        if ($user->role === 'SUPER_ADMIN') {
            return back()->with(
                'error',
                'Super Admin platform tidak dapat diedit dari menu ini.'
            );
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => [
                'required',
                Rule::in(['ADMIN', 'CUSTOMER_CARE', 'TECHNICIAN']),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ];

        if ($loginUser->role === 'SUPER_ADMIN') {
            $rules['account_id'] = [
                'required',
                Rule::exists('accounts', 'id')->where('status', 'ACTIVE'),
            ];
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if ($loginUser->role === 'SUPER_ADMIN') {
            $updateData['account_id'] = (int) $validated['account_id'];
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'User tenant berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $loginUser = auth()->user();

        $this->ensureCanManageUsers($loginUser);
        $this->ensureCanManageTarget($user);

        if ($user->id === $loginUser->id) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        if ($user->role === 'SUPER_ADMIN') {
            return back()->with(
                'error',
                'Super Admin platform tidak dapat dihapus.'
            );
        }

        if (
            $loginUser->role !== 'SUPER_ADMIN'
            && is_null($user->created_by)
        ) {
            return back()->with(
                'error',
                'Akun utama tenant tidak dapat dihapus.'
            );
        }

        $user->delete();

        return back()->with('success', 'User tenant berhasil dihapus.');
    }

    private function ensureCanManageUsers(User $loginUser): void
    {
        if (
            !in_array(
                $loginUser->role,
                ['SUPER_ADMIN', 'ADMIN'],
                true
            )
        ) {
            abort(403);
        }

        if (
            $loginUser->role === 'ADMIN'
            && is_null($loginUser->account_id)
        ) {
            abort(403, 'Admin tidak terhubung ke tenant.');
        }
    }

    private function ensureCanManageTarget(User $target): void
    {
        $loginUser = auth()->user();

        if ($target->role === 'SUPER_ADMIN') {
            abort(404);
        }

        if ($loginUser->role === 'SUPER_ADMIN') {
            return;
        }

        if (
            (int) $target->account_id
            !==
            (int) $loginUser->account_id
        ) {
            abort(404);
        }

        if (
            is_null($target->created_by)
            && $target->id !== $loginUser->id
        ) {
            abort(403);
        }
    }
}