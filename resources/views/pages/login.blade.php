<x-layout.blank :pageTitle="$pageTitle">
    <div class="flex min-h-screen" x-data="{ showPw: false }">
        {{-- form side --}}
        <div class="flex w-full flex-col justify-center px-5 py-10 sm:px-10 lg:w-1/2" style="background-color: var(--tx-body-bg)">
            <div class="mx-auto w-full max-w-sm">
                <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white"><x-icon name="play" :size="18" /></span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>

                <h1 class="text-2xl font-bold text-heading" x-text="$t('auth.loginTitle')"></h1>
                <p class="mt-1.5 text-sm text-muted" x-text="$t('auth.loginSubtitle')"></p>

                <div class="mt-7">
                    @if ($errors->any())
                        <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-300">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ request('redirect') }}" />
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                            <input name="email" type="email" value="{{ old('email', \App\Support\MockUsers::DEMO_EMAIL) }}" :placeholder="$t('auth.emailPlaceholder')"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                            <div class="relative">
                                <input name="password" :type="showPw ? 'text' : 'password'" value="{{ \App\Support\MockUsers::DEMO_PASSWORD }}" :placeholder="$t('auth.passwordPlaceholder')"
                                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 pr-10 text-sm text-body" />
                                <button type="button" @click="showPw = !showPw" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                    <template x-if="showPw"><x-icon name="eye-off" :size="18" /></template>
                                    <template x-if="!showPw"><x-icon name="eye" :size="18" /></template>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="h-11 w-full rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600" x-text="$t('auth.signIn')"></button>
                    </form>
                </div>

                <p class="mt-5 text-center text-sm text-muted">
                    <span x-text="$t('auth.noAccount')"></span>
                    <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400" x-text="$t('auth.createOne')"></a>
                </p>

                <div class="mt-6 rounded-lg border border-themed bg-brand-50 px-4 py-3 text-xs text-brand-700 dark:bg-brand-500/10 dark:text-brand-300"
                    x-text="$t('auth.demoHint', { email: '{{ \App\Support\MockUsers::DEMO_EMAIL }}', password: '{{ \App\Support\MockUsers::DEMO_PASSWORD }}' })"></div>

                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm text-muted transition hover:text-body">
                    <x-icon name="chevron-left" :size="16" /> <span x-text="$t('auth.backHome')"></span>
                </a>
            </div>
        </div>

        {{-- visual side --}}
        <div class="relative hidden lg:block lg:w-1/2">
            <img src="{{ \App\Support\StData::authSidebarUrl() }}" alt="" class="absolute inset-0 h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-tr from-gray-950/90 via-brand-900/60 to-brand-600/40"></div>
            <div class="absolute bottom-12 left-12 right-12 text-white">
                <h2 class="text-3xl font-extrabold leading-tight" x-text="$t('footer.tagline')"></h2>
            </div>
        </div>
    </div>
</x-layout.blank>
