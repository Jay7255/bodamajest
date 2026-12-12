<?php
/*
 * ---------------------------------------------------------------------
 *  BUSINESS DETAILS - edit freely on GitHub (pencil icon), no coding needed.
 *  Keep the quotes ' ' and the commas at the end of each line exactly as they are.
 *  After you save ("Commit changes"), the website rebuilds itself in about a minute.
 * ---------------------------------------------------------------------
 */

return [
    'name'       => 'BODAMAJEST Fabrication and Construction',
    'short_name' => 'BODAMAJEST',
    'trade'      => 'Fabrication & Construction',

    // One-line value statement shown at the top of the home page
    'value' => 'Custom steel furniture, gates and structures, designed, welded and finished to order in Lusaka.',

    // Location
    'city'         => 'Lusaka',
    'country'      => 'Zambia',
    'country_code' => 'ZM',
    'address'      => 'Plot 1223 Kafue Road, Kuku Compound',
    'map_query'    => 'Kuku Compound, Kafue Road, Lusaka, Zambia', // what Google Maps searches for on the contact page

    // Phone numbers in international format (first one is the main number)
    'phones' => ['+260979606617', '+260767967459'],

    // WhatsApp number: digits only, with country code, no "+".
    // Booking requests and messages from the website are sent here.
    'whatsapp' => '260979606617',

    'email' => '', // optional public email address (hidden while empty)

    // Social links - paste the full address, leave empty to hide
    'social' => [
        'facebook'  => '',
        'instagram' => '',
        'tiktok'    => '',
        'linkedin'  => '',
    ],

    'hours' => 'Mon-Sat, 08:00-17:00', // shown on the contact page (leave '' to hide)

    // About text - each item is one paragraph
    'bio' => [
        'BODAMAJEST Fabrication and Construction is a metal fabrication and construction business based in Lusaka, Zambia. We design and weld custom steel pieces, from lounge furniture and coffee tables to gates, burglar bars and structural frames, and we take on building work.',
        'Every job is cut, welded and finished to the customer\'s own measurements. Tell us what you need, share a photo or a rough sketch, and we\'ll talk through sizes, materials and a quotation.',
    ],

    // Services: shown on the home page and in the booking form.
    // The key on the left (e.g. 'furniture') must stay short, lowercase, no spaces.
    'services' => [
        'furniture'    => ['label' => 'Custom steel furniture',      'text' => 'Sofa and lounge sets, coffee tables, chairs, beds and shelving, made to your measurements.'],
        'gates'        => ['label' => 'Gates, doors & burglar bars', 'text' => 'Sliding and swing gates, security doors and window bars for homes and businesses.'],
        'structures'   => ['label' => 'Steel structures & roofing',  'text' => 'Carports, shades, roof trusses, tank stands and other welded frames.'],
        'construction' => ['label' => 'Building & construction',     'text' => 'Construction and renovation work, from foundations to finishing.'],
        'repairs'      => ['label' => 'Welding & repairs',           'text' => 'Repairs and modifications to gates, furniture, frames and other steelwork.'],
        'quote'        => ['label' => 'Site visit & quotation',      'text' => 'We come and measure, talk through options and give you a price.'],
    ],

    // Time slots offered in the booking form
    'time_slots' => [
        'morning'   => 'Morning (08:00-12:00)',
        'afternoon' => 'Afternoon (12:00-15:00)',
        'late'      => 'Late afternoon (15:00-17:00)',
    ],

    // Days the business never takes bookings: 0 = Sunday, 1 = Monday ... 6 = Saturday
    // e.g. [0] blocks every Sunday. Leave [] to allow every day.
    'closed_weekdays' => [0], // closed on Sundays

    // How far ahead people can book (days)
    'booking_max_days' => 180,

    // Only needed if you connect your own domain (e.g. 'https://www.bodamajest.com').
    // Leave empty and GitHub fills in the right address automatically.
    'url' => '',
];
