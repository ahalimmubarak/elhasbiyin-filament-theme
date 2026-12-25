<?php

namespace Elhasbiyin\FilamentTheme;

use Closure;
use Elhasbiyin\FilamentTheme\Pages\Login;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class ElhasbiyinThemePlugin implements Plugin
{
    protected const DEFAULT_LOGO_PATH = 'vendor/elhasbiyin-theme/logo-elhasbiyin.png';
    protected const LEGACY_LOGO_PATH = 'images/logo-info-elhasbiyin.png';
    protected const DEFAULT_FAVICON_PATH = 'vendor/elhasbiyin-theme/favicon.png';
    protected const LEGACY_FAVICON_PATH = 'images/favicon.png';
    protected const DEFAULT_LOGIN_BG_PATH = 'vendor/elhasbiyin-theme/campus-bg.jpg';
    protected const LEGACY_LOGIN_BG_PATH = 'images/campus-bg.jpg';

    protected string $brandName = 'CMS Portal El-Hasbiyin';
    protected string $primaryColor = '#0b5e3f';
    protected string $primaryHoverColor = '#084730';
    protected string|Closure|null $logoPath = null;
    protected string|Closure|null $faviconPath = null;
    protected string $brandLogoHeight = '2.5rem';
    protected string $loginRouteSlug = 'masuk';
    protected string $loginHeading = 'Selamat Datang';
    protected string $loginSubheading = 'Masuk ke panel pengelolaan sistem kampus.';
    protected string $heroBadge = 'Institut Islam El-Hasbiyin Muaro Jambi';
    protected string $heroTitle = 'Sistem Manajemen Konten Institut Islam El-Hasbiyin';
    protected string $heroDescription = 'Panel terpadu pengelolaan layanan informasi dan akademik sivitas akademika Institut Islam El-Hasbiyin Muaro Jambi.';
    protected string|Closure|null $loginBackgroundUrl = null;
    protected string|Closure|null $siteUrl = null;
    protected string $siteButtonLabel = 'Lihat Situs';
    protected bool $enableProfile = true;

    /** @var array<string, string> */
    protected array $footerLinks = [
        'El-Hasbiyin' => 'https://elhasbiyin.ac.id/',
        'Arsip Berita' => 'https://info.elhasbiyin.ac.id/',
    ];

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'elhasbiyin-theme';
    }

    public function brandName(string $name): static
    {
        $this->brandName = $name;

        return $this;
    }

    public function logoPath(string|Closure|null $path): static
    {
        $this->logoPath = $path;

        return $this;
    }

    public function faviconPath(string|Closure|null $path): static
    {
        $this->faviconPath = $path;

        return $this;
    }

    public function loginRouteSlug(string $slug): static
    {
        $this->loginRouteSlug = $slug;

        return $this;
    }

    public function loginHeading(string $heading): static
    {
        $this->loginHeading = $heading;

        return $this;
    }

    public function loginSubheading(string $subheading): static
    {
        $this->loginSubheading = $subheading;

        return $this;
    }

    public function heroBadge(string $badge): static
    {
        $this->heroBadge = $badge;

        return $this;
    }

    public function heroTitle(string $title): static
    {
        $this->heroTitle = $title;

        return $this;
    }

    public function heroDescription(string $description): static
    {
        $this->heroDescription = $description;

        return $this;
    }

    public function loginBackgroundUrl(string|Closure|null $url): static
    {
        $this->loginBackgroundUrl = $url;

        return $this;
    }

    public function siteUrl(string|Closure|null $url, string $label = 'Lihat Situs'): static
    {
        $this->siteUrl = $url;
        $this->siteButtonLabel = $label;

        return $this;
    }

    /**
     * @param  array<string, string>  $links
     */
    public function footerLinks(array $links): static
    {
        $this->footerLinks = $links;

        return $this;
    }

    public function profile(bool $condition = true): static
    {
        $this->enableProfile = $condition;

        return $this;
    }

    public function getBrandName(): string
    {
        return $this->brandName;
    }

    public function getLoginHeading(): string
    {
        return $this->loginHeading;
    }

    public function getLoginSubheading(): string
    {
        return $this->loginSubheading;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->brandName($this->brandName)
            ->brandLogoHeight($this->brandLogoHeight)
            ->sidebarCollapsibleOnDesktop()
            ->login(Login::class)
            ->loginRouteSlug($this->loginRouteSlug)
            ->colors([
                'primary' => Color::hex($this->primaryColor),
            ])
            ->widgets([]);

        if ($this->enableProfile) {
            $panel->profile();
        }

        $panelId = $panel->getId();
        $loginRouteName = "filament.{$panelId}.auth.login";

        $panel
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => $this->renderCustomStyles($loginRouteName),
            )
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_START,
                fn (): string => $this->renderLoginHeroPanel($loginRouteName),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => $this->renderMobileLoginLinks(),
            );

        if ($this->siteUrl !== null) {
            $panel->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => Blade::render(
                    '<x-filament::button tag="a" :href="$url" target="_blank" rel="noopener noreferrer" color="gray" size="sm" icon="bi-box-arrow-up-right" outlined class="cms-site-btn" :title="$label" :aria-label="$label"><span class="cms-site-btn-label">{{ $label }}</span></x-filament::button>',
                    [
                        'url' => $this->resolveValue($this->siteUrl) ?: url('/'),
                        'label' => $this->siteButtonLabel,
                    ]
                ),
            );
        }
    }

    public function boot(Panel $panel): void
    {
        if ($panel->getBrandLogo() === null) {
            $panel->brandLogo($this->resolveLogoUrl());
        }

        if ($panel->getFavicon() === null) {
            $panel->favicon($this->resolveFaviconUrl());
        }
    }

    protected function resolveLogoUrl(): string
    {
        return $this->resolveAssetUrl(
            $this->logoPath,
            self::DEFAULT_LOGO_PATH,
            self::LEGACY_LOGO_PATH,
        );
    }

    protected function resolveFaviconUrl(): string
    {
        return $this->resolveAssetUrl(
            $this->faviconPath,
            self::DEFAULT_FAVICON_PATH,
            self::LEGACY_FAVICON_PATH,
        );
    }

    protected function resolveLoginBackgroundUrl(): string
    {
        return $this->resolveAssetUrl(
            $this->loginBackgroundUrl,
            self::DEFAULT_LOGIN_BG_PATH,
            self::LEGACY_LOGIN_BG_PATH,
        );
    }

    protected function resolveAssetUrl(string|Closure|null $value, string $defaultPath, ?string $legacyPath = null): string
    {
        $resolved = $this->resolveValue($value);

        if ($resolved === null || trim($resolved) === '') {
            if ($legacyPath !== null && ! is_file(public_path($defaultPath)) && is_file(public_path($legacyPath))) {
                return $this->versionedAssetUrl($legacyPath);
            }

            return $this->versionedAssetUrl($defaultPath);
        }

        if (preg_match('/^(https?:\/\/|\/\/|data:)/i', $resolved) === 1) {
            return $resolved;
        }

        return $this->versionedAssetUrl($resolved);
    }

    protected function versionedAssetUrl(string $relativePath): string
    {
        $cleanPath = ltrim($relativePath, '/');
        $url = asset($cleanPath);
        $fullPath = public_path($cleanPath);

        if (is_file($fullPath)) {
            $version = filemtime($fullPath);

            if ($version !== false) {
                return $url . '?v=' . $version;
            }
        }

        return $url;
    }

    protected function resolveValue(string|Closure|null $value): ?string
    {
        if ($value instanceof Closure) {
            try {
                $result = $value();

                return $result !== null ? (string) $result : null;
            } catch (\Throwable) {
                return null;
            }
        }

        return $value;
    }

    protected function renderCustomStyles(string $loginRouteName): string
    {
        $isLogin = request()->routeIs($loginRouteName);
        $bgUrl = $this->resolveLoginBackgroundUrl();
        $campusBg = e($bgUrl);
        $primary = $this->primaryColor;
        $primaryHover = $this->primaryHoverColor;

        $baseStyles = "
            .fi-btn.fi-color-primary:not(.fi-outlined),
            button.fi-color-primary:not(.fi-outlined),
            a.fi-btn.fi-color-primary:not(.fi-outlined) {
                background-color: {$primary} !important;
                color: #ffffff !important;
            }
            .fi-btn.fi-color-primary:not(.fi-outlined):hover:not(:disabled):not([aria-disabled='true']),
            button.fi-color-primary:not(.fi-outlined):hover:not(:disabled):not([aria-disabled='true']),
            a.fi-btn.fi-color-primary:not(.fi-outlined):hover:not(:disabled):not([aria-disabled='true']) {
                background-color: {$primaryHover} !important;
                color: #ffffff !important;
            }
            .fi-btn.fi-color-primary:not(.fi-outlined) svg,
            a.fi-btn.fi-color-primary:not(.fi-outlined) svg {
                color: #ffffff !important;
            }
            .dark img.fi-logo,
            .dark .fi-logo > img,
            .dark .fi-simple-header img {
                filter: brightness(0) invert(1);
            }
            @media (max-width: 639px) {
                .cms-site-btn .fi-btn-label,
                .cms-site-btn .cms-site-btn-label {
                    display: none !important;
                }
                .cms-site-btn {
                    padding-left: 0.5rem !important;
                    padding-right: 0.5rem !important;
                    gap: 0 !important;
                }
            }
        ";

        if (! $isLogin) {
            return "<style>{$baseStyles}</style>";
        }

        $loginStyles = "
            .fi-simple-layout {
                display: grid !important;
                grid-template-columns: 1fr;
                align-items: stretch !important;
                min-height: 100vh !important;
                min-height: 100dvh !important;
                padding: 0 !important;
                box-sizing: border-box;
            }
            .cms-login-hero {
                display: none;
            }
            .fi-simple-main-ctn {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                min-height: 100vh !important;
                min-height: 100dvh !important;
                padding: 1rem 1.25rem !important;
                width: 100% !important;
                box-sizing: border-box;
            }
            .fi-simple-main {
                max-width: 26rem !important;
                width: 100% !important;
                margin: 0 auto !important;
                border-radius: 0.75rem !important;
            }
            .cms-login-mobile-links {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                margin-top: 1.125rem;
                padding-top: 0.875rem;
                border-top: 1px solid rgba(15, 23, 42, 0.08);
            }
            .dark .cms-login-mobile-links {
                border-top-color: rgba(255, 255, 255, 0.1);
            }
            .cms-login-mobile-links a {
                display: inline-flex;
                align-items: center;
                white-space: nowrap;
                min-height: 2.25rem;
                padding: 0.45rem 0.9rem;
                border-radius: 9999px;
                background: rgba(11, 94, 63, 0.08);
                border: 1px solid rgba(11, 94, 63, 0.14);
                color: {$primary};
                font-size: 0.75rem;
                font-weight: 600;
                text-decoration: none;
                transition: background-color 0.15s ease, color 0.15s ease;
            }
            .cms-login-mobile-links a:hover {
                background: {$primary};
                color: #ffffff;
                text-decoration: none;
            }
            .cms-login-mobile-links a:focus-visible {
                outline: 2px solid {$primary};
                outline-offset: 2px;
            }
            .dark .cms-login-mobile-links a {
                background: rgba(52, 211, 153, 0.12);
                border-color: rgba(52, 211, 153, 0.22);
                color: #34d399;
            }
            .dark .cms-login-mobile-links a:hover {
                background: {$primary};
                border-color: {$primary};
                color: #ffffff;
            }
            .dark .cms-login-mobile-links a:focus-visible {
                outline-color: #34d399;
            }
            @media (min-width: 1024px) {
                .fi-simple-layout {
                    grid-template-columns: 1.15fr 1fr !important;
                }
                .fi-simple-main-ctn {
                    padding: 2rem 1.5rem !important;
                }
                .fi-simple-header .fi-logo {
                    display: none !important;
                }
                .cms-login-mobile-links {
                    display: none !important;
                }
                .cms-login-hero {
                    display: flex !important;
                    flex-direction: column;
                    justify-content: space-between;
                    gap: 2rem;
                    position: relative;
                    min-height: 100vh !important;
                    min-height: 100dvh !important;
                    height: 100% !important;
                    align-self: stretch !important;
                    padding: 3rem;
                    box-sizing: border-box;
                    color: #ffffff;
                    background-color: {$primary};
                    background-image:
                        linear-gradient(155deg, rgba(11, 94, 63, 0.72) 0%, rgba(4, 26, 19, 0.88) 100%),
                        url('{$campusBg}');
                    background-size: cover;
                    background-position: center;
                    overflow: hidden;
                }
            }
            .cms-login-hero-logo {
                height: 2.75rem;
                width: auto;
                object-fit: contain;
                filter: brightness(0) invert(1);
            }
            .cms-login-hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                padding: 0.35rem 0.85rem;
                border-radius: 9999px;
                background: rgba(255, 255, 255, 0.16);
                border: 1px solid rgba(255, 255, 255, 0.26);
                backdrop-filter: blur(6px);
                font-size: 0.8125rem;
                font-weight: 600;
                letter-spacing: 0.02em;
                margin-bottom: 1.25rem;
            }
            .cms-login-hero-title {
                font-size: 2rem;
                font-weight: 700;
                line-height: 1.25;
                margin: 0 0 1rem 0;
                color: #ffffff;
                text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
            }
            .cms-login-hero-desc {
                font-size: 0.95rem;
                line-height: 1.7;
                color: rgba(255, 255, 255, 0.88);
                max-width: 30rem;
                margin: 0;
                text-shadow: 0 1px 6px rgba(0, 0, 0, 0.2);
            }
            .cms-login-hero-footer {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem 1rem;
                padding-top: 1.5rem;
                border-top: 1px solid rgba(255, 255, 255, 0.16);
                font-size: 0.8125rem;
                color: rgba(255, 255, 255, 0.8);
            }
            .cms-login-hero-links {
                display: inline-flex;
                align-items: center;
                gap: 1rem;
                flex-wrap: wrap;
            }
            .cms-login-hero-link {
                color: rgba(255, 255, 255, 0.85);
                text-decoration: none;
                font-weight: 600;
                white-space: nowrap;
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                transition: color 0.15s ease;
            }
            .cms-login-hero-link:hover {
                color: #ffffff;
                text-decoration: underline;
            }
            .cms-login-hero-link:focus-visible {
                outline: 2px solid #ffffff;
                outline-offset: 3px;
                border-radius: 0.25rem;
            }
        ";

        return "<style>{$baseStyles}{$loginStyles}</style>";
    }

    protected function renderLoginHeroPanel(string $loginRouteName): string
    {
        if (! request()->routeIs($loginRouteName)) {
            return '';
        }

        $logoUrl = e($this->resolveLogoUrl());
        $badge = e($this->heroBadge);
        $title = e($this->heroTitle);
        $desc = e($this->heroDescription);
        $year = date('Y');
        $linksHtml = $this->buildFooterLinksHtml('cms-login-hero-link', '0.4');

        return <<<HTML
        <aside class="cms-login-hero" aria-label="Identitas Portal El-Hasbiyin">
            <div>
                <img src="{$logoUrl}" alt="Institut Islam El-Hasbiyin Muaro Jambi" class="cms-login-hero-logo" />
            </div>
            <div>
                <span class="cms-login-hero-badge">{$badge}</span>
                <h1 class="cms-login-hero-title">{$title}</h1>
                <p class="cms-login-hero-desc">{$desc}</p>
            </div>
            <div class="cms-login-hero-footer">
                <span>&copy; {$year} Institut Islam El-Hasbiyin Muaro Jambi</span>
                <div class="cms-login-hero-links">{$linksHtml}</div>
            </div>
        </aside>
        HTML;
    }

    protected function renderMobileLoginLinks(): string
    {
        if (empty($this->footerLinks)) {
            return '';
        }

        $items = [];
        foreach ($this->footerLinks as $label => $url) {
            $safeUrl = e($url);
            $safeLabel = e($label);
            $items[] = "<a href=\"{$safeUrl}\" target=\"_blank\" rel=\"noopener noreferrer\">{$safeLabel}</a>";
        }

        return '<div class="cms-login-mobile-links">' . implode('', $items) . '</div>';
    }

    protected function buildFooterLinksHtml(string $linkClass, string $sepOpacity): string
    {
        $items = [];
        $classAttr = $linkClass !== '' ? " class=\"{$linkClass}\"" : '';
        foreach ($this->footerLinks as $label => $url) {
            $safeUrl = e($url);
            $safeLabel = e($label);
            $items[] = "<a href=\"{$safeUrl}\" target=\"_blank\" rel=\"noopener noreferrer\"{$classAttr}>{$safeLabel}</a>";
        }

        return implode("<span style=\"opacity: {$sepOpacity};\">|</span>", $items);
    }
}
