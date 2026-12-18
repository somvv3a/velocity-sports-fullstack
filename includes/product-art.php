<?php
/**
 * Inline SVG artwork for products, keyed by the products.image column.
 * No image files needed, so the store works offline and on any host.
 */

function product_art(string $key, string $class = ''): string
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
