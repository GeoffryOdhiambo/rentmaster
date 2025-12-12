<?php

return [
    'defaults' => [
        'registration' => [
            'label' => 'New member registration',
            'amount' => 1000,
            'frequency' => 'One-time',
            'description' => 'Applies once to new members when joining.',
        ],
        'annual_subscription' => [
            'label' => 'Annual subscription renewal',
            'amount' => 5000,
            'frequency' => 'Annually',
            'description' => 'Payable every year by all members.',
        ],
        'war_chest' => [
            'label' => 'War chest fund',
            'amount' => 5000,
            'frequency' => 'Monthly',
            'description' => 'Monthly contribution to the war chest fund.',
        ],
    ],
];
