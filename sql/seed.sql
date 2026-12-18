-- Velocity Sports — demo data. Same four categories and twenty-three products as the storefront.
-- Safe to run twice: rows are matched on their unique slug or email.

INSERT INTO categories (id, name, slug, sort_order) VALUES
  (1, 'Running', 'running', 1),
  (2, 'Training', 'training', 2),
  (3, 'Lifestyle', 'lifestyle', 3),
  (4, 'Accessories', 'accessories', 4)
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

INSERT INTO products (category_id, name, slug, sku, description, price, compare_price, image, media, badge, sizes, stock, is_active) VALUES
  (1, 'Aero Runner', 'aero-runner', 'VS-RUN-001', 'A daily running shoe with a light knit upper and a springy foam midsole. Built for road miles, easy long runs and everything between.', 129.00, '159.00', 'shoe', 'media-ink', 'Sale', '39,40,41,42,43,44,45', 24, 1),
  (1, 'Ridge Trail', 'ridge-trail', 'VS-RUN-009', 'A trail shoe with a grippy lugged outsole and a rock plate under the forefoot. Holds its line on loose gravel and wet roots.', 145.00, NULL, 'ridge-trail', 'media-sand', 'New', '39,40,41,42,43,44,45', 14, 1),
  (1, 'Tempo Racer', 'tempo-racer', 'VS-RUN-010', 'A light road shoe for tempo runs and race day. Low stack, snappy foam and a thin breathable upper that drains fast.', 119.00, NULL, 'tempo-racer', 'media-volt', NULL, '39,40,41,42,43,44,45', 11, 1),
  (1, 'Road Trainer', 'road-trainer', 'VS-RUN-011', 'A cushioned everyday trainer with a wide platform and a soft heel. The pair you reach for on recovery days.', 109.00, NULL, 'road-trainer', 'media-ink', NULL, '39,40,41,42,43,44,45', 20, 1),
  (1, 'Pace Tights', 'pace-tights', 'VS-RUN-012', 'Full-length running tights in a four-way stretch knit with a wide waistband and a zip pocket at the back.', 58.00, NULL, 'pace-tights', 'media-sand', 'New', 'XS,S,M,L,XL', 26, 1),
  (2, 'Dry Hoodie', 'dry-hoodie', 'VS-TRN-003', 'Mid-weight training hoodie in a quick-dry brushed fleece. Ribbed cuffs, a deep hood and a zip pocket for keys.', 64.00, NULL, 'hoodie', 'media-volt', 'New', 'S,M,L,XL,XXL', 30, 1),
  (2, 'Mesh Tee', 'mesh-tee', 'VS-TRN-004', 'Lightweight mesh training tee that moves air through the back panel. Soft seams, so it does not rub on long sessions.', 28.00, NULL, 'tee', 'media-sand', NULL, 'S,M,L,XL,XXL', 40, 1),
  (2, 'Pro Shorts', 'pro-shorts', 'VS-TRN-005', 'Five-inch training shorts with a lined waistband and a zip pocket. Stretch woven fabric that dries fast after a session.', 38.00, NULL, 'shorts', 'media-ink', NULL, 'S,M,L,XL,XXL', 35, 1),
  (2, 'Grip Trainer', 'grip-trainer', 'VS-TRN-008', 'A flat, stable training shoe for lifting and gym work. Wide toe box, firm heel and a sticky rubber outsole.', 110.00, NULL, 'trainer', 'media-ink', NULL, '39,40,41,42,43,44,45', 16, 1),
  (2, 'Training Tank', 'training-tank', 'VS-TRN-013', 'A light training tank with dropped armholes and a racer back. Cut loose through the body so it stays out of the way.', 26.00, NULL, 'training-tank', 'media-sand', 'New', 'XS,S,M,L,XL', 32, 1),
  (2, 'Track Joggers', 'track-joggers', 'VS-TRN-014', 'Tapered joggers with a drawcord waist, side stripes and a zip pocket. Warm enough for the walk to the gym, light enough to train in.', 52.00, NULL, 'track-joggers', 'media-volt', NULL, 'S,M,L,XL,XXL', 24, 1),
  (2, 'Sports Bra', 'sports-bra', 'VS-TRN-015', 'A medium-support sports bra in a smooth, quick-dry knit. Removable pads and a wide underband that does not dig in.', 34.00, NULL, 'sports-bra', 'media-sand', NULL, 'XS,S,M,L,XL', 22, 1),
  (2, 'Club Tee', 'club-tee', 'VS-TRN-016', 'A heavier cotton tee with a printed chest logo. Straight cut, ribbed neck and a hem that keeps its shape.', 30.00, NULL, 'club-tee', 'media-ink', NULL, 'S,M,L,XL,XXL', 38, 1),
  (3, 'Court Low', 'court-low', 'VS-LIF-002', 'A clean low-top sneaker in full-grain leather with a cushioned collar. Works with jeans, chinos and a tracksuit.', 89.00, NULL, 'sneaker', 'media-sand', NULL, '39,40,41,42,43,44,45', 18, 1),
  (3, 'Heritage 82', 'heritage-82', 'VS-LIF-017', 'A retro runner with a suede and mesh upper and a visible air heel. A 1980s shape on a modern sole.', 99.00, NULL, 'heritage-82', 'media-sand', 'New', '39,40,41,42,43,44,45', 16, 1),
  (3, 'Court White', 'court-white', 'VS-LIF-018', 'A plain white leather court shoe with a cupsole and a padded heel tab. The one that goes with everything.', 79.00, NULL, 'court-white', 'media-volt', NULL, '39,40,41,42,43,44,45', 19, 1),
  (3, 'Court Slides', 'court-slides', 'VS-LIF-019', 'Moulded slide sandals with a contoured footbed and a padded strap. For the locker room, the pool and the way home.', 32.00, NULL, 'court-slides', 'media-sand', NULL, '39,40,41,42,43,44,45', 28, 1),
  (3, 'Metro Low', 'metro-low', 'VS-LIF-020', 'A light lifestyle sneaker with a knit upper and a speckled foam sole. Soft underfoot, easy to slip on.', 85.00, NULL, 'metro-low', 'media-ink', NULL, '39,40,41,42,43,44,45', 15, 1),
  (4, 'Field Cap', 'field-cap', 'VS-ACC-006', 'Six-panel cap in washed cotton with a pre-curved brim and an adjustable strap at the back.', 24.00, NULL, 'cap', 'media-volt', NULL, 'One size', 22, 1),
  (4, 'Gym Backpack 24L', 'gym-backpack-24l', 'VS-ACC-007', 'A 24 litre gym backpack with a ventilated shoe compartment, a laptop sleeve and a water bottle pocket.', 72.00, NULL, 'backpack', 'media-sand', 'New', 'One size', 12, 1),
  (4, 'Water Bottle 750ml', 'water-bottle-750ml', 'VS-ACC-021', 'A double-walled steel bottle that keeps water cold for a full session. Screw cap with a carry loop, 750ml.', 16.00, NULL, 'water-bottle', 'media-ink', NULL, 'One size', 40, 1),
  (4, 'Steel Flask 500ml', 'steel-flask-500ml', 'VS-ACC-022', 'A slim 500ml stainless flask with a wide mouth and a leak-proof lid. Fits a cup holder and a side pocket.', 28.00, NULL, 'steel-flask', 'media-sand', NULL, 'One size', 25, 1),
  (4, 'Run Sock 3-Pack', 'run-sock-3-pack', 'VS-ACC-023', 'Three pairs of cushioned crew socks with a padded heel and a mesh band across the top of the foot.', 18.00, NULL, 'run-socks', 'media-volt', NULL, 'S,M,L', 45, 1)
