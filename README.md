# MRA WordPress theme

Needs WordPress 6.4 or newer and PHP 7.4 or newer.

## Install on a staging copy first

1. Take a full backup, then make a staging copy with the web host.
2. On staging, go to Appearance > Themes > Add New > Upload Theme and choose `mra-theme.zip`. Activate it.
3. Go to MRA site > Setup and press **Run setup**. It adds the Race day and History pages, fills the photo spots, board photos and sponsor logos from the media library, and leaves existing pages alone.
4. Look through the pages. Contact, Sponsors (`/sponsors/class-sponsors/`), Licenses (`/membership/license-membership-info/`) and Start racing (`/racers/come-race-with-us/`) now use the new designs at their old addresses. Their old text stays saved in WordPress but no longer shows. Leave Avada's plugins (Fusion Builder, Fusion Core) on for now.
5. Switch off Fusion Builder and Fusion Core on staging, then check the 13 pages and one post built with them. The theme strips Avada's layout codes and keeps the words, links and pictures, but complex layouts will be plainer.
6. In MRA site > Setup, turn on **Send old addresses to the new pages**.

To go back, activate Avada again. Nothing it stored is removed.

## Everyday changes, under "MRA site"

- **Photos**: change a photo once and it changes everywhere it is used.
- **Forms**: paste a link, choose when it shows and whether it opens on our site. Each form shown on our site has its own address, such as `/forms/protest/`, that works for QR codes.
- **Race rounds**: dates, tracks, and postponed or cancelled rounds.
- **Board members**: the Contact page. When someone new takes a role, change the name, photo and phone on that role instead of adding a new entry, so existing links keep working.
- **Sponsors**: the Sponsors page and the presenting sponsor on Home. Clear a sponsor's name to list its class as open for sponsorship.
- **Membership and fees**: prices and wording on Start racing and Licenses.
- **Race day links** and **History links**.
- **Track records**: enter a new record, or edit the whole list as a CSV. The last change can be undone.

Anyone with the Editor role can use these. Setup is for administrators.

## In any page or post

- `[mra_forms stage="during"]` shows a group of forms (`before`, `during` or `after`).
- `[mra_form id="protest"]` shows one form.
- `[mra_photo spot="school"]` shows a managed photo. Spots: home, raceday, school, volunteer, spectate, history, start.
