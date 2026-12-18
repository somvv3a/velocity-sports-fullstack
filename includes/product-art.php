<?php
/**
 * Product artwork.
 *
 * Each product carries an `image` key (shoe, hoodie, tee, ...). The key now maps to a
 * real product photo in assets/products/<file>-900.webp (with a 450w variant), served
 * locally. The inline SVG art is kept as a fallback for any key that has no photo file,
 * so a half-uploaded host still renders a card instead of a broken image.
 */

/**
 * Low-quality placeholders (24px wide, inlined) shown while the photo loads.
 */
function product_photo_lqip(string $key): string
{
    $map = [
        'shoe' => 'data:image/webp;base64,UklGRvoAAABXRUJQVlA4IO4AAACQBgCdASooACgAPrVWok2nJKMiI4wA4BaJZwDQ7QTcAWAHu6Z4jArgDddkNq7aspVkMbQgtqYGFainQeYAAP749F12Lw0Tsr5ivbZV6RQMa81j4fMcycnj7mrNvzdIa1K3vDRasnEtX4XSqSijJOY1OgXR6NhhBr27SbWvfXv8dNSWi81qkBTwcuvENOL+QAywvps3iFdnxZUnYOKMwSOcx25YGGPtcjMHcTclDQLJM9RcS/y/K8bAB3r3I8K8NHIaccJ0eFV+lIHGOGrGIUYVhEj4Fgg78Rd/NWSRLWoWJqBDxEHv3wII8tPQAAAA',
        'shoe-low' => 'data:image/webp;base64,UklGRtgAAABXRUJQVlA4IMwAAABwBgCdASooACgAPrVOoUwnJCMiKrVcAOAWiWMAHagI0EIBrVZRSArq5T+rPdbLUd03hOjIqQSiAclHEAAA/vlYZgAHABjEcofSx53myeM1NqyTof+MxEzbA2im/noHc4f+kr31U43eoJ4tCDbGMa/YmPvIAb6QOo7nLXzoC7MIWUOeFa2nCdokOi0KqXsXs462XuTdy8MDRXHyTkLzdIVHhdnk9NnQof/AsWBG5er0msM7DjVJF/N71Mg6UUf4t8J/A/sJ4VGbJoAAAAA=',
        'trainer' => 'data:image/webp;base64,UklGRuoAAABXRUJQVlA4IN4AAAAwBgCdASooACgAPrVOok0nI6MiJzgLaOAWiWUALv/G8C3zcXjmFq1P/Akxu0AXp2+xiWPSaNHEitdgAP749JNSkv2/5p+qB33LG02GAv1+JaZbPyNSQRuCszet3CZWXZJXznYG9LetE7YKtQq1RS0A+qPS1G1wywJF56ALQMh0RRyZ/sCxWWrv3Fxhds7HfU3SXaDJWQ+qRPcjnUzZNW8V+dwRWKftbSS/SS6LrWssWH30/8LpCIZftjFGTLYT4+gJ3RjQxcaR72JVvcwK2B0Lu32w8kgt/3nd24wAAAA=',
        'hoodie' => 'data:image/webp;base64,UklGRswAAABXRUJQVlA4IMAAAACQBQCdASooACgAPpk+l0mlo6IhPHn4ALATCWMAyYglESNEljplCwt27/Jt6WDbWWrPMrU6gAD++qTjvqwxlEK8XKn/RRH7urlmnIO7Ljtd2nTaI8XoBS+QZZqARsLY038FVdiRRT5qY3D6OxPchIpI/JN/hSWYYrpihULNwUXzv2lVyOmBpQC0IOKFmGO5v7bajI/4jXjcXZMTpUnoV7CptPucpliqDfYgMLKeMa2eG3LCENzw5kqKJunjTlZAAAA=',
        'tee' => 'data:image/webp;base64,UklGRnIAAABXRUJQVlA4IGYAAADQBQCdASooACgAPqE+m0mmI6KhONksAMAUCWkAAFFYesfBobN/1NpAOe5ZRp2zThRC7gKbGMoAAP76EQRHLtXmrKD094+9t7rU1jo6eOZB9nheybqIUH2EUDr1B+l/nsGKnigAAAA=',
        'shorts' => 'data:image/webp;base64,UklGRsoAAABXRUJQVlA4IL4AAAAwBQCdASooACgAPrVQokunJKMhpyto4BaJYwDDNDZtdIUEjQKGWw1p5K/NCDaPW8akAAD+/BC4hpGmsz12R0t1XFpDthgKfRMkyWX3mAqzdPN6us3n0TXnJJqN3vTwCYUjVvEnMcW3Ubq45lNZQjMbhDyskNdt8E35NeUUgwne/zdcKL7aRslt1QKZsmGXWE/koBF/b2KdSMlKF7SrLumv9NQDPp5d4mqZgZg9wmOSsVV6ktijEc8moR6JDKwA',
        'cap' => 'data:image/webp;base64,UklGRoYAAABXRUJQVlA4IHoAAACQBQCdASooACgAPrVQnksnJSKhrjgJmOAWiWkAAH8sOVNSqyAXgAJZVPXxOhQmfysfHUW0EAD++hAzWdnrPmDkbQqoNdbLZMyrIKqSkNoCrpVMxkORsmMQomNlsNmXbhOfQ+w7oko5HA6C7xTTK0hbKp0z9W1WnAAAAA==',
        'backpack' => 'data:image/webp;base64,UklGRjYBAABXRUJQVlA4ICoBAACQBwCdASooACgAPrFIn0mnJCMhKrquqOAWCWkA0UmtMYFaCgit71LRKB+esF8rcjcIX5Q6uVAudlHzlJkj1JwjWF/De3gA/v0qNt/jurvTz8sJBSjAhwTV3aWt+yjTZohK47Yl8WsA+qsoq/c0nKxjddo2cA7uo8FjpSWtBStfIIRBddVzWSbfgS4XuqDOE5C/g7XLrT1O4CIxf+s9AoCKosv+j7iQatliz8DzQow/oVekLoA+es93T7yRkxYChCnyT9jLMTX1rwbDBrm5HqVqvHm4+Bwlu0yJv/UNvm2JjRrKPG0hbirQWJaUPl0h+fhCHBJ4hbTm7dZ+u0zAyxMs4gjzzlaXIMRtmqmnAcQwRYY6935aA35sWHCOe7Mi2LurCYMGxUzgAAAA',
        'ridge-trail' => 'data:image/webp;base64,UklGRowAAABXRUJQVlA4IIAAAAAwBQCdASoYABgAPtlgpE2oJiOiN/qoAQAbCUAZQDF124AlGxTfT0+y3yuJxK+PwkvI0AD+9MpJYLdL+mc46YS31YoTHg/rq3guGug8tTwV+LGEG0WMNEbHvuNGqtlF9BN6EKcvXcMvb+PscfOeU/uY9K7UTwRCNySfB/MsQgAAAA==',
        'tempo-racer' => 'data:image/webp;base64,UklGRmIAAABXRUJQVlA4IFYAAAAQBACdASoYABgAPulep02pJSOiN/VYASAdCWcAAC31oMgbVMbM25YwAAD+82mJ5tf0cptfE3vcMhFlIY2rdLFK+zd0z2KDN13KG+0ZWkk+SM27QgAAAA==',
        'road-trainer' => 'data:image/webp;base64,UklGRmQAAABXRUJQVlA4IFgAAAAwBACdASoYABgAPtleo02oJaMiN/qoAQAbCWkAAFu1m7o1lKUzh3P/HQAA/vTJHK6YoqyssaBx664KnPMAZ8qoTtYYD5ZP/8yBA6FiychBIlbPSpG7gAAA',
        'pace-tights' => 'data:image/webp;base64,UklGRmoAAABXRUJQVlA4IF4AAADwAwCdASoYABgAPu1kp02ppaMiMBgMATAdiWkAAC6NyycTvQLMSdQAAP7zdH/iRxvpy6gH+mCi/7Eig+zNf38RHdKTvnIe2kp2z0uoOZp5SWWb5YMldaE4Ivd5wAAA',
        'training-tank' => 'data:image/webp;base64,UklGRmoAAABXRUJQVlA4IF4AAAAwBACdASoYABgAPu1qq08ppiOiMBgIATAdiWcAAC51UXd1zwqJj4hSxYAA/vNxdniWsrtW/JTjW5ZTR86m8UWeafqqTq64hiTGccEqmFFF5fPusSbLbDjI8BkEagAA',
        'track-joggers' => 'data:image/webp;base64,UklGRkwAAABXRUJQVlA4IEAAAADwAwCdASoYABgAPu1kqU2ppaOiMAgBMB2JaQAAW+wDBRRRDRj93qgAAP7zdIb0ajD4V+FyUc5t5WaEZG88gAAA',
        'sports-bra' => 'data:image/webp;base64,UklGRl4AAABXRUJQVlA4IFIAAADwAwCdASoYABgAPu1orE8ppiQiMBgIATAdiWkAAC51xFIY27kqzdgAAP7zaydDpxpdWRGjv2YgPhQmo5o8+dpRAoHWTybGIyrFptnlFPNDgAAA',
        'club-tee' => 'data:image/webp;base64,UklGRnoAAABXRUJQVlA4IG4AAABwBACdASoYABgAPu1krE4ppaSiKA1RMB2JaQAALnXL2J0SLRcPzgiBue+AAAD+82vUL40m2ZcK7N0dj25VQciXdoUZLUlEdtj21Cpp77kIKPK108QBQ9MFam+fGQFNFBDcvuUsAaQ3q4H4X7gAAA==',
        'heritage-82' => 'data:image/webp;base64,UklGRlYAAABXRUJQVlA4IEoAAADwAwCdASoYABgAPu1qrE8ppiQiMBgIATAdiWcAz2QQ78fRaWgm8kTgAP7zavoUe5o5sE8jMA9oXJyeodZSipQe749DA9Jm2AAAAA==',
        'court-white' => 'data:image/webp;base64,UklGRmYAAABXRUJQVlA4IFoAAAAQBACdASoYABgAPuVepU2pJSOiMAwBIByJaQAAW+t0mxTaRt2LZ5qIAAD+82n8v9GSMN3KyC52fSg+6Pwbbba989tXCHKyKD9jGiQFTwaoNWgV2kCZloAAAAA=',
        'court-slides' => 'data:image/webp;base64,UklGRogAAABXRUJQVlA4IHwAAADwBACdASoYABgAPu1qqVAppiOiqA1RMB2JaQAD5LEK//G3tIqxsghGxq4GUu1SGwAA/vNr/wqUvzNMZAqiircHZQRacS/nTHLE+gRFNplsPMxBeMskmuNVyL9SVHFlXUb2W/MXCbYuExGU7ixSbZ1AqaL2tIShrqCAAAAA',
        'metro-low' => 'data:image/webp;base64,UklGRlgAAABXRUJQVlA4IEwAAADwAwCdASoYABgAPu1oqU+ppiOiKA1RMB2JZwAALnVZJacfRZgf/YgAAP7zavyEa0XBugaEuHjXIq50RB04rFFLTPAE5ZqvkkAwAAAA',
        'water-bottle' => 'data:image/webp;base64,UklGRlAAAABXRUJQVlA4IEQAAABwAwCdASoYABgAPu1oq08ppiOiMBgIATAdiWkAAC51VLvefAAA/vNz5W/slX5ghIh4y/Okr2nilauNQf163gdDNAAAAA==',
        'steel-flask' => 'data:image/webp;base64,UklGRlAAAABXRUJQVlA4IEQAAACwAwCdASoYABgAPu1mqk2ppaQiMAgBMB2JaQAAW+uIypww7eR38AD+82sdxoCLFfKZRJcrL+IbpoCemRRVl6MmzEgAAA==',
        'run-socks' => 'data:image/webp;base64,UklGRl4AAABXRUJQVlA4IFIAAADQAwCdASoYABgAPu1kqk2ppaQiMAgBMB2JZQAAW+s+oAISHIf/WWAA/vNpg6V26LSEH52OPn5CUiFiph5JLrZWg04J97pPnTgJ5aJNGeA4AAAA',
        'adidas-runner' => 'data:image/webp;base64,UklGRmYAAABXRUJQVlA4IFoAAAAwBACdASoYABgAPtFaok2oJaMiN+gBABoJaQAAiOZhmh74Wi396IG6cgAA/vYBwjx0HD0Oynb6yHnm9Y0elzUdE/2TU+lt4jwLJz9l5FqU2SyJrJecelOoAAA=',
        'nike-runner' => 'data:image/webp;base64,UklGRoYAAABXRUJQVlA4IHoAAACwBACdASoYABgAPu1ur1IppiQiqAgBMB2JaQAD4xkK/E2cJjFH55i/iM0auNwAAP7zayd01tLUjaCnLWQ7F0tCjs8icFZCK08LOZaM0HaXVoOwWMxsOSAUglj6OMpe8rsMbgoyVynEGvrqzhYFP8NS30O5C2cRAAAAAA==',
        'adidas-gazelle' => 'data:image/webp;base64,UklGRoQAAABXRUJQVlA4IHgAAABwBACdASoYABgAPuVepk2pJSOiN/VYASAciUAKiFB5ICPVD/a9KTtbhZCgsAD+82n3CK9q+uP5wi5OPvLY8Ai+EPXFBZANnpcpKIrmEO1/3XskCHvo6fuk485bGFw3yJYiUzVU7TFhh3vjxRjak+ClOegdFMAQAAA=',
        'nike-dunk-low' => 'data:image/webp;base64,UklGRmwAAABXRUJQVlA4IGAAAADwAwCdASoYABgAPu1iq02ppaQiMBgMATAdiWkAAC51mwosiQHNa6sAAP7zaXi+QU20BYXL1mBNzevV3msCoJhs8vGNdoDa1MXNe3rTAodCn2D8/gb1oWh/bmQO7cAAAAA=',
        'nike-dunk-high' => 'data:image/webp;base64,UklGRpwAAABXRUJQVlA4IJAAAAAQBQCdASoYABgAPu1crU4ppKSiMBgMATAdiWgAA+PxBv7/0QNQxWBpwLFwcm/C/aAAAP7za/9GGMOFBMMdw/SP7qyY7L8mRWhEv4man0rzHuXo0llOWTrBf3a+uC3jRi7aWU97HwPX7upv8tc3fCrDsc8g2xIL0nQw4rXJ6oPlKaG+ED+gK1iS9ooo2C2A4AA=',
        'nike-air-max' => 'data:image/webp;base64,UklGRqwAAABXRUJQVlA4IKAAAADwBACdASoYABgAPu1wsFKppiSiqAgBMB2JZAC+wYsscLY0k5NRUQxlruffOMgPIAAA/vNrJ8OHz0MhVw4pq4JR76Oh9i4KMnaZalciO4jIsTcBTOEauXrWPmyIyO4GXcB41Zb1nm7eW3LHo8YeQWbMVfAHvCxwwdRBME3YgpP5Pf2o0edRvdH5CauM6Cc4grOqOnGdeZRuVdojWuEkP4AA',
        'air-jordan-1' => 'data:image/webp;base64,UklGRq4AAABXRUJQVlA4IKIAAAAwBQCdASoYABgAPu1ur1KppiQiqAgBMB2JYwDNhYuQcLadKldBkUOIhNOncdIEUu1wAAD+82v/vpNqU7ZatL16MtUJB60CnsOmrKYp6fWcw3ygSNSqnoOQPQqFZIy/kc2rgWMS6D2M5IuIM7tBJf7DH3NIm+tRxWZL5/n0BtzSMzNay567hBc8TKzfLzxT7QmsLhqJJcd/VuR7zlX9YZiAAAA=',
        'tee-essential' => 'data:image/webp;base64,UklGRkgAAABXRUJQVlA4IDwAAADwAwCdASoYABgAPu1wsVIppiSiqAgBMB2JaQAALnWgmK/5ZVY1aAAAAP7zale8ACquj9kWFgnH1teKAAA=',
        'tee-studio' => 'data:image/webp;base64,UklGRkoAAABXRUJQVlA4ID4AAACwAwCdASoYABgAPu1wsFKppiSiqAgBMB2JaQAALnXLhlaWI1PAAAD+82sFXR1O7q/uFlRGJQiWWIiYO4AAAA==',
        'tee-shadow' => 'data:image/webp;base64,UklGRoIAAABXRUJQVlA4IHYAAADQBACdASoYABgAPu1oqU+ppiOiKA1RMB2JaQAD5MkK/zReS2ahy+WQDTgNT90wAAD+83GE/UrAso13MQztflFUORtI/oY7XgYEFBWIJI81JrmxYZ6O5UPL3eLol5IxcKQo0KBbND6ax/zgNNn6KLfVtRLwAAAA',
        'tee-fresh' => 'data:image/webp;base64,UklGRlwAAABXRUJQVlA4IFAAAACQBACdASoYABgAPuVepk2pJSOiN/VYASAciWUAAC32BtmOa3IlroVrlNQynAAA/vNr7jI3fYaaqi0xXGPArpC3jhzNsO+bOEvUNE75X1FAAA==',
    ];
    return $map[$key] ?? '';
}

