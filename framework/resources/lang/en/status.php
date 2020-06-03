<?php

return [
    'tracking' => [
        'order' => [
            'approaching' => 'has update status to <b>approaching</b>',
            'arrived' => 'has update status to <b>arrived</b>',
            'discharged' => 'has update status to <b>discharged</b>',
            'completed' => 'has update status to <b>completed</b>'
        ],
        'booking' => [
            'created' => 'has <b>created</b> the booking',
            'canceled' => 'has <b>canceled</b> the booking',
            'approved' => 'has <b>approved</b> the booking',
            'confirmed' => 'has <b>confirmed</b> the booking',
        ],
        'delivery' => [
            'created' => 'has <b>created</b> the delivery',
            'canceled' => 'has <b>canceled</b> the delivery',
            'confirmed' => 'has <b>confirmed</b> the delivery',
            'approved' => 'has <b>approved</b> the delivery',
            'start' => 'has <b>start</b> the delivery',
            'return' => 'has confirmed the delivery is <b>returning</b>',
            'arrived_in_parking' => 'has confirmed the delivery is <b>arrived in parking</b>',
        ]
    ],
];