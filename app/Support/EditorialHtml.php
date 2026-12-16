<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

final class EditorialHtml implements AttributeSanitizerInterface
{
    public static function render(?string $html, bool $links = true): HtmlString
    {
        $config = (new HtmlSanitizerConfig)
            ->allowElement('img', ['src', 'alt'])->allowRelativeMedias()
            ->withAttributeSanitizer(new self);
        if ($links) {
            $config = $config->allowElement('a', ['href', 'title'])->allowLinkSchemes(['https'])->allowRelativeLinks();
        }
        foreach (explode(' ', 'p br h1 h2 h3 h4 h5 h6 ol ul li em strong b i u blockquote code pre table thead tbody tfoot tr th td caption hr') as $tag) {
            $config = $config->allowElement($tag);
        }
        foreach (explode(' ', 'script style iframe object embed form svg math template') as $tag) {
            $config = $config->dropElement($tag);
        }
        if (strlen($html ?? '') > 100000) {
            return new HtmlString(e($html));
        }

        return new HtmlString((new HtmlSanitizer($config))->sanitize($html ?? ''));
    }

    public function getSupportedElements(): array
    {
        return ['a', 'img'];
    }

    public function getSupportedAttributes(): array
    {
        return ['href', 'src'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        if ($attribute === 'href') {
            return Destination::link($value);
        }

        return str_starts_with($value, '/storage/') ? Destination::image(substr($value, 9)) : null;
    }
}
