<?php

namespace App\Support;

/** Small builders for JSON-LD (schema.org) so pages stay short. */
class Seo
{
    /** BreadcrumbList from [name => url] pairs, in order. The last item may omit its url. */
    public static function breadcrumbs(array $trail): array
    {
        $items = [];
        $i = 1;
        foreach ($trail as $name => $url) {
            $items[] = array_filter([
                '@type' => 'ListItem',
                'position' => $i++,
                'name' => $name,
                'item' => $url,
            ]);
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    /** Wrap one or more nodes in a single @graph document. */
    public static function graph(array ...$nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))];
    }
}
