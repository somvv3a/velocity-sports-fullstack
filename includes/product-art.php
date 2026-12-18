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
        'shoe' => 'data:image/webp;base64,UklGRpoAAABXRUJQVlA4II4AAAAQBQCdASoYABgAPt1go0yopaMiMBgMARAbiWcAzFmLwm+2OOGmhzkStIZvF8Jtq4AAAP70yjzFRyAuTro245qVBq7TF3OorOkOK8SSKJ3vwwFAc7Ehhj1ZVtp+AaP9jVidU3YDb1rV8xszETgYDcI5bbsojcm24H4TPd9FgWffAl2lWtlrh90C7xG056AA',
        'shoe-low' => 'data:image/webp;base64,UklGRnwAAABXRUJQVlA4IHAAAABwBACdASoYABgAPt1aqE6opKOiMBgIARAbiWMAzdH/4B6H0UHhnZ2o2GQ2AAD+3lXUpfsLzZpOmDr+Ti3sC8oNhrehUPn0BmYIbtiTB2ye9jaYSBag+7Z9ve71graC1lRc/bn6Bj58OZXWIdvBAAAA',
        'trainer' => 'data:image/webp;base64,UklGRp4AAABXRUJQVlA4IJIAAAAQBQCdASoYABgAPt1kqE2opaOiMBgIARAbiUABAgXOHWbY96wITTpXqw5czUDqYLgAAP70ytKhdM/5TyWsvPYAexdbISxYKd8Af8mIuPiss5IyVnRam41kmGaxAV2kR6Gn/K7pXU/+w5ZVgQbLe7EUvV7+Arfkl/W5gVEt0LXvwvaUUuNDojYNu6WfZc1dboAAAA==',
        'hoodie' => 'data:image/webp;base64,UklGRnYAAABXRUJQVlA4IGoAAACQBACdASoYABgAPt1cpU2opKMiMBgMARAbiUAZxwId+8EEd6vtv1xhc1a75AAA/vNq2q+zxF2ps+rSryPqFM5apUB6NPVohO/hNvQ6eyoH+15snU7PhJK1X/kxTkSfIxpzEpGuXQNHgAAA',
        'tee' => 'data:image/webp;base64,UklGRkIAAABXRUJQVlA4IDYAAAAQAwCdASoYABgAPt1qrVEopiQiqAgBEBuJaQAAPaNA0AAA/vAVi3cffSvLFeCgTku6ypkgAAA=',
        'shorts' => 'data:image/webp;base64,UklGRsIAAABXRUJQVlA4ILYAAAAwBQCdASoYABgAPt1cpkyopSOiMBgMARAbiWwAnS88FYJ1m1u4s0PqyUdKoJi/J7GTYAD+9+RP6k2+ivagC8ldGl+TwRnpBB7fTFE+rrBpjsVTY1TFvf42YFIH0I15VLfVrANMbfdI2sSMKMyTNOR3r1aZPzOgRnWyVcHwswsaHs9b2NfdklDUjuNI1L3Cq+Iqps85jO8EwRFxOtG886k77WnYtc+jn0OHyKYP/EoPXDH1YNMAAA==',
        'cap' => 'data:image/webp;base64,UklGRnQAAABXRUJQVlA4IGgAAACQBACdASoYABgAPt1kq0+opaOiKAqpEBuJaQAALmmzoHYYPveweYXjbBx9mAAA/cxhSOa4SU/SI/dtzCP4Ou5qwbmJy6TBIfZBAfkrP9NTIsqY7ktCVk00RYu/JSPtpaTpzp38IAAAAA==',
        'backpack' => 'data:image/webp;base64,UklGRqAAAABXRUJQVlA4IJQAAAAQBQCdASoYABgAPt1cqUyopSQiKA1REBuJaQAD5IQ98G1GgUoqsGOZWq3E8FjXQYYAAP7oCB202Act4JRB03rTYOM2y5zMSwdw4B1lMML7lmO29vqlpPOH9685Kn0PCQeXmhN+EFDIAq+9Nu92o/LPJGPJDrn+L/KES94ls4aIfZ8DHPsPBU9KxSskLu/yTIxRwAAA',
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
