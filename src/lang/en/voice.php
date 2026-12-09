<?php

return [

    'toggle' => [
        'label' => 'Voice guide',
        'short' => 'Voice',
        'enable' => 'Turn on step-by-step voice guide (Alt+Shift+S)',
        'disable' => 'Turn off voice guide (Alt+Shift+S)',
    ],

    'controls' => [
        'bar_aria' => 'Voice guide controls',
        'play' => 'Play',
        'pause' => 'Pause',
        'resume' => 'Resume',
        'stop' => 'Stop',
        'close' => 'Close voice guide',
        'prev' => 'Previous step',
        'next' => 'Next step',
        'listen' => 'Listen',
        'listening' => 'Stop',
        'speed_normal' => 'Normal speed',
        'speed_slow' => 'Slow speed',
        'speed_short_normal' => '1x',
        'speed_short_slow' => '0.8x',
        'speed_toggle_aria' => 'Switch speech speed between normal and slow',
        'step_counter' => 'Step :current of :total',
        'ready' => 'Voice guide is ready. Press Play to listen to the steps on this page.',
        'mode_enabled' => 'Voice guide enabled.',
        'unsupported' => 'This browser does not support voice synthesis.',
        'field_prefix' => 'Field',
        'required' => 'required',
    ],

    'home' => [
        'listen_page' => 'Listen to page guide',
        'listen_steps' => 'Listen to the 3 registration steps',
        'steps' => [
            'intro' => [
                'title' => 'About SAPANTREN',
                'text' => 'Welcome to SAPANTREN, the Priority Service Queue System for Vulnerable Groups at the Sumedang Regency Public Service Mall. This service provides priority queues without needing an account, designed for persons with disabilities, older adults, pregnant women, and vulnerable citizens.',
            ],
            'step_1' => [
                'title' => 'Step 1: Register',
                'text' => 'Step one, register for priority service. Select the Register online button, fill in your details, and choose the service you need. It takes about three minutes, and a family member or companion may fill it in for you.',
            ],
            'step_2' => [
                'title' => 'Step 2: Choose assistance',
                'text' => 'Step two, choose on-site assistance. Let us know if you need a wheelchair, a sign language interpreter, or a staff companion so our team can prepare it before you arrive.',
            ],
            'step_3' => [
                'title' => 'Step 3: Arrive and show your ticket',
                'text' => 'Step three, arrive when your turn is near. Save your queue number or download your ticket after registering. Bring your ID card, go to the priority counter, and show your ticket number or QR code to the officer.',
            ],
        ],
    ],

    'register' => [
        'listen_all' => 'Listen to all form steps',
        'listen_step' => 'Listen to step :number',
        'steps' => [
            'category' => [
                'title' => 'Part 1: Your category',
                'text' => 'Part one, your category. Choose the category that best fits you, such as person with a disability, older adult, pregnant woman, or other vulnerable resident. If you choose other vulnerable resident, please describe your condition clearly in the field below.',
            ],
            'identity' => [
                'title' => 'Part 2: Personal details',
                'text' => 'Part two, personal details matching your ID card. Enter your full name, your sixteen-digit national ID number, an active phone number for queue updates, date of birth, gender, and your full home address.',
            ],
            'service' => [
                'title' => 'Part 3: Choose a service',
                'text' => 'Part three, service. Open the service dropdown and select the Public Service Mall service you need today.',
            ],
            'assistance' => [
                'title' => 'Part 4: On-site assistance',
                'text' => 'Part four, on-site assistance. This section is optional. Check any assistance you need when you arrive, and enter your companion name if someone is accompanying you. When ready, press the Register and get queue number button at the bottom.',
            ],
        ],
    ],

    'check_queue' => [
        'listen_guide' => 'Listen to how to check your queue',
        'steps' => [
            'intro' => [
                'title' => 'How to check your queue ticket',
                'text' => 'Use this page to reopen your active queue ticket for today without needing an account.',
            ],
            'nik' => [
                'title' => 'Step 1: Enter your NIK',
                'text' => 'Step one, enter the sixteen-digit national ID number you used during registration.',
            ],
            'phone' => [
                'title' => 'Step 2: Enter your phone number',
                'text' => 'Step two, enter the phone number you registered with, then press Check my queue to open your ticket and view live status.',
            ],
        ],
    ],

    'ticket' => [
        'listen_ticket' => 'Listen to ticket details and next steps',
        'status_changed_prefix' => 'Queue status update.',
        'summary_template' => 'Your priority queue ticket. Queue number :number. Name :name. Service :service. Date :date. Service time :time. Current status :status. :remaining :message',
        'steps' => [
            'summary' => [
                'title' => 'Your ticket details',
                'text' => 'Here are the details of your priority queue ticket.',
            ],
            'save' => [
                'title' => 'Next steps',
                'text' => 'Keep this page open or select Download ticket at the top so you do not lose your number. This page refreshes automatically every five seconds. When your number is called, go to the priority counter and show your number or QR code to the officer.',
            ],
        ],
    ],

    'login' => [
        'listen_guide' => 'Listen to what this page is for',
        'steps' => [
            'intro' => [
                'title' => 'Officer sign-in page',
                'text' => 'This page is for SAPANTREN officers and administrators only. If you are a citizen registering for a priority queue, you do not need to sign in or create an account. Return to Home and select Register online.',
            ],
        ],
    ],

];
