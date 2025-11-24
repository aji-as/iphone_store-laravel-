@extends('layouts.app')

@section('title', 'Register - iPhone Store')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
    .iphone-bg {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      background-image:
        radial-gradient(circle at 10% 20%, rgba(54, 116, 181, 0.3) 0%, transparent 20%),
        radial-gradient(circle at 90% 80%, rgba(87, 143, 202, 0.3) 0%, transparent 20%),
        url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none" stroke="rgba(54, 116, 181, 0.05)" stroke-width="1"/></svg>');
    }
    .floating { animation: floating 3s ease-in-out infinite; }
    .floating-delay-1 { animation: floating 3s ease-in-out infinite; animation-delay: 0.5s; }
    .floating-delay-2 { animation: floating 3s ease-in-out infinite; animation-delay: 1s; }
    @keyframes floating { 0%{transform:translateY(0)}50%{transform:translateY(-15px)}100%{transform:translateY(0)} }
    .input-focus { transition: all 0.3s ease; }
    .input-focus:focus { box-shadow: 0 0 0 3px rgba(54,116,181,0.3); transform: translateY(-2px); }
    .btn-hover { transition: all 0.3s ease; }
    .btn-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
</style>

<div class="iphone-bg min-h-screen flex items-center justify-center p-4">
  <!-- Background hiasan -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-1/4 left-10 w-32 h-32 bg-gray-800/10 rounded-full blur-3xl floating"></div>
    <div class="absolute bottom-1/3 right-16 w-40 h-40 bg-white/10 rounded-full blur-3xl floating-delay-1"></div>
    <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-gray-800/5 rounded-full blur-3xl floating-delay-2"></div>
  </div>

  <!-- Card Register -->
  <div class="relative z-10 w-full max-w-sm sm:max-w-md">
    <div class="bg-white backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden">
      <div class="p-6 sm:p-8">
        <!-- Header -->
        <div class="text-center mb-6 sm:mb-8">
          <div class="mx-auto flex justify-center">
            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-14 h-14 sm:w-16 sm:h-16 flex items-center justify-center">
              <i class="fas fa-user-plus text-2xl sm:text-3xl text-gray-800"></i>
            </div>
          </div>
          <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold text-gray-900">Create Account</h2>
          <p class="mt-1 text-gray-600 text-sm sm:text-base">Sign up to get started</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="slide-in">
          @csrf

          <!-- Name -->
          <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-user text-gray-400"></i>
              </div>
              <input id="name" name="name" type="text" required
                class="input-focus pl-10 w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition duration-300"
                placeholder="Enter your full name" value="{{ old('name') }}">
            </div>
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Email -->
          <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400"></i>
              </div>
              <input id="email" name="email" type="email" required
                class="input-focus pl-10 w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition duration-300"
                placeholder="Enter your email" value="{{ old('email') }}">
            </div>
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Username -->
          <div class="mb-5">
            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-user text-gray-400"></i>
              </div>
              <input id="username" name="username" type="text" required
                class="input-focus pl-10 w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition duration-300"
                placeholder="Enter your username" value="{{ old('username') }}">
            </div>
            @error('username')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-5">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
              </div>
              <input id="password" name="password" type="password" required
                class="input-focus pl-10 pr-12 w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition duration-300"
                placeholder="Create a password">
            </div>
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <!-- Confirm Password -->
          <div class="mb-5">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
              </div>
              <input id="password_confirmation" name="password_confirmation" type="password" required
                class="input-focus pl-10 pr-12 w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent transition duration-300"
                placeholder="Confirm your password">
            </div>
          </div>

          <!-- Submit -->
          <div class="mb-5">
            <button type="submit"
              class="btn-hover w-full bg-gray-800 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-800">
              Create Account
            </button>
          </div>
        </form>

        <!-- Login link -->
        <div class="text-center text-sm text-gray-600">
          Already have an account? 
          <a href="{{ route('login') }}" class="font-medium text-gray-800 hover:text-gray-900">Sign in</a>
        </div>
      </div>
    </div>

    <div class="mt-4 text-center">
      <p class="text-gray-600 text-xs sm:text-sm">&copy; 2025 iPhone Store. All rights reserved.</p>
    </div>
  </div>
</div>
@endsection