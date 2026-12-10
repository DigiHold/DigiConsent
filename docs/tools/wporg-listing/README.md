# WordPress.org listing: screenshots and preview

The 9 screenshots of the listing come from the demo shop "Lumen Prints", the tests site of the DigiCommerce wp-env (http://localhost:8893). DigiConsent stays inactive there between two runs, so the DigiCommerce screenshots keep a shop without a banner.

```sh
T=wp-env-digicommerce-138356ea-tests-cli-1
export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules
docker exec $T wp plugin activate digiconsent
docker exec $T wp post update 3 --post_status=publish        # the privacy policy page the banner links to
for f in seed tune pro; do docker cp $f.php $T:/tmp/dc-$f.php && docker exec $T wp eval-file /tmp/dc-$f.php; done

docker exec $T wp plugin activate digiconsent-pro
node shots.cjs out behavior,advanced                          # the 2 Pro screens
docker exec $T wp plugin deactivate digiconsent-pro
node shots.cjs out shop-banner,settings-panel,general,design,category,stats,logs

docker exec $T wp plugin deactivate digiconsent
docker exec $T wp post update 3 --post_status=draft
```

Files are 1920 x 1200 (1280 x 800 at 1.5x). Order in the listing: shop-banner (saved as JPG, `sips -s format jpeg -s formatOptions 90`), settings-panel, general, design, category, stats, logs, behavior, advanced.

`python3 preview.py ../../../readme.txt <folder with the screenshots>` writes `preview.html`, the readme as WordPress.org shows it with the screenshots and their captions.

WordPress.org cuts the description after 2,500 words, and the sections it doesn't know (External services, Source code) count in it, so count the words before adding text.
