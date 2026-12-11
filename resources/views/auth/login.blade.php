@include('layout.header')

<div class="min-h-screen bg-neutral-primary-soft pt-24">
    <div class="max-w-md mx-auto px-4">
        <div class="bg-white border border-default rounded-base shadow-md p-8">
            <h1 class="text-2xl font-semibold text-heading mb-4">Admin Login</h1>
            @if ($errors->any())
                <div class="mb-4 rounded-base bg-error-soft border border-error p-4 text-sm text-error">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-heading">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        class="w-full rounded-base border border-default bg-neutral-primary-soft px-3 py-2 text-body focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand-medium"
                        required autofocus>
                </div>

                <div>
                    <label for="password" class="block mb-2 text-sm font-medium text-heading">Password</label>
                    <input id="password" name="password" type="password"
                        class="w-full rounded-base border border-default bg-neutral-primary-soft px-3 py-2 text-body focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand-medium"
                        required>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center text-sm text-body">
                        <input type="checkbox" name="remember"
                            class="mr-2 rounded-base border border-default text-brand focus:ring-brand-medium">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                    class="w-full rounded-base bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                    Log in
                </button>
            </form>
        </div>
    </div>
</div>
