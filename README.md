# Velocity Sports — PHP + MySQL store backend

A complete, working backend for the Velocity Sports storefront. The page you see is
rendered from MySQL, the bag is a real cart, checkout writes a real order, and the
admin panel lets you add products and move orders along.

Built with plain PHP 8 and MySQL. No framework, no build step, no JavaScript required.

## Get the code

On GitHub, click the green **Code** button, then **Download ZIP**. Unzip it wherever you
want to work on it. (Or `git clone` the repo if you have git.)

This repo holds no passwords and no database details. The installer asks you for them and
writes them to `config.local.php`, which git ignores. See
[Credentials: what lives where](#credentials-what-lives-where).

## Live demo

- Store: https://velocitysports.rf.gd/

The live copy runs on InfinityFree (free PHP 8.4 + MySQL hosting). Its admin login is not
published here, and nothing in this repo signs you in to it.

## What it does

**Storefront**
- Home page with hero, category tiles and product grid, all read from the database
- Category filter (`index.php?category=running`)
- Product page with size choice, stock note and related products
- Session cart: add, change quantity, remove, free shipping over $75
- Checkout: name, email, phone, address, city, notes → writes the order and lowers stock
- Order confirmation page with a private link (reference + token), usable as a receipt
- Size guide page

**Admin panel** (`/admin/`)
- Email + password sign-in, hashed with `password_hash()`
- Dashboard: orders, pending count, revenue, active products, low stock
- Products: add, edit, hide/show (products are hidden, not deleted, so past orders stay intact)
- Orders: filter by status, open any order, change status (pending / paid / shipped / cancelled)

**Database** — 5 tables
| Table | What it holds |
| --- | --- |
| `categories` | Running, Training, Lifestyle, Accessories |
| `products` | name, SKU, price, compare price, artwork key, badge, sizes, stock, visibility |
| `orders` | reference, customer details, subtotal, shipping, total, status, private access token |
| `order_items` | one row per line: product, size, unit price, quantity, line total |
| `admins` | admin name, email, hashed password |

## Files

```
velocity-sports-fullstack/
├── index.php               storefront home
├── product.php             product page
├── cart.php                cart (add / update / remove)
├── checkout.php            checkout form, writes the order
├── order.php               order confirmation (reference + token)
├── size-guide.php          size tables
├── install.php             one-click installer (delete it after setup)
├── config.php              settings: database defaults, store name, admin defaults
├── config.local.php        created by install.php — your real database details and admin login
├── includes/
│   ├── bootstrap.php       database connection, cart, orders, helpers
│   ├── layout.php          shared header, footer, product card
│   └── product-art.php     inline SVG artwork for products
├── admin/
│   ├── login.php  logout.php
│   ├── index.php           dashboard
│   ├── products.php  product-edit.php
│   ├── orders.php  order.php
│   └── includes/           auth + admin layout
├── assets/css/             bootstrap.min.css, style.css, shop.css, admin.css
├── sql/schema.sql          the 5 tables
├── sql/seed.sql            the 4 categories and 8 products (no admin row, no passwords)
├── .gitignore              keeps config.local.php out of git
└── .htaccess               blocks direct access to includes/, sql/ and config files
```

## Run it on XAMPP (Windows, click by click)

1. Install XAMPP from https://www.apachefriends.org/ and open **XAMPP Control Panel**.
2. Click **Start** next to **Apache**, then **Start** next to **MySQL**. Both should turn green.
3. Unzip this folder into `C:\xampp\htdocs\` so you have `C:\xampp\htdocs\velocity-sports-fullstack\`.
4. Open http://localhost/phpmyadmin in your browser.
5. Click **New** in the left column, type `velocity_sports` as the database name, click **Create**.
6. Open http://localhost/velocity-sports-fullstack/install.php?key=velocity-setup
7. **1. Database details**: leave them as they are (host `localhost`, port `3306`, user `root`, empty password).
8. **2. Your admin login**: enter your name, the email you want to sign in with, and a password
   of at least 8 characters (twice). This is the account you will use for `/admin/`. Nothing is
   pre-filled, so pick something only you know. Then click **Save details and continue**.
9. Click **Install database**. You should see "Products: 8" and "Admin account ready".
10. Click the **index.php** link: the store opens with eight products from the database.
11. Click **admin/login.php** and sign in with the email and password you typed in step 8.
12. Delete `install.php` from the folder when you are done.

If step 7 fails, your MySQL root user has a password: put it in the form (or in `config.local.php`).

## Your admin login

The installer asks for it; there is no default login in this repo. It is saved in two places
by `install.php`:

- `config.local.php` — `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` (plain text, so the
  installer can re-hash it). Git ignores this file.
- the `admins` table — email plus a `password_hash()` of the password. Sign-in checks the hash.

To change the password later, either delete `config.local.php` and run the installer again
(it refreshes the admin row and keeps orders), or paste a new hash into `admins.password_hash`
from phpMyAdmin:

```php
<?php echo password_hash('your-new-password', PASSWORD_DEFAULT);
```

Run that one line at https://phpsandbox.io or any PHP host, then paste the result.

## Put it on a live host

Works on any host with PHP 8 and MySQL: InfinityFree, cPanel, Hostinger, Namecheap, a VPS.

1. In the host's control panel, create a MySQL database and note the **host, database name, user, password**.
2. Upload the folder contents to `htdocs/` (or `public_html/`) with the file manager or FTP (FileZilla).
3. Open `https://your-domain/install.php?key=YOUR-SETUP-KEY` and enter the database details
   plus the admin email and password you want.
4. Click **Install database**, check the store, delete `install.php`.

`YOUR-SETUP-KEY` is `SETUP_KEY` in `config.php`. It ships as `velocity-setup`, which everyone
can read in this repo, so **change it before you upload**, or delete `install.php` the moment
setup finishes. An installer left reachable is a way in.

On InfinityFree the database host looks like `sql123.infinityfree.com` and the user like `if0_12345678`.
Use exactly those values, not `localhost`.

## Credentials: what lives where

| Where | What it holds | Committed? |
| --- | --- | --- |
| `config.php` | XAMPP database defaults (`root`, no password), store name, default admin email, `SETUP_KEY` | yes — none of it is a secret |
| `config.local.php` | your real database host/user/password and your admin login | **no** — in `.gitignore`, and `.htaccess` refuses to serve it |
| `admins` table | admin email + password hash | no — it is in your database |
| `sql/seed.sql` | categories and products only | yes — no admin row, no password, no hash |

`ADMIN_PASSWORD` in `config.php` is empty on purpose. The installer refuses to finish until
you enter one, so a fresh clone has no working login.

If you fork this and deploy it, keep `config.local.php` out of the repo. If you ever commit it
by accident, change the database password at your host and the admin password in the panel.

## Notes

- **No payment gateway.** Checkout records the order with status `pending`; no card is charged and
  nothing is stored about payment. Adding Stripe or Paymob means calling their API inside
  `create_order()` in `includes/bootstrap.php` and setting the status from the webhook.
- **Sessions** hold the cart, so the store works without JavaScript and without cookies beyond the
  PHP session cookie.
- **Prepared statements everywhere** (`PDO`), output escaped with `htmlspecialchars()`, CSRF tokens
  on every form, `password_hash()` / `password_verify()` for the admin login.
- **Stock** goes down when an order is placed (`GREATEST(stock - qty, 0)`), so the store never
  oversells in the demo.
- Product artwork is a real photo per product, stored in `assets/products/` as WebP and served
  from the site (nothing hotlinked). `includes/product-art.php` maps each product's `image` key to
  its photo and falls back to the old inline SVG if a file is missing, so a half-uploaded host
  still renders a card.
- Prices are USD placeholders. Brand, products and prices are demo content.

## Demo data reset

Re-running `install.php` refreshes the eight products and the admin account but keeps orders.
To wipe everything, drop the tables in phpMyAdmin and run the installer again.

## Product photos

All 23 cards use real product photos, stored in `assets/products/` as WebP
(`<name>-900.webp` for desktop/retina, `<name>-450.webp` for phones). Nothing is hotlinked:
every image is served from this project, so the page works offline and on any host.

Every photo is cut out and placed on a pure white square, then scaled so the product's
longest side is 69% of the frame. That one rule is what makes the grid read as a single
shoot: same background, same margin, same weight card to card. Cards show a 4:3 crop of the
square, so the product always sits inside the visible band. Each card also carries a tiny
inline blur-up placeholder (a ~200-byte WebP data URI in the `style` attribute) while the
full file loads. `srcset` + `sizes` pick the 450px file on phones and the 900px file on
desktop. Files are 2-15 KB each, so the whole grid stays under 400 KB.

Source photos (free for commercial use, no attribution required, credited here anyway):

| Card | Source |
| --- | --- |
| Aero Runner | Unsplash — https://images.unsplash.com/photo-1637437757614-6491c8e915b5 |
| Court Low | Unsplash — https://images.unsplash.com/photo-1600185365778-7875a359b924 |
| Dry Hoodie | Pexels — https://images.pexels.com/photos/6786666/pexels-photo-6786666.jpeg |
| Mesh Tee | Unsplash — https://images.unsplash.com/photo-1651761179569-4ba2aa054997 |
| Pro Shorts | Pexels — https://images.pexels.com/photos/39457661/pexels-photo-39457661/free-photo-of-red-casual-shorts-on-white-background-fashion-shoot.jpeg |
| Field Cap | Unsplash — https://images.unsplash.com/photo-1691256676359-20e5c6d4bc92 |
| Gym Backpack 24L | Unsplash — https://images.unsplash.com/photo-1596273501583-5bdb2c7220d9 |
| Grip Trainer | Unsplash — https://images.unsplash.com/photo-1710643301117-4d738aeb1e69 |
| Adidas Runner | Pexels — https://www.pexels.com/photo/stylish-adidas-gray-running-shoe-on-white-background-28879459/ |
| Nike Runner | Pexels — https://www.pexels.com/photo/white-nike-running-shoes-1461048/ |
| Adidas Gazelle | Pexels — https://www.pexels.com/photo/adidas-gazelle-indoor-core-black-sneakers-19737598/ |
| Nike Dunk Low | Pexels — https://www.pexels.com/photo/black-and-white-nike-sneakers-11737178/ |
| Nike Dunk High | Pexels — https://www.pexels.com/photo/a-pair-black-and-green-nike-sneakers-5413301/ |
| Nike Air Max | Pexels — https://www.pexels.com/photo/nike-sneakers-lying-on-white-background-16947163/ |
| Air Jordan 1 | Pexels — https://www.pexels.com/photo/sports-shoes-against-white-background-5710077/ |
| Essential Tee | Pexels — https://www.pexels.com/photo/a-basic-white-t-shirt-18186106/ |
| Studio Tee | Pexels — https://www.pexels.com/photo/white-t-shirt-hanging-on-a-rack-11671964/ |
| Shadow Tee | Pexels — https://www.pexels.com/photo/a-black-shirt-hanging-on-the-wall-8532616/ |
| Fresh Tee | Pexels — https://www.pexels.com/photo/flat-lay-of-mint-green-t-shirt-with-cotton-stems-34156905/ |

Unsplash License: https://unsplash.com/license · Pexels License: https://www.pexels.com/license/
