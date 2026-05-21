<x-layout.app title="Регистрация — Haval Volgograd">
    <section class="max-w-md mx-auto px-margin-mobile py-section-gap">
        <h1 class="text-headline-lg font-semibold text-primary mb-2">Регистрация</h1>
        <p class="text-secondary mb-6">Создайте аккаунт для избранного и истории сервиса.</p>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4 bg-surface p-6 rounded-2xl border border-outline-variant">
            @csrf
            <div>
                <label class="text-label-sm text-secondary">Имя</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full mt-1 rounded-lg border border-outline-variant px-3 py-2">
                @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-label-sm text-secondary">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full mt-1 rounded-lg border border-outline-variant px-3 py-2">
                @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-label-sm text-secondary">Пароль</label>
                <input type="password" name="password" required class="w-full mt-1 rounded-lg border border-outline-variant px-3 py-2">
                @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-label-sm text-secondary">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" required class="w-full mt-1 rounded-lg border border-outline-variant px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-primary text-on-primary py-3 rounded-full font-label-sm">Зарегистрироваться</button>
        </form>

        <p class="text-center text-label-sm text-secondary mt-6">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Войти</a>
        </p>
    </section>
</x-layout.app>
