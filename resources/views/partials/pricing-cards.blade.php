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
            'Automation commands enabled',
            'Role-based approvals',
        ],
        'pro' => [
            'Unlimited residential units',
            'Priority support and onboarding',
            'Advanced integrations',
        ],
    ];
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
        $ctaClass = $plan->max_residential_units ? 'btn-outline' : 'btn-primary';
    @endphp

    <div class="pricing-card {{ $isHighlight ? 'highlight' : '' }}">
        <h3>{{ $plan->name }}</h3>
        <p class="price">{{ $priceLabel }} / month</p>
        <p style="margin: 0 0 18px; color: var(--muted);">{{ $unitLabel }}</p>
        <ul>
            @foreach ($features as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>
        <a class="btn {{ $ctaClass }}" href="{{ $trialHref }}">{{ $ctaLabel }}</a>
    </div>
@empty
    <div class="pricing-card">
        <h3>Starter</h3>
        <p class="price">Ksh 5k / month</p>
        <ul>
            <li>Up to 100 residential units</li>
            <li>Residents, invoices, and payments</li>
            <li>Core dashboards and exports</li>
        </ul>
        <a class="btn btn-outline" href="{{ $trialHref }}">Start trial</a>
    </div>
    <div class="pricing-card highlight">
        <h3>Standard</h3>
        <p class="price">Ksh 10k / month</p>
        <ul>
            <li>Up to 500 residential units</li>
            <li>Automation commands enabled</li>
            <li>Role-based approvals</li>
        </ul>
        <a class="btn btn-primary" href="{{ $trialHref }}">Start trial</a>
    </div>
    <div class="pricing-card">
        <h3>Pro</h3>
        <p class="price">Ksh 20k / month</p>
        <ul>
            <li>Unlimited residential units</li>
            <li>Priority support and onboarding</li>
            <li>Advanced integrations</li>
        </ul>
        <a class="btn btn-primary" href="{{ $trialHref }}">Talk to sales</a>
    </div>
@endforelse

