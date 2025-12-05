<x-core::layouts.master>
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-950 to-black py-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_25%_20%,rgba(34,211,238,0.25),rgba(15,23,42,0)),radial-gradient(circle_at_80%_0%,rgba(56,189,248,0.2),rgba(15,23,42,0))]"></div>
        <div class="relative mx-auto flex max-w-5xl flex-col gap-12 px-4">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-cyan-300">@lang('core::core.hero.kicker')</p>
                <h1 class="mt-3 text-3xl font-semibold text-white sm:text-4xl">
                    @lang('core::core.hero.title')
                </h1>
                <p class="mt-4 text-lg text-slate-200">
                    @lang('core::core.hero.subtitle')
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="{{ route('locale.home') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/30 transition hover:-translate-y-0.5 hover:bg-cyan-400"
                    >
                        @lang('core::core.hero.cta')
                    </a>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 shadow-lg shadow-cyan-500/10">
                    <p class="text-sm font-semibold text-cyan-300">01</p>
                    <p class="mt-2 text-base text-slate-100">@lang('core::core.hero.points.locales')</p>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 shadow-lg shadow-cyan-500/10">
                    <p class="text-sm font-semibold text-cyan-300">02</p>
                    <p class="mt-2 text-base text-slate-100">@lang('core::core.hero.points.layout')</p>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 shadow-lg shadow-cyan-500/10">
                    <p class="text-sm font-semibold text-cyan-300">03</p>
                    <p class="mt-2 text-base text-slate-100">@lang('core::core.hero.points.vite')</p>
                </div>
            </div>
        </div>
    </section>
</x-core::layouts.master>
