-- Velocity Sports — demo data. Same four categories and eight products as the storefront.
-- Safe to run twice: rows are matched on their unique slug or email.

INSERT INTO categories (id, name, slug, sort_order) VALUES
  (1, 'Running', 'running', 1),
  (2, 'Training', 'training', 2),
  (3, 'Lifestyle', 'lifestyle', 3),
  (4, 'Accessories', 'accessories', 4)
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

INSERT INTO products (category_id, name, slug, sku, description, price, compare_price, image, media, badge, sizes, stock, is_active) VALUES
  (1, 'Aero Runner', 'aero-runner', 'VS-RUN-001', 'A daily running shoe with a light knit upper and a springy foam midsole. Built for road miles, easy long runs and everything between.', 129.00, 159.00, 'shoe', 'media-ink', 'Sale', '39,40,41,42,43,44,45', 24, 1),
  (3, 'Court Low', 'court-low', 'VS-LIF-002', 'A clean low-top sneaker in full-grain leather with a cushioned collar. Works with jeans, chinos and a tracksuit.', 89.00, NULL, 'shoe-low', 'media-sand', NULL, '39,40,41,42,43,44,45', 18, 1),
  (2, 'Dry Hoodie', 'dry-hoodie', 'VS-TRN-003', 'Mid-weight training hoodie in a quick-dry brushed fleece. Ribbed cuffs, a deep hood and a zip pocket for keys.', 64.00, NULL, 'hoodie', 'media-volt', 'New', 'S,M,L,XL,XXL', 30, 1),
  (2, 'Mesh Tee', 'mesh-tee', 'VS-TRN-004', 'Lightweight mesh training tee that moves air through the back panel. Soft seams, so it does not rub on long sessions.', 28.00, NULL, 'tee', 'media-sand', NULL, 'S,M,L,XL,XXL', 40, 1),
  (2, 'Pro Shorts', 'pro-shorts', 'VS-TRN-005', 'Five-inch training shorts with a lined waistband and a zip pocket. Stretch woven fabric that dries fast after a session.', 38.00, NULL, 'shorts', 'media-ink', NULL, 'S,M,L,XL,XXL', 35, 1),
  (4, 'Field Cap', 'field-cap', 'VS-ACC-006', 'Six-panel cap in washed cotton with a pre-curved brim and an adjustable strap at the back.', 24.00, NULL, 'cap', 'media-volt', NULL, 'One size', 22, 1),
  (4, 'Gym Backpack 24L', 'gym-backpack-24l', 'VS-ACC-007', 'A 24 litre gym backpack with a ventilated shoe compartment, a laptop sleeve and a water bottle pocket.', 72.00, NULL, 'backpack', 'media-sand', 'New', 'One size', 12, 1),
  (2, 'Grip Trainer', 'grip-trainer', 'VS-TRN-008', 'A flat, stable training shoe for lifting and gym work. Wide toe box, firm heel and a sticky rubber outsole.', 110.00, NULL, 'trainer', 'media-ink', NULL, '39,40,41,42,43,44,45', 16, 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), category_id = VALUES(category_id), description = VALUES(description),
  price = VALUES(price), compare_price = VALUES(compare_price), image = VALUES(image),
  media = VALUES(media), badge = VALUES(badge), sizes = VALUES(sizes);

-- No admin row here on purpose: this file is public, so it carries no password or hash.
-- install.php creates the admin account from the name, email and password you enter in step 2.
