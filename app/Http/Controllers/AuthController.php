<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\SendPasswordResetLinkRequest;
use App\Http\Requests\ShowResetPasswordFormRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\APIService;
use App\Services\AuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly APIService $apiService,
        private readonly AuthService $authService,
    ) {}

    public function showLoginForm(): View
    {
        return view('auth.login', [
            'title' => 'Login',
            'next' => request()->query('next', null),
        ]);
    }

    public function login(LoginUserRequest $request): RedirectResponse
    {
        $nextPage = $request->input('next', null);
        $requestData = $request->except(['_method', '_token', 'next']);
        $userData = $this->authService->login($requestData);

        if (empty($userData['status'])) {
            return back()->with('warning', 'Invalid credentials. Please try again.');
        }

        // Use the extracted method to handle login
        $this->handleUserLogin($userData);

        return redirect($this->safeNextUrl($nextPage))
            ->with('success', 'You have successfully logged in.');
    }

    public function showRegistrationForm(): View|RedirectResponse
    {
        if (! $this->registrationOpen()) {
            return redirect()->route('login')->with('warning', 'New accounts cannot be created at the moment.');
        }

        return view('auth.register', [
            'title' => 'Register',
            'counties' => $this->apiService->getCounties(),
            'next' => request()->query('next', null),
        ]);
    }

    public function register(RegisterUserRequest $request): RedirectResponse
    {
        if (! $this->registrationOpen()) {
            return redirect()->route('login')->with('warning', 'New accounts cannot be created at the moment.');
        }

        // Honeypot validation: Reject if the hidden field is filled
        if (! empty($request->address)) {
            return redirect()->back()->with('error', 'Spam detected');
        }

        $nextPage = $request->input('next', null);
        $requestData = $request->except(['_method', '_token', 'next']);
        $userData = $this->authService->register($requestData);

        if (empty($userData['status'])) {
            return back()->withInput($request->except(['password', 'password_confirmation']))
                ->with('warning', 'We could not create your account just now. Please try again in a few minutes.');
        }

        // Use the extracted method to handle login
        $this->handleUserLogin($userData);

        return redirect($this->safeNextUrl($nextPage))
            ->with('success', 'Your account is ready and you are signed in. You can now follow Bills and make submissions on those open for public comment.');
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot_password', ['title' => 'Forgot Password']);
    }

    public function sendResetLinkEmail(SendPasswordResetLinkRequest $request): RedirectResponse
    {
        $linkSent = $this->authService->sendResetLinkEmail(['email' => $request->email]);
        if (! $linkSent) {
            return back()->with('warning', 'We could not find a user with that email address or account not active. Please try again');
        }

        return back()->with('success', 'A password reset link has been sent to your email. Please check your inbox and click the link to reset your password');
    }

    public function showResetPasswordForm(ShowResetPasswordFormRequest $request, string $token): View
    {
        return view('auth.reset_password', [
            'title' => 'Reset Password',
            'email' => $request->email,
            'token' => $token,
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $requestData = $request->except(['_method', '_token']);
        $passwordUpdated = $this->authService->updatePassword($requestData);
        if (! $passwordUpdated) {
            return back()->with('warning', 'There was a problem while updating your account password. Please try again');
        }

        return redirect(route('login'))->with('success', 'Your account password was successfully updated');
    }

    public function logout(Request $request): RedirectResponse
    {
        $userLoggedOut = $this->authService->logout();
        if (! $userLoggedOut) {
            return back()->with('warning', 'There was a problem while logging out your account. Please try again');
        }

        return back()->with('success', 'You are logged out successfully');
    }

    private function handleUserLogin(array $userData): void
    {
        // Extract the token and user data
        $user = $userData['data']['user'];
        $token = $userData['data']['token'];

        // Log the user into the current application using Sanctum
        Auth::loginUsingId($user['id'], true);

        // Store the user data in session
        session(['user' => $user]);

        // Store the token in session or cookie for further authenticated requests
        session(['api_token' => $token]);

        // Store the user role in session or cookie for further authenticated requests
        session(['role' => $user['role']]);
    }

    /** LegiTrack's System Settings > Public Website can close registration. */
    private function registrationOpen(): bool
    {
        return (bool) ($this->apiService->getSiteSettings()['site']['registration_enabled'] ?? true);
    }

    /**
     * Where to go after signing in or registering: the page the visitor came from, but only if it is a
     * page on this site. Anything else (another site, a scheme, "//host", the auth pages) goes home.
     */
    protected function safeNextUrl(?string $next): string
    {
        $path = trim((string) $next);

        if ($path === '' || preg_match('#^[a-z][a-z0-9+.-]*:|^[/\\\\]{2}|[\\\\\s]#i', $path)) {
            return route('home');
        }

        $path = '/'.ltrim($path, '/');

        if (preg_match('#^/(login|register|logout|forgot-password|reset-password)(/|\?|$)#', $path)) {
            return route('home');
        }

        return url($path);
    }
}
