# Burarria Galaxy (PHP 8 + mysqli + jQuery)

Global CSS is `module/header.css`. The game is played on phones (about 412px wide, breakpoint `max-width:560px`) and on desktop. Work on branch
`feature-menuUI`; no pull request unless asked. Commit messages end with the Co-Authored-By / Claude-Session lines the session gives.

## The visual design is half of the product: not "it works" but "it is good"

Before you show anything, finish this review and write the answers down. Do not report a UI change as done without it.

0. **Never copy CSS from your own earlier work, copy the game's standard.** A new popup / button / tile uses the existing base classes with NO override of
   position, size or colour unless you can say why the standard fails. Then compare the new element with an existing one of the same kind (same viewport): measure
   both (getBoundingClientRect / getComputedStyle) and make them match. Example of the mistake: a popup close button is half outside the box
   (`.ctnCardDetail.upgradeResult .close-btn`); a copied `right: 8px; top: 8px` override put it inside. If the box clips it (overflow), scroll an inner wrapper instead.
1a. **Never invent a new image format** (size, ratio, crop, shape) for portraits, pictures or icons. Find how the game already shows the same kind of picture (e.g. `cardItem cardAvatar mini` round portraits, `DATA/CARD/<id>_tn.jpg`), reuse that markup and class, and check its real size and shape with the tool before you build; ask if no existing format fits.
1. **Look for an existing pattern first.** Search the whole repo for the same kind of control (Next / Back, popups, tiles, tabs, tooltips, select menus) and
   reuse how it already looks and behaves. Back and Next are left / right of one row, in the same style, in the tutorial popup and the character creator.
   Never invent a second style for something that exists.
2. **Hierarchy:** which element is primary? Is it clearly the most noticeable one? Secondary actions must look secondary.
3. **Alignment and spacing:** do edges line up with the neighbouring elements (text, boxes, titles)? Are the gaps the same everywhere? Is anything cramped, tight, or floating?
4. **Contrast and size:** text on dark backgrounds must be clearly readable. A subtitle is never bigger than its title. Touch targets are big enough.
5. **Consistency:** same radius, border, font, colours and wording as the rest of the game. Hints are not in all caps.
6. **Every state and size:** empty, first-time, error, long text, disabled, hover; phone and desktop; the other pages that use the same class (a CSS change is checked on those pages too).
7. **Double-check the CSS with the tool, always, even when nothing looks wrong.** Run
   `NODE_PATH=$(npm root -g) node tools/layoutCheck.js "<url with ?uuid=...>"` (phone and desktop; the optional 3rd argument is JS to run first, for example to open
   the next scene or a popup). It reports page overflow, overlapping controls and labels, text that wrapped or is cut off, and elements that stick out of their parent.
   Every line it prints is either fixed or explained (a known false positive) in your answer. It does not replace looking at the screenshot.
8. **Criticise your own result.** Look at the screenshot like a player who sees it for the first time and list what is wrong or unpolished. You must find something to
   improve in the first pass; if you really find nothing, look again. Fix, look again, and only then show the final result.

9. **Every visible change gets a final screenshot, even a label rename or a text change.** A shorter or longer text changes how the menu, tabs, chips and rows wrap and line up. Look at it myself first (never send an image I have not looked at), then show it. Never skip it because the change "is only text".

Say plainly what was not checked (for example a real phone). Never show broken or unfinished work. Never claim a check you did not do.

## Order of work for every UI change (the user's first rule)

Change, measure, screenshot, look, fix, look again, and only then show the FINAL result. Never open or send an intermediate picture. Commit only finished work.
Compare every new popup / button / tile with the existing one of the same kind, with the tool, before the screenshot:
`NODE_PATH=$(npm root -g) node tools/compareStyle.js "<url>" "<new selector>" "<reference selector>" [412,1100] [js to run first]`
(styles must be identical; position differences must be explained, e.g. Back left / Next right, or a different box width). Popup close buttons: compare `#newWin .close-btn` with `#charWin .close-btn` / `#tutorialWin .close-btn`.

