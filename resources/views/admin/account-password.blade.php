@extends('admin.layout')
@section('title', 'Reset Admin Password')
@section('heading', 'Reset Admin Password')
@section('content')
<form method="POST" action="{{ route('admin.account.password.update') }}" class="max-w-xl space-y-5 rounded-xl bg-white p-6 shadow">
    @csrf
    @method('PUT')

    <div>
        <label for="current_password" class="mb-1 block text-sm font-medium">Current password</label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="w-full rounded-lg border px-3 py-2">
        @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password" class="mb-1 block text-sm font-medium">New password</label>
        <input id="password" type="password" name="password" autocomplete="new-password" required class="w-full rounded-lg border px-3 py-2">
        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm new password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="w-full rounded-lg border px-3 py-2">
    </div>

    <p class="text-xs text-gray-500">Use at least 8 characters with uppercase, lowercase, a number, and a symbol.</p>

    <button type="submit" class="rounded-lg bg-orange-600 px-5 py-2 font-medium text-white hover:bg-orange-700">Reset password</button>
</form>
@endsection
