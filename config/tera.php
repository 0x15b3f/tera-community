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

    /*
     | Mirror: a Firebase Realtime Database in the app's own project that holds
     | the same directory data, because this host answers outside requests with
     | a JavaScript challenge (and blocks some hostnames) so the app cannot use
     | an API here. Public read, writes only from this server through the
     | service account that already lives on the host for FCM. The site pushes
     | the whole snapshot after any change.
     */
    'mirror' => [
        'enabled' => env('TERA_MIRROR_ENABLED', true),
        'url' => env('TERA_MIRROR_URL', 'https://tera-app-999b8-default-rtdb.europe-west1.firebasedatabase.app/tera.json'),
        'credentials' => env('TERA_MIRROR_CREDENTIALS', storage_path('firebase-service-account.json')),
        'timeout' => (int) env('TERA_MIRROR_TIMEOUT', 10),
        'connect_timeout' => (int) env('TERA_MIRROR_CONNECT_TIMEOUT', 4),
    ],

    // Search Console / Bing Webmaster meta-tag verification (value only, optional).
    'google_verification' => env('TERA_GOOGLE_VERIFICATION'),
    'bing_verification' => env('TERA_BING_VERIFICATION'),
];
