@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'px-4 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-sm font-medium text-green-600 dark:text-green-400']) }}>
        {{ $status }}
    </div>
@endif
