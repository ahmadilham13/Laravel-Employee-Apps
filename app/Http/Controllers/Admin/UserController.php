<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ContractService;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Create a new UserController instance.
     */
    public function __construct(
        protected UserService $userService,
        protected RoleService $roleService,
        protected ContractService $contractService
    ) {}

    /**
     * Display a listing of the users.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $users = $this->userService->getPaginatedUsers(10, $search);

        return view('admin.users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $roles = $this->roleService->getAllRoles();
        $contracts = $this->contractService->allContracts();

        return view('admin.users.create', compact('roles', 'contracts'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name'],
            'contract_id' => ['nullable', 'exists:contracts,id'],
        ]);

        $validated['status'] = 'inactive';
        $validated['verification_sent_count'] = 1;

        $user = $this->userService->createUser($validated);

        event(new Registered($user));

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully. Verification email sent.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = $this->roleService->getAllRoles();
        $userRoles = $user->roles->pluck('name')->toArray();
        $contracts = $this->contractService->allContracts();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles', 'contracts'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'password' => ['nullable', Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name'],
            'contract_id' => ['nullable', 'exists:contracts,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'blocked'])],
        ]);

        $this->userService->updateUser($user, $validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $error = $this->userService->deleteUser($user, auth()->id());

        if ($error) {
            return redirect()->route('admin.users.index')
                ->with('error', $error);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Resend verification email to user.
     */
    public function resendVerification(User $user): RedirectResponse
    {
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'User email is already verified.');
        }

        $user->sendEmailVerificationNotification();
        
        $user->update([
            'verification_sent_count' => $user->verification_sent_count + 1
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Verification email sent to {$user->email}. (Total sent: {$user->verification_sent_count})");
    }
}