,
  (1, 'Adidas Runner', 'adidas-runner', 'VS-RUN-024', 'A light Adidas running shoe in grey mesh with three-stripe branding and a soft foam midsole. Built for daily road miles.', 95.00, NULL, 'adidas-runner', 'media-ink', 'New', '39,40,41,42,43,44,45', 22, 1),
  (1, 'Nike Runner', 'nike-runner', 'VS-RUN-025', 'A white Nike running shoe with an airy mesh upper and a full-length foam midsole. Light on the foot and quick to drain.', 110.00, '130.00', 'nike-runner', 'media-sand', 'Sale', '39,40,41,42,43,44,45', 18, 1),
  (3, 'Adidas Gazelle', 'adidas-gazelle', 'VS-LIF-026', 'The Adidas Gazelle in black suede with white three stripes and a gum sole. A low-profile classic that goes with everything.', 105.00, NULL, 'adidas-gazelle', 'media-volt', 'New', '39,40,41,42,43,44,45', 16, 1),
  (3, 'Nike Dunk Low', 'nike-dunk-low', 'VS-LIF-027', 'The Nike Dunk Low in white and black leather with a padded collar and a grippy cupsole. The everyday sneaker that started on a basketball court.', 115.00, NULL, 'nike-dunk-low', 'media-ink', NULL, '39,40,41,42,43,44,45', 20, 1),
  (3, 'Nike Dunk High', 'nike-dunk-high', 'VS-LIF-028', 'Nike Dunk High in black and green leather with a high padded collar and a rubber cupsole. A taller cut of the same court classic.', 125.00, NULL, 'nike-dunk-high', 'media-sand', 'New', '39,40,41,42,43,44,45', 14, 1),
  (3, 'Nike Air Max', 'nike-air-max', 'VS-LIF-029', 'A Nike Air Max in white and burgundy leather with a visible air unit in the heel. Cushioned, breathable and built for all-day wear.', 135.00, '155.00', 'nike-air-max', 'media-volt', 'Sale', '39,40,41,42,43,44,45', 12, 1),
  (3, 'Air Jordan 1', 'air-jordan-1', 'VS-LIF-030', 'The Air Jordan 1 in black, white and royal blue leather with the wings logo at the collar. A high-top icon, still cut for the court.', 150.00, NULL, 'air-jordan-1', 'media-ink', NULL, '39,40,41,42,43,44,45', 10, 1),
  (2, 'Essential Tee', 'essential-tee', 'VS-TRN-031', 'A soft cotton training tee in white with a small chest mark. Straight cut, ribbed neck, holds its shape wash after wash.', 26.00, NULL, 'tee-essential', 'media-sand', NULL, 'S,M,L,XL,XXL', 40, 1),
  (2, 'Studio Tee', 'studio-tee', 'VS-TRN-032', 'A relaxed white tee in a heavier cotton jersey. Clean neckline, dropped shoulder, made for the gym and everywhere after.', 28.00, NULL, 'tee-studio', 'media-volt', 'New', 'S,M,L,XL,XXL', 36, 1),
  (2, 'Shadow Tee', 'shadow-tee', 'VS-TRN-033', 'A black crew-neck training tee in a quick-dry knit. Breathes through a session and comes out of the wash ready to go again.', 30.00, NULL, 'tee-shadow', 'media-ink', NULL, 'S,M,L,XL,XXL', 30, 1),
  (2, 'Fresh Tee', 'fresh-tee', 'VS-TRN-034', 'A light mint training tee in a breathable cotton blend. Cut loose through the body with a ribbed crew neck.', 28.00, NULL, 'tee-fresh', 'media-sand', 'New', 'S,M,L,XL,XXL', 34, 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name), category_id = VALUES(category_id), description = VALUES(description),
  price = VALUES(price), compare_price = VALUES(compare_price), image = VALUES(image),
  media = VALUES(media), badge = VALUES(badge), sizes = VALUES(sizes);

-- No admin row here on purpose: this file is public, so it carries no password or hash.
-- install.php creates the admin account from the name, email and password you enter in step 2.
