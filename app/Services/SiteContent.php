<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class SiteContent
{
    private const SETTINGS_CACHE_KEY = 'site-content.settings';

    private const PAGE_CACHE_PREFIX = 'site-content.page.';

    /**
     * @var array<int, string>
     */
    private const KNOWN_PAGES = ['home', 'services', 'about', 'service-detail', 'global'];

    /**
     * Read a setting value using dot notation (e.g. "contact.phone").
     */
    public function setting(string $path, mixed $default = null): mixed
    {
        return Arr::get($this->allSettings(), $path, $default);
    }

    /**
     * Get the nested content array for a fixed page slug.
     *
     * @return array<string, mixed>
     */
    public function page(string $slug): array
    {
        return $this->pageRecord($slug)['content'];
    }

    /**
     * Read a nested content value from a fixed page using dot notation.
     */
    public function content(string $slug, string $path, mixed $default = null): mixed
    {
        return Arr::get($this->page($slug), $path, $default);
    }

    /**
     * Get the meta title for a fixed page, falling back to the given default.
     */
    public function metaTitle(string $slug, ?string $default = null): ?string
    {
        $metaTitle = $this->pageRecord($slug)['meta_title'];

        return is_string($metaTitle) && $metaTitle !== '' ? $metaTitle : $default;
    }

    /**
     * Get the meta description for a fixed page, falling back to the given default.
     */
    public function metaDescription(string $slug, ?string $default = null): ?string
    {
        $metaDescription = $this->pageRecord($slug)['meta_description'];

        return is_string($metaDescription) && $metaDescription !== '' ? $metaDescription : $default;
    }

    /**
     * Resolve a stored image path on the public disk to its public URL.
     */
    public function image(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Safely render simple heading syntax (newlines, [[brand]], **ink**) as HTML.
     *
     * @param  string|null  $lineBreakClass  Optional class for each <br>, e.g. to break only from a breakpoint up.
     */
    public function rich(?string $text, ?string $lineBreakClass = null): HtmlString
    {
        if ($text === null || $text === '') {
            return new HtmlString('');
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", $text);
        $escaped = e($normalized);
        $highlighted = (string) preg_replace('/\[\[(.+?)\]\]/s', '<span class="text-brand">$1</span>', $escaped);
        $emphasized = (string) preg_replace('/\*\*(.+?)\*\*/s', '<span class="text-ink">$1</span>', $highlighted);

        $lineBreak = $lineBreakClass === null ? '<br>' : '<br class="'.e($lineBreakClass).'">';

        return new HtmlString(str_replace("\n", $lineBreak, $emphasized));
    }

    /**
     * Build a WhatsApp chat URL from the configured contact number and optional message.
     */
    public function whatsappUrl(?string $message = null): string
    {
        $number = (string) preg_replace('/\D+/', '', (string) $this->setting('contact.whatsapp', ''));
        $base = 'https://wa.me/'.$number;

        if ($message === null || $message === '') {
            return $base;
        }

        return $base.'?text='.rawurlencode($message);
    }

    /**
     * Flush cached settings and/or page content.
     */
    public function flush(?string $pageSlug = null): void
    {
        if ($pageSlug !== null) {
            Cache::forget(self::PAGE_CACHE_PREFIX.$pageSlug);

            return;
        }

        Cache::forget(self::SETTINGS_CACHE_KEY);

        foreach (self::KNOWN_PAGES as $slug) {
            Cache::forget(self::PAGE_CACHE_PREFIX.$slug);
        }
    }

    /**
     * Load all settings groups from cache.
     *
     * @return array<string, array<string, mixed>>
     */
    private function allSettings(): array
    {
        /** @var array<string, array<string, mixed>> */
        return Cache::rememberForever(self::SETTINGS_CACHE_KEY, static function (): array {
            return Setting::query()
                ->get(['key', 'value'])
                ->mapWithKeys(static fn (Setting $setting): array => [
                    $setting->key => is_array($setting->value) ? $setting->value : [],
                ])
                ->all();
        });
    }

    /**
     * Load a single page's metadata and content from cache.
     *
     * @return array{title: ?string, meta_title: ?string, meta_description: ?string, content: array<string, mixed>}
     */
    private function pageRecord(string $slug): array
    {
        /** @var array{title: ?string, meta_title: ?string, meta_description: ?string, content: array<string, mixed>} */
        return Cache::rememberForever(self::PAGE_CACHE_PREFIX.$slug, static function () use ($slug): array {
            $page = Page::query()->where('slug', $slug)->first();

            if ($page === null) {
                return [
                    'title' => null,
                    'meta_title' => null,
                    'meta_description' => null,
                    'content' => [],
                ];
            }

            return [
                'title' => $page->title,
                'meta_title' => $page->meta_title,
                'meta_description' => $page->meta_description,
                'content' => is_array($page->content) ? $page->content : [],
            ];
        });
    }
}
