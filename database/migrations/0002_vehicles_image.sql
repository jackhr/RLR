-- site/0002_vehicles_image.sql — each vehicle's photo file, uploaded in the admin.
-- Photos live in public/uploads/vehicles/700/<image> (and the full size in .../original/).
-- Until now the photo was found from the slug (assets/images/vehicles/<slug>.jpg), so existing vehicles keep
-- that file (app/bin/import-vehicle-photos.php copies it into place).

ALTER TABLE vehicles ADD COLUMN image VARCHAR(191) NULL;

UPDATE vehicles SET image = CONCAT(slug, '.jpg') WHERE image IS NULL;
