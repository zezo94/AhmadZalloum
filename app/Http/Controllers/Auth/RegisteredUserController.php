<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // نفس تحقق Breeze القياسي
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone'    => ['nullable','string','max:20'],
            'username' => ['nullable', 'string', 'alpha_dash', 'max:50', 'unique:users,username'],
        ]);

        // لو لم يُرسل username → ولّده من الاسم أو قبل الـ @ من الإيميل
        $username = $validated['username'] ?? static::makeUsername($validated['name'], $validated['email']);

        // ضَمّنه بعد التأكد من تفرده
        $username = static::uniqueUsername($username);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'username' => $username,
            'phone'    => $validated['phone'],
            'password' => $validated['password'], // cast 'hashed' بالموديل هيهشّه
            // role/profile_status لديهم قيم افتراضية من المايجريشن (user/active)
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Your account has been created successfully. Welcome!');    }

    /** اصنع اسم مستخدم أوّلي من الاسم أو الإيميل */
    protected static function makeUsername(string $name, string $email): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = Str::before($email, '@');
            $base = Str::slug($base);
        }
        return $base !== '' ? $base : 'user';
    }

    /** ضَمّن التفرد بإلحاق مُلحق رقمي عند الحاجة */
    protected static function uniqueUsername(string $base): string
    {
        $candidate = $base;
        $i = 1;
        while (User::where('username', $candidate)->exists()) {
            $i++;
            $candidate = $base.'-'.$i;
        }
        return $candidate;
    }
}
