-- database/seeds/0001_sample_data.sql — LOCAL DEVELOPMENT SAMPLE DATA ONLY. Never run in production.
-- Load after migrations on an empty local database:
--   mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql
-- The home page fleet as published on the live site on 2026-12-04, plus a few vehicles that are not on the home
-- page (photos from the old repo). No customer data. Bookings are in HQ Rentals, so there are no add-ons or
-- discounts here.

INSERT INTO vehicles (`id`, `name`, `type`, `slug`, `showing`, `landing_order`, `base_price_XCD`, `base_price_USD`, `insurance`, `times_requested`, `people`, `bags`, `doors`, `4wd`, `ac`, `manual`, `image`) VALUES
    (1, 'Toyota Yaris', 'hatchback', 'toyota_yaris_1', 1, 1, 122, 45, 10, 0, 5, 2, 4, 0, 1, 0, 'toyota_yaris_1.jpg'),
    (2, 'Toyota Corolla', 'sedan', 'toyota_corolla', 1, 2, 149, 55, 12, 0, 5, 0, 4, 0, 1, 0, 'toyota_corolla.jpg'),
    (3, 'Toyota Raize', 'SUV', 'toyota_raize', 1, 3, 163, 60, 12, 0, 4, 2, 4, 0, 1, 0, 'toyota_raize.jpg'),
    (4, 'Kia Seltos', 'SUV', 'kia_seltos', 1, 4, 177, 65, 15, 0, 5, 2, 4, 0, 1, 0, 'kia_seltos.jpg'),
    (5, 'Kia Sportage', 'SUV', 'kia_sportage', 1, 5, 190, 70, 15, 0, 5, 3, 4, 1, 1, 0, 'kia_sportage.jpg'),
    (6, 'Suzuki Jimny', 'SUV', 'suzuki_jimny', 1, 6, 190, 70, 15, 0, 4, 2, 2, 0, 1, 0, 'suzuki_jimny.jpg'),
    (7, 'Toyota Rav4', 'SUV', 'toyota_rav4', 1, 7, 217, 80, 15, 0, 5, 4, 4, 1, 1, 0, 'toyota_rav4.jpg'),
    (8, 'Hyundai Tucson', 'SUV', 'hyundai_tucson', 1, 8, 217, 80, 15, 0, 5, 4, 4, 0, 1, 0, 'hyundai_tucson.jpg'),
    (9, 'Jeep Wrangler (4-Door)', 'SUV', 'jeep_wrangler', 1, 9, 299, 110, 20, 0, 5, 5, 4, 0, 1, 0, 'jeep_wrangler.jpg'),
    (10, 'Toyota Prado', 'SUV', 'toyota_prado', 1, 10, 380, 140, 25, 0, 7, 0, 4, 0, 1, 0, 'toyota_prado.jpg'),
    (11, 'Ford Bronco Hard Top', 'SUV', 'ford_bronco_hard_top', 1, 11, 380, 140, 25, 0, 5, 5, 4, 0, 1, 0, 'ford_bronco_hard_top.jpg'),
    (12, 'Toyota Hilux', 'pickup', 'toyota_hilux', 1, NULL, 217, 80, 15, 0, 5, 0, 4, 1, 1, 0, 'toyota_hilux.jpg'),
    (13, 'Toyota Noah', 'van', 'toyota_noah', 0, NULL, 217, 80, 15, 0, 8, 2, 5, 0, 1, 0, 'toyota_noah.jpg');
