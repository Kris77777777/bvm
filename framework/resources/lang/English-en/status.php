<?php

return [
    'tracking' => [
        'sale_order' => [
            'arrived' => 'has update status to <b>arrived</b>',
            'discharged' => 'has confirmed vehicle <b>discharged</b> from customer location'
        ],
        'booking' => [
            'created' => 'has <b>created</b> the booking',
            'canceled' => 'has <b>canceled</b> the booking',
            'confirmed' => 'has <b>confirmed</b> the booking',
        ],
        'delivery' => [
            'created' => 'has <b>created</b> the delivery',
            'canceled' => 'has <b>canceled</b> the delivery',
            'confirmed' => 'has <b>confirmed</b> the delivery',
            'approved' => 'has <b>approved</b> the delivery',
            'start' => 'has <b>start</b> the delivery',
        ]
    ],
];