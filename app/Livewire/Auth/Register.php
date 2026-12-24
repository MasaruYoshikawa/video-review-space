<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\GroupInvitationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.auth')]
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(Request $request): void
    {
        if ($request->filled('email')) {
            $this->email = strtolower(trim((string) $request->query('email')));
        }

        if ($request->filled('invite')) {
            session(['pending_group_invite_token' => (string) $request->query('invite')]);
        }
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        app(GroupInvitationService::class)->attachPendingInvitationsForUser(
            $user,
            session()->pull('pending_group_invite_token')
        );

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}
