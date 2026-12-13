#!/bin/sh
set -e

wp core is-installed --allow-root 2>/dev/null || wp core install \
  --url="http://localhost:8080" \
  --title="Paul Jelden Laufcoaching" \
  --admin_user="admin" \
  --admin_password="admin1234" \
  --admin_email="paul.jelden.coaching@gmail.com" \
  --skip-email \
  --allow-root

wp theme activate pj-laufcoaching --allow-root

wp option update blogdescription "Individuelles, datenbasiertes Lauftraining" --allow-root

# Legal pages (slugs must match page-*.php template file names)
if ! wp post list --post_type=page --field=post_name --allow-root | grep -q '^impressum$'; then
  wp post create --post_type=page --post_status=publish --post_title="Impressum" --post_name="impressum" --allow-root
fi

if ! wp post list --post_type=page --field=post_name --allow-root | grep -q '^datenschutzerklaerung$'; then
  wp post create --post_type=page --post_status=publish --post_title="Datenschutzerklärung" --post_name="datenschutzerklaerung" --allow-root
fi

wp rewrite structure '/%postname%/' --allow-root
wp rewrite flush --allow-root

echo "SETUP-DONE"
