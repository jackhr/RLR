-- The home page lineup (vehicles.landing_order) is now managed by the admin as 1, 2, 3… with no gaps or
-- duplicates, and only vehicles ticked "Showing" can be in it. Bring existing data in line once, without
-- changing what the home page shows: the old home page listed every vehicle with a landing_order whether or
-- not it was "showing" (bookings were in HQ Rentals, so the flag was not kept up to date). So those vehicles
-- are marked showing rather than taken off, then the lineup is renumbered in its current order (ties broken
-- by id). Data only; no schema change.

UPDATE vehicles SET showing = 1 WHERE landing_order IS NOT NULL AND showing = 0;

UPDATE vehicles v
  JOIN (SELECT id, ROW_NUMBER() OVER (ORDER BY landing_order, id) AS n
          FROM vehicles WHERE landing_order IS NOT NULL) r ON r.id = v.id
   SET v.landing_order = r.n;
