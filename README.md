# HTMLPurifier for Laravel 5 to 13

[![Build Status](https://travis-ci.org/mewebstudio/Purifier.svg?branch=master)](https://travis-ci.org/github/mewebstudio/Purifier)
[![codecov](https://codecov.io/gh/mewebstudio/Purifier/branch/master/graph/badge.svg)](https://codecov.io/gh/mewebstudio/Purifier)
[![Latest Stable Version](https://poser.pugx.org/mews/Purifier/v/stable.svg)](https://packagist.org/packages/mews/Purifier)
[![Latest Unstable Version](https://poser.pugx.org/mews/Purifier/v/unstable.svg)](https://packagist.org/packages/mews/Purifier)
[![License](https://poser.pugx.org/mews/Purifier/license.svg)](https://packagist.org/packages/mews/Purifier)
[![Total Downloads](https://poser.pugx.org/mews/Purifier/downloads.svg)](https://packagist.org/packages/mews/Purifier)

A simple [Laravel](http://www.laravel.com/) service provider for easily using [HTMLPurifier](http://htmlpurifier.org/) inside Laravel. From their website:

> HTML Purifier is a standards-compliant HTML filter library written in PHP. HTML Purifier will not only remove all malicious code (better known as XSS) with a thoroughly audited, secure yet permissive whitelist, it will also make sure your documents are standards compliant, something only achievable with a comprehensive knowledge of W3C's specifications. Tired of using BBCode due to the current landscape of deficient or insecure HTML filters? Have a WYSIWYG editor but never been able to use it? Looking for high-quality, standards-compliant, open-source components for that application you're building? HTML Purifier is for you!

## Installation

### For Laravel 5.5+

Require this package with composer:
```
composer require mews/purifier
```

The service provider will be auto-discovered. You do not need to add the provider anywhere. 

### For Laravel 5.0 to 5.4

Require this package with composer:
```
composer require mews/purifier
```

Find the `providers` key in `config/app.php` and register the HTMLPurifier Service Provider.

```php
    'providers' => [
        // ...
        Mews\Purifier\PurifierServiceProvider::class,
    ]
```

Find the `aliases` key in `config/app.php` and register the Purifier alias.

```php
    'aliases' => [
        // ...
        'Purifier' => Mews\Purifier\Facades\Purifier::class,
    ]
```

### For Laravel 4

Check out [HTMLPurifier for Laravel 4](https://github.com/mewebstudio/Purifier/tree/master-l4)


## Usage


Use these methods inside your requests or middleware, wherever you need the HTML cleaned up:

```php
clean(Input::get('inputname'));
```
or

```php
Purifier::clean(Input::get('inputname'));
```

dynamic config
```php
clean('This is my H1 title', 'titles');
clean('This is my H1 title', array('Attr.EnableID' => true));
```
or

```php
Purifier::clean('This is my H1 title', 'titles');
Purifier::clean('This is my H1 title', array('Attr.EnableID' => true));
```

use [URI filter](http://htmlpurifier.org/docs/enduser-uri-filter.html)

```php
Purifier::clean('This is my H1 title', 'titles', function (HTMLPurifier_Config $config) {
    $uri = $config->getDefinition('URI');
    $uri->addFilter(new HTMLPurifier_URIFilter_NameOfFilter(), $config);
});
```

Alternatively, in Laravel 7+, if you're looking to clean your HTML inside your Eloquent models, you can use our custom casts:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mews\Purifier\Casts\CleanHtml;
use Mews\Purifier\Casts\CleanHtmlInput;
use Mews\Purifier\Casts\CleanHtmlOutput;

class Monster extends Model
{
    protected $casts = [
        'bio'            => CleanHtml::class, // cleans both when getting and setting the value
        'description'    => CleanHtmlInput::class, // cleans when setting the value
        'history'        => CleanHtmlOutput::class, // cleans when getting the value
    ];
}
```

## Configuration

To use your own settings, publish config.

```
php artisan vendor:publish --provider="Mews\Purifier\PurifierServiceProvider"
```

Config file `config/purifier.php` should like this

```php

return [
    'encoding'           => 'UTF-8',
    'finalize'           => true,
    'ignoreNonStrings'   => false,
    'cachePath'          => storage_path('app/purifier'),
    'cacheFileMode'      => 0755,
    'settings'      => [
        'default' => [
            'HTML.Doctype'             => 'HTML 4.01 Transitional',
            'HTML.Allowed'             => 'div,b,strong,i,em,u,a[href|title],ul,ol,li,p[style],br,span[style],img[width|height|alt|src]',
            'CSS.AllowedProperties'    => 'font,font-size,font-weight,font-style,font-family,text-decoration,padding-left,color,background-color,text-align',
            'AutoFormat.AutoParagraph' => true,
            'AutoFormat.RemoveEmpty'   => true,
        ],
        'test'    => [
            'Attr.EnableID' => 'true',
        ],
        "youtube" => [
            "HTML.SafeIframe"      => 'true',
            "URI.SafeIframeRegexp" => "%^(http://|https://|//)(www.youtube.com/embed/|player.vimeo.com/video/)%",
        ],
        'custom_definition' => [
            'id'  => 'html5-definitions',
            'rev' => 1,
            'debug' => false,
            'elements' => [
                // http://developers.whatwg.org/sections.html
                ['section', 'Block', 'Flow', 'Common'],
                ['nav',     'Block', 'Flow', 'Common'],
                ['article', 'Block', 'Flow', 'Common'],
                ['aside',   'Block', 'Flow', 'Common'],
                ['header',  'Block', 'Flow', 'Common'],
                ['footer',  'Block', 'Flow', 'Common'],
				
				// Content model actually excludes several tags, not modelled here
                ['address', 'Block', 'Flow', 'Common'],
                ['hgroup', 'Block', 'Required: h1 | h2 | h3 | h4 | h5 | h6', 'Common'],
				
				// http://developers.whatwg.org/grouping-content.html
                ['figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common'],
                ['figcaption', 'Inline', 'Flow', 'Common'],
				
				// http://developers.whatwg.org/the-video-element.html#the-video-element
                ['video', 'Block', 'Optional: (source, Flow) | (Flow, source) | Flow', 'Common', [
                    'src' => 'URI',
					'type' => 'Text',
					'width' => 'Length',
					'height' => 'Length',
					'poster' => 'URI',
					'preload' => 'Enum#auto,metadata,none',
					'controls' => 'Bool',
                ]],
                ['source', 'Block', 'Flow', 'Common', [
					'src' => 'URI',
					'type' => 'Text',
                ]],

				// http://developers.whatwg.org/text-level-semantics.html
                ['s',    'Inline', 'Inline', 'Common'],
                ['var',  'Inline', 'Inline', 'Common'],
                ['sub',  'Inline', 'Inline', 'Common'],
                ['sup',  'Inline', 'Inline', 'Common'],
                ['mark', 'Inline', 'Inline', 'Common'],
                ['wbr',  'Inline', 'Empty', 'Core'],
				
				// http://developers.whatwg.org/edits.html
                ['ins', 'Block', 'Flow', 'Common', ['cite' => 'URI', 'datetime' => 'CDATA']],
                ['del', 'Block', 'Flow', 'Common', ['cite' => 'URI', 'datetime' => 'CDATA']],
            ],
            'attributes' => [
                ['iframe', 'allowfullscreen', 'Bool'],
                ['table', 'height', 'Text'],
                ['td', 'border', 'Text'],
                ['th', 'border', 'Text'],
                ['tr', 'width', 'Text'],
                ['tr', 'height', 'Text'],
                ['tr', 'border', 'Text'],
            ],
        ],
        'custom_attributes' => [
            ['a', 'target', 'Enum#_blank,_self,_target,_top'],
        ],
        'custom_elements' => [
            ['u', 'Inline', 'Inline', 'Common'],
        ],
    ],

];
```

## Allowing more elements and attributes

The most common question is how to let an element or attribute through. Which way works depends on whether HTMLPurifier already knows it.

### Elements and attributes HTMLPurifier knows

Add them to `HTML.Allowed` in your profile, as `element[attribute|attribute]`. Use `*[attribute]` to allow an attribute on every element:

```php
'default' => [
    'HTML.Allowed' => 'p,b,a[href|title|class],table[align],tr,td,*[class]',
],
```

Some need a setting of their own as well, for example `id` (`'Attr.EnableID' => true`) and `target` (`'Attr.AllowedFrameTargets' => ['_blank']`). The [configuration reference](http://htmlpurifier.org/live/configdoc/plain.html) lists them all.

### Elements and attributes HTMLPurifier doesn't know

HTMLPurifier only knows HTML 4. For anything else, such as `data-*` attributes or HTML5 elements like `figure`, you get an error like this:

```
Attribute 'data-src' in element 'img' not supported (for information on implementing this, see the support forums)
```

Define them under `custom_definition`, **and** add them to `HTML.Allowed`:

```php
'settings' => [
    'default' => [
        'HTML.Allowed' => 'img[src|alt|data-src],figure,figcaption',
    ],
    'custom_definition' => [
        'id'  => 'my-app',
        'rev' => 1,
        'debug' => false,
        'attributes' => [
            // [element, attribute, type, required (optional)]
            ['img', 'data-src', 'URI'],
        ],
        'elements' => [
            // [element, content set, allowed children, attribute collection]
            ['figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common'],
            ['figcaption', 'Inline', 'Flow', 'Common'],
        ],
    ],
],
```

The type decides which values pass. Pick the strictest one that fits: `URI` drops `javascript:` links, `Enum#a,b` only allows the values listed, `Bool` takes no value, `Number` only numbers and `Length` pixels or percentages. `Text` lets any text through. Add `true` as a fourth value to make the attribute required. HTMLPurifier's [customize guide](http://htmlpurifier.org/docs/enduser-customize.html) explains the content sets and types.

**Raise `rev` every time you change `custom_definition`.** With `'debug' => false`, the definition is cached in `cachePath`. Until `rev` changes, HTMLPurifier keeps using the cached version, so a change looks like it's ignored. That also holds for a type you made stricter. With `'debug' => true` nothing is cached, which is useful while you try things out. Deleting the cache folder also works.

### iframes (YouTube, Vimeo)

iframes are off by default. Allow the element, turn on safe iframes and say which addresses are allowed:

```php
'default' => [
    'HTML.Allowed' => 'p,iframe[src|width|height|allowfullscreen]',
    'HTML.SafeIframe' => true,
    'URI.SafeIframeRegexp' => '%^(https?:)?//(www\.youtube(?:-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%',
],
```

An iframe whose `src` doesn't match the regexp keeps no `src`. `allowfullscreen` is defined in the `custom_definition` of the published config. Keep the regexp as narrow as you can: every site that matches can show its page inside yours.

## Change log

Please see the [Github Releases Tab](https://github.com/mewebstudio/Purifier/releases) for more information on what has changed recently.

## Security

If you discover any security related issues, please email [the author](mailto:me@mewebstudio.com) instead of using the issue tracker.

## Credits

- [HTMLPurifier.org](http://htmlpurifier.org/) - created the actual HTMLPurifier this package uses;
- [Muharrem ERİN](https://github.com/mewebstudio) - package author and maintainer;
- [All Contributors](https://github.com/mewebstudio/Purifier/graphs/contributors)

## License

MIT. Please see the [license file](https://github.com/mewebstudio/Purifier/blob/master/LICENSE) for more information.
