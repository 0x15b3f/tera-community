<?php

return [
    /*
     | Public Facebook pages shown on /facebook through Facebook's official
     | Page Plugin (an iframe, no API key or token needed).
     */
    'facebook_pages' => [
        ['name' => 'قرية تيرة', 'url' => 'https://www.facebook.com/TiraOfficial/'],
        ['name' => 'أخبار تيرة', 'url' => 'https://www.facebook.com/Akhbar.Tira/'],
    ],

    /*
     | SEO. Keep false until the directory holds real data: while false, place,
     | teacher and category pages are marked noindex and left out of sitemap.xml.
     | Set TERA_INDEX_DIRECTORY=true in .env to let search engines index them.
     */
    'index_directory' => env('TERA_INDEX_DIRECTORY', false),

    // Search Console / Bing Webmaster meta-tag verification (value only, optional).
    'google_verification' => env('TERA_GOOGLE_VERIFICATION'),
    'bing_verification' => env('TERA_BING_VERIFICATION'),
];
