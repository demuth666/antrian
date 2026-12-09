<?php

return [

    'title' => 'Register for priority service | SAPANTREN MPP SUMEDANG',
    'description' => 'Priority service registration form. Enter your personal details and choose the service and assistance you need.',
    'kicker' => 'Registration',
    'heading' => 'Register for priority service',
    'lead' => 'About 3 minutes, for you or someone you are supporting. Your queue number and QR code appear once the form is sent.',
    'meta' => 'Online form · 4 sections · no account',
    'form_label' => 'Registration form',
    'form_parts' => '4 sections',
    'stamp' => 'Priority',

    'category' => [
        'title' => 'Your category',
        'description' => 'Choose the one that fits best. If selecting Other vulnerable resident, state your condition clearly.',
        'vulnerable_label' => 'Vulnerable condition details',
        'vulnerable_hint' => 'describe your condition clearly',
        'vulnerable_placeholder' => 'Example: serious illness, post-surgery recovery, or disaster survivor',
    ],

    'identity' => [
        'title' => 'Personal details',
        'description' => 'As shown on your ID.',
        'name' => 'Full name',
        'nik' => 'National ID number',
        'nik_hint' => '16 digits',
        'phone' => 'Phone number',
        'phone_hint' => 'for queue updates',
        'birth_date' => 'Date of birth',
        'gender' => 'Gender',
        'gender_placeholder' => 'Select',
        'address' => 'Address',
        'address_placeholder' => 'Street, neighbourhood, village',
    ],

    'service' => [
        'title' => 'Service',
        'description' => 'What do you need help with?',
        'label' => 'Service type',
        'placeholder' => 'Select a service',
    ],

    'assistance' => [
        'title' => 'On-site assistance',
        'description' => 'Select everything you need. You may leave this empty.',
        'companion' => 'Companion name',
        'companion_hint' => 'if any',
    ],

    'submit' => 'Register and get a queue number',
    'submit_note_label' => 'Once the form is sent',
    'submit_note_value' => 'Queue number and QR code',
    'registered' => 'Already registered?',
    'check_queue' => 'Check my queue',

    'flash' => [
        'created' => 'Registration successful. Keep this page so you do not lose your ticket.',
        'existing' => 'You are already registered today. Here is your ticket.',
    ],

    'js' => [
        'incomplete' => 'Some fields are incomplete. Check the fields highlighted in red.',
        'processing' => 'Processing.',
    ],

];
