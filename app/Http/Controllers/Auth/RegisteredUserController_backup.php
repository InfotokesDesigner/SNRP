<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Apresentar o formulário de registo.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Criar uma conta pendente de aprovação.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $role = Role::where('nome', 'Cidadão')
            ->where('ativo', true)
            ->first();

        if (!$role) {
            throw ValidationException::withMessages([
                'email' => 'Não foi possível efetuar o registo neste momento. Contacte o administrador.',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'ativo' => false,
        ]);

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Registo recebido com sucesso. A sua conta aguarda aprovação administrativa.');
    }
}