/**
 * Which photo file backs each artwork key.
 */
function product_photo_file(string $key): ?string
{
    $map = [
        'shoe'     => 'shoe',
        'shoe-low' => 'sneaker',
        'trainer'  => 'trainer',
        'hoodie'   => 'hoodie',
        'tee'      => 'tee',
        'shorts'   => 'shorts',
        'cap'      => 'cap',
        'backpack' => 'backpack',
        'ridge-trail' => 'ridge-trail',
        'tempo-racer' => 'tempo-racer',
        'road-trainer' => 'road-trainer',
        'pace-tights' => 'pace-tights',
        'training-tank' => 'training-tank',
        'track-joggers' => 'track-joggers',
        'sports-bra' => 'sports-bra',
        'club-tee'   => 'club-tee',
        'heritage-82' => 'heritage-82',
        'court-white' => 'court-white',
        'court-slides' => 'court-slides',
        'metro-low'  => 'metro-low',
        'water-bottle' => 'water-bottle',
        'steel-flask' => 'steel-flask',
        'run-socks'  => 'run-socks',
        'adidas-runner' => 'adidas-runner',
        'nike-runner' => 'nike-runner',
        'adidas-gazelle' => 'adidas-gazelle',
        'nike-dunk-low' => 'nike-dunk-low',
        'nike-dunk-high' => 'nike-dunk-high',
        'nike-air-max' => 'nike-air-max',
        'air-jordan-1' => 'air-jordan-1',
        'tee-essential' => 'tee-essential',
        'tee-studio' => 'tee-studio',
        'tee-shadow' => 'tee-shadow',
        'tee-fresh' => 'tee-fresh',
    ];
    return $map[$key] ?? null;
}

