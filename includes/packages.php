<?php

declare(strict_types=1);

/*
 * Prototype catalog. All prices, delivery times, terms and bank details
 * below are SAMPLE content. Edit here; pricing, checkout and confirmation
 * pages all read from this file.
 */
return [
    'packages' => [
        'starter' => [
            'name'          => 'Starter',
            'price'         => 'RM 800',
            'billing'       => 'per project',
            'monthly'       => '',
            'price_label'   => 'RM 800 per project',
            'best_for'      => 'One-off fixes, landing pages and small scripts',
            'description'   => 'Fast, on-demand custom scripts, bug fixes, landing pages, or small feature builds tailored to your request.',
            'delivery'      => '3-5 working days',
            'features'      => [
                'Custom web pages, scripts & automation helpers',
                'API integrations, form handlers & UI fixes',
                'Clean, documented source code delivered fast',
                '2 revision rounds until it works as needed',
            ],
            'popular'       => false,
            'buyable'       => true,
            'cta_label'     => 'Choose Starter',
            'cta_href'      => 'payment.php?package=starter',
        ],
        'plus' => [
            'name'          => 'Plus',
            'price'         => 'RM 1,500',
            'billing'       => 'one-time setup',
            'monthly'       => '',
            'price_label'   => 'RM 1,500 one-time setup',
            'best_for'      => 'Answering WhatsApp customers 24/7 or extracting invoices',
            'description'   => 'A production-ready AI agent for Customer Support (24/7 WhatsApp/Web), Invoice & Document Extraction, or Sales Follow-up.',
            'delivery'      => 'About 2 weeks',
            'features'      => [
                '1 dedicated agent (Support, Invoice or Sales)',
                'Claude, Gemini & GPT routing per task',
                'WhatsApp, Email, CRM or Sheet integration',
                '30 days of post-launch tuning included',
            ],
            'popular'       => false,
            'buyable'       => true,
            'cta_label'     => 'Choose Plus',
            'cta_href'      => 'payment.php?package=plus',
        ],
        'premium' => [
            'name'          => 'Premium',
            'price'         => 'RM 4,500',
            'billing'       => 'setup',
            'monthly'       => '+ RM 600/month',
            'price_label'   => 'RM 4,500 setup + RM 600/month',
            'best_for'      => 'An assistant that knows your SOPs and automates 2 workflows',
            'description'   => 'A ready-to-deploy AI solution that automates everyday business tasks, answers company-specific questions and improves operational efficiency.',
            'delivery'      => '3-4 weeks',
            'features'      => [
                'AI trained on your company documents and SOPs',
                'One personalised agent for a specific business function',
                'Up to 2 automated business workflows',
                'Claude, Gemini & GPT routing per task',
                'Ongoing monitoring with a monthly performance report',
            ],
            'popular'       => true,
            'buyable'       => true,
            'cta_label'     => 'Choose Premium',
            'cta_href'      => 'payment.php?package=premium',
        ],
        'custom' => [
            'name'          => 'Custom',
            'price'         => 'From RM 9,500',
            'billing'       => 'setup',
            'monthly'       => '+ RM 1,200/month',
            'price_label'   => 'From RM 9,500 setup + RM 1,200/month',
            'best_for'      => 'Complex automation across several systems',
            'description'   => 'Multi-agent workflows custom-engineered around your proprietary rules, internal databases, and APIs.',
            'delivery'      => 'Scoped on a call',
            'features'      => [
                'Multi-step autonomous agent orchestration',
                'Custom ERP, SQL & internal API tool calls',
                'Company documents, SOPs and databases connected for context-aware answers',
                'Personalised AI memory',
            ],
            'popular'       => false,
            'buyable'       => false,
            'cta_label'     => 'Book a call',
            'cta_href'      => 'payment.php?package=custom',
        ],
    ],

    'monthly_fee_note' => 'Monthly fee covers hosting, monitoring, AI model usage and support.',

    // Compact "Terms at a glance" strip (sample wording).
    'terms' => [
        ['icon' => 'bi-clock',        'label' => 'Delivery',     'text' => 'Starter 3-5 days, Plus about 2 weeks, Premium 3-4 weeks. Custom is scoped on a call.'],
        ['icon' => 'bi-receipt',      'label' => 'Payment',      'text' => '50% deposit to start, 50% on delivery. Monthly fees start after go-live.'],
        ['icon' => 'bi-percent',      'label' => 'Tax',          'text' => 'Prices exclude SST.'],
        ['icon' => 'bi-arrow-repeat', 'label' => 'Revisions',    'text' => '2 revision rounds for Starter and Plus. Refund policy is agreed in your invoice.'],
    ],

    // "What happens next" steps shown on checkout and confirmation.
    'timeline' => [
        ['title' => 'Invoice by email',  'text' => 'We send your invoice and onboarding details within 1 business day.'],
        ['title' => '50% deposit',       'text' => 'Pay the deposit by your chosen method to reserve your slot.'],
        ['title' => 'Kickoff call',      'text' => 'We confirm scope, access and timeline with you.'],
        ['title' => 'Build & delivery',  'text' => 'We build, you review, and we go live. The balance is due on delivery.'],
    ],

    'payment_methods' => [
        'FPX Online Banking'  => 'Maybank2u, CIMB Clicks, Public Bank, RHB & major Malaysian banks',
        'Credit / Debit Card' => 'Visa & Mastercard (local or international)',
        'DuitNow QR'          => 'Instant scan & pay via any Malaysian banking app or e-wallet',
        'Bank Transfer'       => 'Manual IBFT / GIRO transfer with official company invoice',
    ],

    'payment_method_icons' => [
        'FPX Online Banking'  => 'bi-bank',
        'Credit / Debit Card' => 'bi-credit-card',
        'DuitNow QR'          => 'bi-qr-code',
        'Bank Transfer'       => 'bi-arrow-left-right',
    ],

    'bank_details' => [
        'bank'           => 'Maybank',
        'account_name'   => 'reka.ai Sdn Bhd',
        'account_number' => '5140 1234 5678',
    ],
];
