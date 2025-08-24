<x-guest-layout title="Signup" bodyClass="page-signup">
  <h1 class="auth-page-title">Signup</h1>
    
  <form  method="POST" action="{{ route('signup.store') }}">
    @csrf
    
    <div class="form-group">
      <input type="email" name="email" placeholder="Your Email" />
    </div>
    <div class="form-group">
      <input type="password" name="password" placeholder="Your Password" />
    </div>
    {{-- <div class="form-group">
      <input type="password" name="password" placeholder="Repeat Password" />
    </div> --}}
    <hr />
    <div class="form-group">
      <input type="text" name="name" placeholder="Name" />
    </div> 
    <div class="form-group">
      <input type="text" name="phone" placeholder="Phone" />
    </div>
    <button class="btn btn-primary btn-login w-full">Register</button>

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
 Don't hane an account? -
  <a href="/signup.html"> Click here to Create one </a>
 </x-slot:footerLink>
</x-guest-layout>