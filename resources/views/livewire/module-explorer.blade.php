<div>
    <div class="flex items-center gap-4 mb-6">
        <h1 class="text-3xl font-black text-primary uppercase">
            {{ $currentUnit->getTranslation('name', app()->getLocale()) }}
        </h1>
        <div class="badge badge-outline opacity-50">{{ $currentUnit->code }}</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <p class="text-base-content/60 italic">
            This is a dynamic view for: {{ $path }}
        </p>
    </div>
</div>
