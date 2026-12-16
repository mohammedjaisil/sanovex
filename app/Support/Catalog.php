<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Read helpers over the brand register in config/site.php. */
class Catalog
{
    /** @return array<string, array<string, mixed>> */
    public static function segments(): array
    {
        return config('site.segments');
    }

    public static function segment(string $slug): ?array
    {
        $segment = config("site.segments.$slug");

        return $segment ? $segment + ['slug' => $slug] : null;
    }

    /** Flat list of every brand, each tagged with its segment. */
    public static function brands(): array
    {
        $all = [];
        foreach (self::segments() as $slug => $segment) {
            foreach ($segment['brands'] as $brand) {
                $all[] = $brand + ['segment' => $slug, 'segment_name' => $segment['name'], 'hue' => $segment['hue']];
            }
        }

        return $all;
    }

    public static function brandCount(): int
    {
        return count(self::brands());
    }

    public static function anchor(string $brand): string
    {
        return Str::slug($brand);
    }

    public static function find(string $name): ?array
    {
        return collect(self::brands())->first(fn ($b) => strcasecmp($b['name'], $name) === 0 || self::anchor($b['name']) === $name);
    }

    /**
     * Product picture: a real photo at public/images/products/{brand-slug}.{webp|png|jpg} if one has been added,
     * otherwise the illustrative render in public/images/packs.
     */
    public static function image(string $brand): string
    {
        static $cache = [];

        return $cache[$brand] ??= (function () use ($brand) {
            foreach (['webp', 'png', 'jpg', 'jpeg'] as $ext) {
                $rel = 'images/products/'.self::anchor($brand).'.'.$ext;
                if (is_file(public_path($rel))) {
                    return asset($rel).'?v='.filemtime(public_path($rel));
                }
            }

            return asset('images/packs/'.self::anchor($brand).'.webp');
        })();
    }
}