/**
 * Product photo markup, or '' when the key has no photo file on disk.
 */
function product_photo(string $key, string $class = '', string $alt = '', bool $eager = false): string
{
    $file = product_photo_file($key);
    if ($file === null || !is_file(__DIR__ . '/../assets/products/' . $file . '-900.webp')) {
        return '';
    }
    $labels = product_art_keys();
    $alt = $alt !== '' ? $alt : ($labels[$key] ?? 'Product');
    $base = u('assets/products/' . $file);
    $cls = $class !== '' ? ' ' . htmlspecialchars($class, ENT_QUOTES) : '';
    $loading = $eager ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
    $lqip = product_photo_lqip($key);

    return '<img class="product-photo' . $cls . '"'
        . ' src="' . e($base . '-900.webp') . '"'
        . ' srcset="' . e($base . '-450.webp') . ' 450w, ' . e($base . '-900.webp') . ' 900w"'
        . ' sizes="(max-width: 767px) 46vw, 22vw"'
        . ' width="900" height="900"'
        . ' alt="' . e($alt) . '"'
        . ' ' . $loading . ' decoding="async"'
        . ($lqip !== '' ? ' style="background-image:url(' . $lqip . ')"' : '')
        . '>';
}

/**
 * The artwork for a product: its photo when one exists, otherwise inline SVG.
 */
