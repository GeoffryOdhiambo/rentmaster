@php
    $trialHref = $trialHref ?? '#trial';
    $plansCollection = $plans ?? collect();

    $planFeatures = [
        'starter' => [
            'Up to 100 residential units',
            'Residents, invoices, and payments',
            'Core dashboards and exports',
        ],
        'standard' => [
            'Up to 500 residential units',
            'Billing automation workflows',
            'Role-based access controls',
        ],
        'pro' => [
            'Unlimited residential units',
            'Priority onboarding and support',
            'Advanced integrations',
        ],
    ];

    $checkIcon = '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="mt-0.5 h-5 w-5 text-emerald-200"><path fill-rule="evenodd" d="M16.704 5.292a1 1 0 0 1 .004 1.416l-7.5 7.55a1 1 0 0 1-1.418.002L3.3 9.766a1 1 0 1 1 1.4-1.432l3.39 3.318 6.794-6.36a1 1 0 0 1 1.42 0Z" clip-rule="evenodd"/></svg>';
@endphp

@forelse ($plansCollection as $plan)
    @php
        $isHighlight = $plan->slug === 'standard';
        $priceLabel = $plan->price_kes % 1000 === 0
            ? 'Ksh ' . (int) ($plan->price_kes / 1000) . 'k'
            : 'Ksh ' . number_format($plan->price_kes);
        $unitLabel = $plan->max_residential_units
            ? 'Up to ' . number_format($plan->max_residential_units) . ' residential units'
            : 'Unlimited residential units';
        $features = $planFeatures[$plan->slug] ?? [$unitLabel, 'Dashboard, invoicing, and reporting', 'Support included'];
        $ctaLabel = $plan->max_residential_units ? 'Start trial' : 'Talk to sales';
        $ctaClass = $plan->max_residential_units
            ? 'border border-white/15 bg-white/5 text-white/90 hover:bg-white/10'
            : 'bg-gradient-to-br from-amber-400 to-amber-200 text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40';
        $cardClass = $isHighlight
            ? 'ring-1 ring-amber-300/50 bg-gradient-to-br from-white/12 to-amber-200/10'
            : 'bg-white/5';
    @endphp

    <div class="relative rounded-3xl border border-white/10 p-6 {{ $cardClass }}">
        @if ($isHighlight)
            <div class="absolute right-5 top-5 rounded-full border border-amber-300/40 bg-amber-200/10 px-3 py-1 text-xs font-semibold text-amber-100">
                Most popular
            </div>
        @endif

        <h3 class="font-display text-xl font-semibold text-white">{{ $plan->name }}</h3>
        <div class="mt-4 flex items-baseline gap-2">
            <div class="text-3xl font-semibold tracking-tight text-white">{{ $priceLabel }}</div>
            <div class="text-sm text-white/60">/ month</div>
        </div>
        <p class="mt-2 text-sm text-white/70">{{ $unitLabel }}</p>

        <ul class="mt-6 space-y-3 text-sm text-white/75">
            @foreach ($features as $feature)
                <li class="flex gap-3">{!! $checkIcon !!}<span>{{ $feature }}</span></li>
            @endforeach
        </ul>

        <a class="mt-7 inline-flex w-full items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold {{ $ctaClass }}" href="{{ $trialHref }}">
            {{ $ctaLabel }}
        </a>
    </div>
@empty
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
        <h3 class="font-display text-xl font-semibold text-white">Starter</h3>
        <div class="mt-4 flex items-baseline gap-2">
            <div class="text-3xl font-semibold tracking-tight text-white">Ksh 5k</div>
            <div class="text-sm text-white/60">/ month</div>
        </div>
        <p class="mt-2 text-sm text-white/70">Up to 100 residential units</p>
        <ul class="mt-6 space-y-3 text-sm text-white/75">
            <li class="flex gap-3">{!! $checkIcon !!}<span>Residents, invoices, and payments</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Core dashboards and exports</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Service charge setup</span></li>
        </ul>
        <a class="mt-7 inline-flex w-full items-center justify-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 hover:bg-white/10" href="{{ $trialHref }}">Start trial</a>
    </div>
    <div class="relative rounded-3xl border border-white/10 bg-gradient-to-br from-white/12 to-amber-200/10 p-6 ring-1 ring-amber-300/50">
        <div class="absolute right-5 top-5 rounded-full border border-amber-300/40 bg-amber-200/10 px-3 py-1 text-xs font-semibold text-amber-100">
            Most popular
        </div>
        <h3 class="font-display text-xl font-semibold text-white">Standard</h3>
        <div class="mt-4 flex items-baseline gap-2">
            <div class="text-3xl font-semibold tracking-tight text-white">Ksh 10k</div>
            <div class="text-sm text-white/60">/ month</div>
        </div>
        <p class="mt-2 text-sm text-white/70">Up to 500 residential units</p>
        <ul class="mt-6 space-y-3 text-sm text-white/75">
            <li class="flex gap-3">{!! $checkIcon !!}<span>Billing automation workflows</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Role-based access controls</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Priority implementation guidance</span></li>
        </ul>
        <a class="mt-7 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40" href="{{ $trialHref }}">Start trial</a>
    </div>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
        <h3 class="font-display text-xl font-semibold text-white">Pro</h3>
        <div class="mt-4 flex items-baseline gap-2">
            <div class="text-3xl font-semibold tracking-tight text-white">Ksh 20k</div>
            <div class="text-sm text-white/60">/ month</div>
        </div>
        <p class="mt-2 text-sm text-white/70">Unlimited residential units</p>
        <ul class="mt-6 space-y-3 text-sm text-white/75">
            <li class="flex gap-3">{!! $checkIcon !!}<span>Priority onboarding and support</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Advanced integrations</span></li>
            <li class="flex gap-3">{!! $checkIcon !!}<span>Unlimited estates/workspaces</span></li>
        </ul>
        <a class="mt-7 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-amber-200 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/30 hover:shadow-xl hover:shadow-amber-500/40" href="{{ $trialHref }}">Talk to sales</a>
    </div>
@endforelse
