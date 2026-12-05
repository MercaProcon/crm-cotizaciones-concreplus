@php
    $user = auth()->user();

    $steps = [
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />',
            'title' => __('Novedad: se pide el folio'),
            'text' => __('Cada vez que guardes un seguimiento, vas a ver un campo para el folio de la cotización. Es para saber a cuál te refieres cuando un cliente tiene varias cotizaciones.'),
        ],
        [
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .672-3 1.5S10.343 11 12 11s3 .672 3 1.5-1.343 1.5-3 1.5m0-6V6m0 1v6m0 0v1m0-1c-1.657 0-3 .672-3 1.5s1.343 1.5 3 1.5 3-.672 3-1.5M12 3a9 9 0 100 18 9 9 0 000-18z" />',
            'title' => __('Al marcar "Ganada", pide el monto'),
            'text' => __('En cuanto cambies el estado a "Ganada", va a aparecer un campo nuevo para anotar cuánto se vendió. En los demás estados no se pide nada extra.'),
        ],
    ];
@endphp

<x-modal name="amount-feature-tour" :show="true" maxWidth="sm">
    <div x-data="{ step: 0, total: {{ count($steps) }}, dismissing: false,
            dismiss() {
                if (this.dismissing) return;
                this.dismissing = true;
                fetch('{{ route('amount-feature-tour.complete') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                }).finally(() => window.dispatchEvent(new CustomEvent('close-modal', { detail: 'amount-feature-tour' })));
            },
        }"
        class="p-8 text-center"
    >
        <img src="{{ asset('images/concreplus-logo.png') }}" alt="Concreplus" class="h-7 mx-auto mb-6">

        <div class="relative min-h-[160px] overflow-hidden">
            @foreach ($steps as $i => $step)
                <div
                    class="welcome-tour-step absolute inset-0"
                    :class="step === {{ $i }} ? 'z-10' : 'z-0'"
                    x-show="step === {{ $i }}"
                    x-cloak
                    x-transition:enter="transition ease-[cubic-bezier(0.77,0,0.175,1)] duration-[220ms]"
                    x-transition:enter-start="opacity-0 translate-x-3"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    x-transition:leave="transition ease-[cubic-bezier(0.23,1,0.32,1)] duration-[90ms]"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                >
                    <template x-if="step === {{ $i }}">
                        <div class="welcome-tour-icon-pop mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-procon-light">
                            <svg class="h-8 w-8 text-procon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                {!! $step['icon'] !!}
                            </svg>
                        </div>
                    </template>
                    <h2 class="text-base font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h2>
                    <p class="text-sm text-gray-600 leading-relaxed px-2">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-center gap-1.5 mt-6 mb-5">
            @foreach ($steps as $i => $step)
                <span class="h-1.5 rounded-full transition-all duration-150 ease-in-out"
                      :class="step === {{ $i }} ? 'w-5 bg-procon' : 'w-1.5 bg-gray-200'"></span>
            @endforeach
        </div>

        <div class="flex items-center justify-between gap-3">
            <button type="button"
                    x-show="step > 0"
                    x-on:click="step--"
                    x-cloak
                    class="text-sm text-gray-500 transition-transform duration-100 active:scale-95 hover:text-gray-700">
                {{ __('Atrás') }}
            </button>
            <span x-show="step === 0" class="text-sm text-transparent select-none">{{ __('Atrás') }}</span>

            <button type="button"
                    x-show="step < total - 1"
                    x-on:click="step++"
                    class="inline-flex items-center gap-1 rounded-md bg-procon px-4 py-2 text-sm font-semibold text-white transition-transform duration-100 active:scale-95 hover:bg-procon-dark">
                {{ __('Siguiente') }}
            </button>

            <button type="button"
                    x-show="step === total - 1"
                    x-cloak
                    x-on:click="dismiss()"
                    :disabled="dismissing"
                    class="inline-flex items-center gap-1 rounded-md bg-procon px-4 py-2 text-sm font-semibold text-white transition-transform duration-100 active:scale-95 hover:bg-procon-dark disabled:opacity-70">
                {{ __('Entendido') }}
            </button>
        </div>
    </div>
</x-modal>