function product_art(string $key, string $class = '', string $alt = '', bool $eager = false): string
{
    $photo = product_photo($key, $class, $alt, $eager);
    if ($photo !== '') {
        return $photo;
    }
    return product_art_svg($key, $class);
}

/**
 * Inline SVG artwork, keyed by the products.image column. Fallback only.
 */
function product_art_svg(string $key, string $class = ''): string
{
    $art = [
        'shoe' => '<svg viewBox="0 0 240 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M22 104c-4-14 0-28 12-34 8-4 18-3 25 3l17 14 30-8 14-24c4-7 14-7 18 0l10 17 33 8c16 4 26 16 28 31 1 6-4 11-10 11H34c-7 0-10-6-12-12Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
  <path d="M16 122h196" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
  <path d="M96 87l14 12M116 82l14 12M136 77l13 12" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
</svg>',
        'shoe-low' => '<svg viewBox="0 0 240 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M22 104c-4-14 0-28 12-34 8-4 18-3 25 3l17 14 30-8 14-24c4-7 14-7 18 0l10 17 33 8c16 4 26 16 28 31 1 6-4 11-10 11H34c-7 0-10-6-12-12Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
  <path d="M16 122h196" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
  <path d="M60 70h40M110 74h30" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
</svg>',
        'trainer' => '<svg viewBox="0 0 240 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M22 104c-4-14 0-28 12-34 8-4 18-3 25 3l17 14 30-8 14-24c4-7 14-7 18 0l10 17 33 8c16 4 26 16 28 31 1 6-4 11-10 11H34c-7 0-10-6-12-12Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
  <path d="M16 122h196" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
  <path d="M88 96h44" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
</svg>',
        'hoodie' => '<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M64 44 40 58 22 82l24 20 14-11v62c0 6 4 10 10 10h60c6 0 10-4 10-10v-62l14 11 24-20-18-24-24-14c-8 12-62 12-72 0Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
  <path d="M86 58v26M114 58v26" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
</svg>',
        'tee' => '<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M64 44 40 58 22 82l24 20 14-11v62c0 6 4 10 10 10h60c6 0 10-4 10-10v-62l14 11 24-20-18-24-24-14c-8 12-62 12-72 0Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
</svg>',
        'shorts' => '<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M56 44h88v26l-10 68h-32l-2-42-2 42H66L56 70Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
  <path d="M56 68h88" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
</svg>',
        'cap' => '<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M52 122c0-38 22-66 48-66s48 28 48 66" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
  <path d="M40 122h120c10 0 16 8 14 18-2 8-8 12-16 12H52c-10 0-16-8-14-18 1-7 1-12 2-12Z" stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
</svg>',
        'backpack' => '<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <rect x="56" y="52" width="88" height="112" rx="26" stroke="currentColor" stroke-width="6"/>
  <path d="M76 66c0-14 10-24 24-24s24 10 24 24" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
  <path d="M56 108h88" stroke="currentColor" stroke-width="6"/>
  <path d="M96 148h8" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
</svg>',
    ];
    $svg = $art[$key] ?? $art['shoe'];
    if ($class !== '') {
        $svg = preg_replace('/<svg /', '<svg class="' . htmlspecialchars($class, ENT_QUOTES) . '" ', $svg, 1);
    }
    return $svg;
}

