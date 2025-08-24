<x-guest-layout title="Login" bodyClass="page-login"> 

  <h1 class="auth-page-title">Login</h1>

  <form action="{{ route('login.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <input type="email" name="email" placeholder="Your Email" />
    </div>
    <div class="form-group">
      <input type="password" name="password" placeholder="Your Password" />
    </div>
    <div class="text-right mb-medium">
      <a href="/password-reset.html" class="auth-page-password-reset"
        >Reset Password</a
      >
    </div>

    <button class="btn btn-primary btn-login w-full">Login</button>

    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
  </form>

  <x-slot:footerLink>
    Already have an account? -
    <a href="/login.html"> Click here to login </a>
  </x-slot:footerLink>
</x-guest-layout>