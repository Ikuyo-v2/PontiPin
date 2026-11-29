@extends('layout.app')

@section('title', 'Admin Access')

@section('content')
    <main class="flex flex-1 items-center justify-center bg-cream px-6 py-12">
        <section class="w-full max-w-md rounded-2xl bg-white p-8 shadow-sm ring-1 ring-ink/10">
            <p class="mb-2 text-[13px] font-semibold tracking-wide text-terracotta">PontiPin admin dashboard</p>
            <h1 class="font-display text-3xl text-ink">Admin access</h1>
            <p class="mt-2 text-sm text-ink/60">Enter the admin password to continue.</p>

            <form method="POST" action="{{ route('admin.access.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="admin-password" class="mb-2 block text-sm font-medium text-ink">Password</label>
                    <input
                        id="admin-password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-ink/15 px-4 py-3 text-sm text-ink outline-none transition focus:border-terracotta focus:ring-2 focus:ring-terracotta/20"
                        @error('password') aria-invalid="true" aria-describedby="admin-password-error" @enderror
                    >
                    @error('password')
                        <p id="admin-password-error" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-full bg-terracotta px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-terracotta/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-terracotta focus-visible:ring-offset-2">
                    Continue to admin
                </button>
            </form>
        </section>
    </main>
@endsection