function product_art_keys(): array
{
    return [
        'ridge-trail' => 'Trail running shoe',
        'tempo-racer' => 'Road racing shoe',
        'road-trainer' => 'Cushioned running shoe',
        'pace-tights' => 'Running tights',
        'training-tank' => 'Training tank top',
        'track-joggers' => 'Track joggers',
        'sports-bra' => 'Sports bra',
        'club-tee'   => 'Cotton training tee',
        'heritage-82' => 'Retro running sneaker',
        'court-white' => 'White leather sneaker',
        'court-slides' => 'Slide sandals',
        'metro-low'  => 'Lifestyle sneaker',
        'water-bottle' => 'Insulated water bottle',
        'steel-flask' => 'Stainless steel flask',
        'run-socks'  => 'Crew socks',
        'adidas-runner' => 'Grey running shoe',
        'nike-runner' => 'White running shoe',
        'adidas-gazelle' => 'Black suede sneaker',
        'nike-dunk-low' => 'Black and white sneaker',
        'nike-dunk-high' => 'Black and green sneaker',
        'nike-air-max' => 'White and burgundy sneaker',
        'air-jordan-1' => 'Blue and black high-top',
        'tee-essential' => 'White training tee',
        'tee-studio' => 'White cotton tee',
        'tee-shadow' => 'Black training tee',
        'tee-fresh' => 'Mint training tee',
        'shoe'     => 'Running shoe',
        'shoe-low' => 'Low-top sneaker',
        'trainer'  => 'Training shoe',
        'hoodie'   => 'Hoodie',
        'tee'      => 'T-shirt',
        'shorts'   => 'Shorts',
        'cap'      => 'Cap',
        'backpack' => 'Backpack',
    ];
}
