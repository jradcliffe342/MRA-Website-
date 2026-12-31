# MRA website rebuild plan

Based on a review of the public site on December 30, 2026. No admin access was used.

## Recommendation

Stay on WordPress and replace the theme. The site already runs WordPress with the Avada page builder. Keeping WordPress means the 278 news posts, 411 publicly listed media files, page addresses and logins all stay put. The upkeep trouble comes from Avada and overlapping plugins, not from WordPress itself.

Replace Avada with a small custom theme and one MRA settings screen for photos, forms and race rounds. Moving to Squarespace or Wix would mean re-importing the archive, and many old links would need redirects.

## How each goal is met

| Goal | Today | New site |
|---|---|---|
| Modern templates | Home page HTML alone is 1.6 MB, desktop-first | Light templates that work on a phone at the track |
| History | Split across a long records page, SpeedHive, an outside lap time tool and unsorted news (276 of 278 posts are "Uncategorized") | One History page with a search across records and news, plus links to every outside archive |
| Photos | Placed by hand, page by page | Named photo spots. Change one and every page using it updates |
| Forms | Drop and protest links sit in sentences between Drive folders | One forms list feeding Race day and Home. Each form can open on our page or as a link, and be turned off |

## What moves where

| Current page | New home |
|---|---|
| /racers/schedule-grids-results/, /current-call/, /mra-live/, /racedayinfo/ | Race day |
| /schedule/season-schedule/, /schedule/race-day-schedule/, monthly meetings | Schedule |
| /racers/track-records-archives/, /race-results-standings/, programs, old rulebooks, news | History |
| Come race with us, new racer school, license/membership, preregistration, contingency, rulebook | Start racing |
| Class sponsors, sponsorship information, advertising | Sponsors |
| Contact, board election, by-laws, social media policy, AMA | About |
| Volunteer, safety crew, donate, spectator info | Volunteer and watch |

News posts keep their exact addresses. Every page that moves gets a permanent redirect, so old links, printed QR codes and search results keep working.

## Brand rules for the theme

From the MRA Branding Guidelines (March 2022).

| Item | Rule used |
|---|---|
| Main color | MRA Blue #0071AD, with the guide's shades and tints (#001622 text, #E5F0F6 panels, #CCE2EE lines) |
| Accent | Yellow #FAC319, from the guide's complementary colors |
| Headings | Montserrat Bold. Titles up to 32pt, sections up to 24pt, smaller on phones. One H1 per page |
| Body | Open Sans, about 13pt |
| Logo | Full-color logo on white. Use the original web PNG from the brand folder, not a copy from the guide |
| Wording | "Roadracing" is one word |
| Photos | JPG. Up to 2,000 px wide for lead photos, about 800 px in content, 400 px for medium photos |

To settle with the board:
- The guide's tagline says "safe roadracing events". The current site banner says "safe and competitive motorcycle roadracing events". The prototype uses the guide.
- The guide's positioning statement is still marked as needing to be written.

## Clean-up found along the way

- The discussion forum (forums.mra-racing.org) returned a server error, and the site still links to it.
- 367 of 411 media files have no description for screen readers.
- Two record times look like typos: Modern Vintage MW at HPR Full (1.52.462) and Supertwins MW at Pueblo (1:37.9774). They are shown as published.
- Leftovers that can probably go: "Rulebook test", two template pages, the 2018 sponsors page, and section pages with placeholder content.
- Several race day pages depend on Google Drive folders. Decide which shared MRA account owns them.

## Steps

1. Agree on the look and page list using the prototype.
2. Take a full backup and set up a private staging copy with the current host.
3. Done: the theme (`mra-theme.zip`), with new designs for Home, Race day, Schedule, History, Start racing, Licenses, Sponsors and Contact, and screens to edit them. Install it on staging using `mra-theme/README.md`.
4. On staging, run Setup, switch off Avada's builder plugins, check the older pages, then turn on the redirects. Sort news into categories.
5. Have two board members change a photo and a form without help. Fix whatever trips them up.
6. Switch over before the April 11 race school, well clear of a race weekend.

## Needed from the board

- A check of the names, phone numbers, sponsors and prices carried over from the current site, before the 2027 season
- The sponsor list on the current site is headed 2026
- WordPress admin and hosting access for whoever builds it
- Approval to replace Avada
- Confirmation that the photos in use may be reused, with photographer credits
- Who may edit photos and forms after launch
