<?php

/*
|--------------------------------------------------------------------------
| Sanovex Biologicals — site content & SEO configuration
|--------------------------------------------------------------------------
| Single source of truth for company details, navigation, the therapeutic
| segments and the brand register. Edit here; every page, the sitemap and
| the structured data update together.
*/

return [

    'name' => 'Sanovex Biologicals',
    'short_name' => 'Sanovex',
    'tagline' => 'Advancing Healthcare. Enriching Lives.',
    'motto' => 'Committed to Quality. Driven by Innovation.',
    'summary' => 'An emerging pharmaceutical company focused on developing, marketing and delivering quality medicines through a growing portfolio of trusted pharmaceutical brands.',

    // Canonical production origin. Used for canonical URLs, sitemap and Open Graph.
    'url' => env('SITE_URL', env('APP_URL', 'https://sanovexbio.com')),
    'locale' => 'en_IN',
    'founded' => '2026',

    'contact' => [
        'email' => 'info@sanovexbio.com',
        'careers_email' => 'careers@sanovexbio.com',
        'phone' => '+91 94472 39723',
        'phone_raw' => '+919447239723',
        'hours' => '9:30 AM to 5:30 PM',
        'hours_spec' => ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '09:30', 'closes' => '17:30'],
        'address' => [
            'street' => '39/7-1, 3rd Floor, 7th Main, Opp. Dr. Ambedkar College Ground',
            'locality' => 'Indiranagar, Bangalore North',
            'city' => 'Bengaluru',
            'region' => 'Karnataka',
            'postal_code' => '560038',
            'country' => 'IN',
            'country_name' => 'India',
        ],
        'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Opp+Dr+Ambedkar+College+Ground+7th+Main+Indiranagar+Bengaluru+560038',
    ],

    // Address the contact form notifies. Set MAIL_* in .env for delivery.
    'enquiry_recipient' => env('ENQUIRY_RECIPIENT', 'info@sanovexbio.com'),

    'nav' => [
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'products', 'label' => 'Products'],
        ['route' => 'quality', 'label' => 'Quality'],
        ['route' => 'market', 'label' => 'Market presence'],
        ['route' => 'business', 'label' => 'Partner with us'],
        ['route' => 'careers', 'label' => 'Careers'],
    ],

    'footer_links' => [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About us'],
        ['route' => 'products', 'label' => 'Products'],
        ['route' => 'quality', 'label' => 'Quality assurance'],
        ['route' => 'market', 'label' => 'Market presence'],
        ['route' => 'why', 'label' => 'Why Sanovex'],
        ['route' => 'business', 'label' => 'Business opportunities'],
        ['route' => 'careers', 'label' => 'Careers'],
        ['route' => 'contact', 'label' => 'Contact us'],
    ],

    'enquiry_types' => [
        'quote' => 'Get a quote',
        'product' => 'Product information',
        'distributor' => 'Distributor / stockist enquiry',
        'institutional' => 'Institutional business',
        'partnership' => 'Business partnership',
        'career' => 'Career opportunities',
        'general' => 'General enquiry',
    ],

    'careers' => [
        'Pharmaceutical sales & marketing',
        'Medical representatives',
        'Business development',
        'Product management',
        'Institutional sales',
        'Distribution & operations',
        'Administration',
    ],

    /*
    | Therapeutic segments and the brand register.
    | 'composition' is shown verbatim; keep it aligned with approved product information.
    */
    'segments' => [
        'cardiovascular-healthcare' => [
            'name' => 'Cardiovascular healthcare',
            'summary' => 'Pharmaceutical formulations supporting cardiovascular healthcare requirements.',
            'hue' => '#0B6E6E',
            'brands' => [
                ['name' => 'SANOSTAT', 'composition' => 'Atorvastatin 10 mg, 20 mg & 40 mg'],
                ['name' => 'TELMIVEX 40', 'composition' => 'Telmisartan 40 mg'],
                ['name' => 'CILNIVEX', 'composition' => 'Cilnidipine'],
            ],
        ],
        'nutritional-healthcare' => [
            'name' => 'Nutritional healthcare',
            'summary' => 'Products addressing nutritional supplementation and wellness requirements.',
            'hue' => '#B07D12',
            'brands' => [
                ['name' => 'OSTEOVEX D3', 'composition' => 'Calcium 500 mg + Vitamin D₃ 1000 IU'],
                ['name' => 'SANO VIT', 'composition' => 'Multivitamin, Multimineral + Zinc'],
                ['name' => 'SANOFER', 'composition' => 'Ferrous Ascorbate + Folic Acid'],
            ],
        ],
        'gastrointestinal-healthcare' => [
            'name' => 'Gastrointestinal healthcare',
            'summary' => 'Formulations addressing a range of gastrointestinal healthcare needs.',
            'hue' => '#3E7A3A',
            'brands' => [
                ['name' => 'PANTOVA', 'composition' => 'Pantoprazole 20 mg / 40 mg'],
                ['name' => 'PANCRENOVA', 'composition' => 'Pancreatin 10,000 (Lipase, Amylase & Protease)'],
                ['name' => 'SANO LIV', 'composition' => 'Ursodeoxycholic Acid 300 mg'],
                ['name' => 'RIFANEX', 'composition' => 'Rifaximin 300 mg / 550 mg'],
            ],
        ],
        'diabetic-healthcare' => [
            'name' => 'Diabetic healthcare',
            'summary' => 'Pharmaceutical products supporting the management of diabetes-related healthcare requirements.',
            'hue' => '#2F5DA8',
            'brands' => [
                ['name' => 'SANO GLIP', 'composition' => 'Sitagliptin 50 mg / 100 mg'],
                ['name' => 'SANO DAPA', 'composition' => 'Dapagliflozin 10 mg'],
            ],
        ],
        'pain-management' => [
            'name' => 'Pain management',
            'summary' => 'Products within the pain management, neuropathic care and anti-inflammatory therapeutic segment.',
            'hue' => '#A23E48',
            'brands' => [
                ['name' => 'CARTIVEX GDM', 'composition' => 'Glucosamine 750 mg + Diacerein 50 mg + Methyl Sulfonyl Methane (MSM) 250 mg'],
                ['name' => 'ETOVEX TH', 'composition' => 'Etoricoxib 60 mg + Thiocolchicoside 4 mg'],
                ['name' => 'SANO GABA M', 'composition' => 'Gabapentin 300 mg + Methylcobalamin 500 mcg'],
                ['name' => 'PREGAVEX NT', 'composition' => 'Pregabalin 75 mg + Nortriptyline 10 mg'],
                ['name' => 'SANO GABA NT', 'composition' => 'Gabapentin 100 mg + Nortriptyline 10 mg'],
                ['name' => 'PARANEX', 'composition' => 'Paracetamol IV'],
                ['name' => 'FEBUX', 'composition' => 'Febuxostat'],
            ],
        ],
        'anti-infective-therapy' => [
            'name' => 'Anti-infective therapy',
            'summary' => 'Pharmaceutical formulations across relevant anti-infective categories.',
            'hue' => '#6B4FA0',
            'brands' => [
                ['name' => 'MERONEX', 'composition' => 'Meropenem'],
            ],
        ],
        'general-healthcare' => [
            'name' => 'General healthcare',
            'summary' => 'A growing range of pharmaceutical products addressing diverse therapeutic requirements.',
            'hue' => '#4A5A66',
            'brands' => [
                ['name' => 'SANO MONT L', 'composition' => 'Levocetirizine 5 mg + Montelukast 10 mg'],
                ['name' => 'DEFLAZEN', 'composition' => 'Deflazacort 6 mg / 8 mg'],
                ['name' => 'VERTI VEX', 'composition' => 'Betahistine 8 mg / 16 mg'],
                ['name' => 'SILORIX', 'composition' => 'Silodosin'],
            ],
        ],
    ],

    'social' => [
        // 'linkedin' => 'https://www.linkedin.com/company/...',
    ],
];
