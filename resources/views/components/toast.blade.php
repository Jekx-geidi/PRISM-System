{{-- Confirmation after a successful server mutation (UXS: no optimistic success). --}}
@if (session('toast'))
    <div role="status" class="mx-auto mt-4 max-w-3xl px-4">
        <p class="flex items-center gap-2 rounded-xl bg-emerald-50 p-3 text-sm font-medium text-emerald-900 ring-1 ring-emerald-300 dark:bg-emerald-950 dark:text-emerald-100">
            <x-lucide-circle-check class="size-5 shrink-0" aria-hidden="true" />
            {{ session('toast')['message'] }}
        </p>
    </div>
@endif