## Safety margin for absolutely positioned elements (user rule)

Anything `position:absolute` (close button, badge, sign, portrait, tooltip) needs reserved space on the CONTAINER of all the content, never only on the one title next to it, because the next overlap will be another element. Every new title / label: check that it fits at 412px and 1100px with room to spare, and run
`NODE_PATH=$(npm root -g) node tools/stressCheck.js "<url>" 412,1100 "<js that really opens the popup, never display:block by hand>" "<label>"`
(it makes every text ~25 characters longer, one at a time, and reports overlaps with absolute elements and text leaving the screen; nothing found is required, every line is fixed or explained).
Before answering, look at the final screenshot for anything overlapping or oddly placed. "The tool found nothing" never replaces looking; if the screenshot shows a problem, it is a problem.

## Screenshots

- Playwright and Chromium are pre-installed. Use a 412px viewport for phone and 1100 to 1280px for desktop. Remove the tutorial overlays before shooting.
- Wait until fade-in animations of popups, toasts and steps are finished (about 1.5 s after the popup shows or a step changes) before the screenshot: a half-faded text is not a final picture.
- Every image you open is shown to the user at once, including broken intermediate states. So run the non-visual checks first (tools/layoutCheck.js, measurements
  against a reference element), fix what they find, and only then open a screenshot, once, as the final picture.
- View screenshots at normal size, whole component and its surroundings, so layout problems are visible; zoom only to inspect details after that.
- The user sees every image opened with Read: never both Read and send the same image. Put phone comparisons in ONE labelled montage; desktop shots separate.
- Files the user can open must be in the working directory or the session scratchpad.

## Working rules

- Do only what is asked. Read requests literally; if a phrase is ambiguous, pick the plain meaning and say what you assumed, or ask one short question.
- Never make the user repeat a rule. Rules given once are rules for everything after (they are collected here).
- When the user asks to "show" a list ("show the list", "show the list to confirm", "show me X"), print the full list in the reply, every item, in order, in its final form (changes applied). Never answer "unchanged" or "as before". Only when the user did NOT ask to see it may the reply just say what was done.
- Be honest: if something cannot be done or was not done, say so. Never agree to a rule you will not follow.
- Replies are short: state the result, then what was not checked. No excuses.
- SQL: `sql/ultragamestatLive-18-12-2026.sql` is the dump of the live database (the older `sql/ultragamestat-17-12-2026.sql` is only the local copy the merge was built from). New SQL goes into its own `sql/<feature>.sql` (idempotent) AND is appended to `sql/run_all_migrations.sql`, `sql/updates_latest.sql` and `sql/recap_latest.sql`, which hold only what is NOT in the live dump yet (now: `live_merge` = live schema + branch content merged with live data, then `lore_stats`, table `granklistseen`, `vids_category`, `golra_start_area`, `probe_upgrades`, `golra_scouting`, `golra_digging_name`). When the user adds a newer live dump, trim those files again. Give the user ONE file name to run.

## Design rules the user has given

- Tutorial popup text is short, with bold keywords. Menu and submenu links are tight.
- Never wrap a button in an extra span. Tooltips live inside the element with `position:absolute`.
- Fix overflow bugs without first showing them broken. Error messages never say "in My Characters".
- Story text boxes: the speaker name is a square box, as wide as the portrait, half inside the text box; no rounded corners with a portrait.

## Technical notes

- Test DB: start MariaDB per command with `/tmp/startdb.sh` (it can reset between commands, so set up data and test in the same command). PHP server:
  `php -S localhost:80 -t /home/user/ultragamestat`. Log in with `?uuid=<uuid>`.
- `module/header.php` holds production DB credentials: leave it alone and never share them.
- Stop only processes you started.
