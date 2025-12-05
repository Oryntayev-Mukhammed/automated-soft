@php
    $locales = config('core.locales', ['en', 'de']);
    $currentLocale = app()->getLocale();
    $path = trim(request()->path(), '/');
    $pathWithoutLocale = preg_replace('/^[a-zA-Z]{2}\/?/', '', $path);
@endphp

<header class="border-b border-slate-800 bg-slate-900/60 backdrop-blur">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
        <a href="{{ route('locale.home') }}" class="text-lg font-semibold text-cyan-300 hover:text-cyan-200">
            {{ config('app.name', 'App') }}
        </a>

        <nav class="flex items-center gap-6 text-sm text-slate-200">
            <a href="{{ route('locale.home') }}" class="hover:text-cyan-200">@lang('core::core.nav.home')</a>
        </nav>

        <div class="flex items-center gap-2">
            <span class="text-xs uppercase tracking-wide text-slate-400">@lang('core::core.nav.language')</span>
            <div class="flex items-center gap-1">
                @foreach ($locales as $locale)
                    @php
                        $target = trim($locale . ($pathWithoutLocale ? '/' . $pathWithoutLocale : ''), '/');
                    @endphp
                    <a
                        href="/{{ $target }}"
                        class="rounded px-2 py-1 text-xs font-semibold transition @if ($locale === $currentLocale) bg-cyan-500 text-slate-950 @else text-slate-200 hover:bg-slate-800 hover:text-cyan-200 @endif"
                    >
                        {{ strtoupper($locale) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
