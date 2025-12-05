<footer class="border-t border-slate-800 bg-slate-900/80">
    <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-6 text-sm text-slate-300 sm:flex-row sm:items-center sm:justify-between">
        <span>@lang('core::core.footer.credits', ['year' => date('Y'), 'app' => config('app.name')])</span>
        <span class="text-slate-500">@lang('core::core.footer.locale_note', ['locale' => strtoupper(app()->getLocale())])</span>
    </div>
</footer>
