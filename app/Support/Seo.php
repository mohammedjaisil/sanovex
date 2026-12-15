<?php

namespace App\Support;

/**
 * Builds the per-page SEO payload: title, description, canonical URL,
 * Open Graph / Twitter tags and JSON-LD structured data.
 */
class Seo
{
    public string $title;

    public string $description;

    public string $canonical;

    public string $image;

    public string $type = 'website';

    public bool $index = true;

    /** @var array<int, array{name: string, url: string}> */
    public array $breadcrumbs = [];

    /** @var array<int, array<string, mixed>> */
    public array $schema = [];

    public function __construct(string $title, string $description, ?string $path = null)
    {
        $site = config('site.name');
        $this->title = $title === $site ? $site.' | '.config('site.tagline') : $title.' | '.$site;
        $this->description = \Illuminate\Support\Str::limit($description, 160, "…", preserveWords: true);
        $this->canonical = self::url($path ?? request()->path());
        $this->image = self::url('og-image.png');
    }

    public static function make(string $title, string $description, ?string $path = null): self
    {
        return new self($title, $description, $path);
    }

    /** Absolute URL on the canonical production origin, independent of the request host. */
    public static function url(string $path = ''): string
    {
        $path = trim($path, '/');

        return rtrim(config('site.url'), '/').($path === '' ? '/' : '/'.$path);
    }

    /** @param array<int, array{0: string, 1: string}> $trail [label, path] pairs after Home */
    public function breadcrumbs(array $trail): self
    {
        $this->breadcrumbs = [['name' => 'Home', 'url' => self::url()]];
        foreach ($trail as [$name, $path]) {
            $this->breadcrumbs[] = ['name' => $name, 'url' => self::url($path)];
        }

        return $this;
    }

    /** @param array<string, mixed> $node */
    public function addSchema(array $node): self
    {
        $this->schema[] = $node;

        return $this;
    }

    public function noindex(): self
    {
        $this->index = false;

        return $this;
    }

    /** Organization + WebSite graph, emitted on every page. */
    public static function organization(): array
    {
        $c = config('site.contact');
        $a = $c['address'];

        return [
            '@type' => 'Organization',
            '@id' => self::url().'#organization',
            'name' => config('site.name'),
            'alternateName' => config('site.short_name'),
            'url' => self::url(),
            'logo' => self::url('icons/logo-512.png'),
            'slogan' => config('site.tagline'),
            'description' => config('site.summary'),
            'email' => $c['email'],
            'telephone' => $c['phone_raw'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $a['street'].', '.$a['locality'],
                'addressLocality' => $a['city'],
                'addressRegion' => $a['region'],
                'postalCode' => $a['postal_code'],
                'addressCountry' => $a['country'],
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'India'],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => $c['email'],
                'telephone' => $c['phone_raw'],
                'areaServed' => 'IN',
                'availableLanguage' => ['English'],
                'hoursAvailable' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => $c['hours_spec']['days'],
                    'opens' => $c['hours_spec']['opens'],
                    'closes' => $c['hours_spec']['closes'],
                ],
            ]],
            'sameAs' => array_values(config('site.social', [])),
        ];
    }

    public function jsonLd(): string
    {
        $graph = [
            self::organization(),
            [
                '@type' => 'WebSite',
                '@id' => self::url().'#website',
                'url' => self::url(),
                'name' => config('site.name'),
                'inLanguage' => 'en-IN',
                'publisher' => ['@id' => self::url().'#organization'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $this->canonical.'#webpage',
                'url' => $this->canonical,
                'name' => $this->title,
                'description' => $this->description,
                'isPartOf' => ['@id' => self::url().'#website'],
                'about' => ['@id' => self::url().'#organization'],
                'inLanguage' => 'en-IN',
            ],
        ];

        if (count($this->breadcrumbs) > 1) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_map(fn ($crumb, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ], $this->breadcrumbs, array_keys($this->breadcrumbs)),
            ];
        }

        $graph = array_merge($graph, $this->schema);

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
        );
    }

    /** schema.org ItemList of Drug entries for a set of brands. */
    public static function drugList(string $name, array $brands, string $path): array
    {
        return [
            '@type' => 'ItemList',
            'name' => $name,
            'url' => self::url($path),
            'numberOfItems' => count($brands),
            'itemListElement' => array_map(fn ($brand, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => [
                    '@type' => 'Drug',
                    'name' => $brand['name'],
                    'activeIngredient' => $brand['composition'],
                    'manufacturer' => ['@id' => self::url().'#organization'],
                    'url' => self::url($path).'#'.Catalog::anchor($brand['name']),
                ],
            ], $brands, array_keys($brands)),
        ];
    }
}
