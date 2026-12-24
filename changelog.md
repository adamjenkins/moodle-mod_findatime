# Changelog

All notable changes to this project are documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/).

## [0.2.2] - 2026-12-24

### Fixed
- Cancelling a meeting the group was told of is always announced. Before, a member's cancellation within
  `RESEND_INTERVAL` (10 minutes) of the last message was silent, so the group kept a time that no longer existed. New
  field `findatime_meetings.announcedstart` holds the start time the group was last told of (0 after a cancellation
  message); `meetings::cancel()` always notifies when it is set and names that time, and the time the meeting was
  moved to since. It cannot be used to flood: the next confirmation by a member is still limited. The field is backed up, restored and shifted with the course dates.
- The notice after confirming says so when the group was not messaged ("Notify group members" unticked, or the
  10-minute limit); it always said members had been notified. `mod_findatime_cancel_meeting` returns a `notice` for a
  cancellation that was not announced.

### Added
- The teacher overview table can be sorted by group, response rate and meeting time
  (`classes/output/overview_table.php`); the total is now below the table.
- CI also runs on Moodle 4.5 (`MOODLE_405_STABLE`).
- Test: members of a group outside the activity's grouping cannot confirm (`access_test::test_grouping_member_setting()`).

### Security
- With `memberconfirm` on, a member could repeat confirm and cancel to send unlimited notifications (with their own
  note) to the whole group, bypassing the `RESEND_INTERVAL` limit of "Send meeting details". `meetings::confirm()`
  and `meetings::cancel()` now skip the group notification when the actor lacks `mod/findatime:confirm` and the
  meeting's `timenotified` is less than `RESEND_INTERVAL` (10 minutes) ago; the change itself is still saved and
  synced to the calendar. A cancellation that notifies now also sets `timenotified`. Holders of
  `mod/findatime:confirm` (RISK_SPAM) are not limited. Test: `meetings_test::test_member_notifications_rate_limited()`.

### Changed
- `memberconfirm_help` says members can then change or cancel a time a teacher confirmed, and describes the
  10-minute notification limit and that an announced meeting's cancellation is always announced.

## [0.2.1] - 2026-11-10

### Changed
- On the overlap map, heat level 6 (every member available, not "if need be") is blue (`#1565c0`, border `#0b3d78`,
  white text) instead of dark green in `styles.css`, for both the map blocks and the colour key swatch, so it stands
  out from the greens. The level formula (`\mod_findatime\output\heatmap::level()` and `amd/src/heatmap.js`) is
  unchanged; only its comments are updated.
- Strings `heathelp` ("blue times suit everybody") and `modulename_help` reworded: the help text describes the
  activity's three uses, a whole course, group work (with separate groups, each group finds its own time), and
  teachers planning together in a staff course or by allowing teacher roles `mod/findatime:respond`.
- The README and the camp listing summary and description describe the same three uses; the listing screenshots
  show the blue level.
- New `access_test::test_teachers_collaborate()` (teacher roles allowed `mod/findatime:respond` can respond and
  confirm, and the whole course is one pool); `required_test::test_levels()` adds cases showing blue needs every
  member available, not "if need be".

## [0.2.0] - 2026-10-24

### Added
- "Respond by" (RSVP) date: after it availability is read-only and only the answers given by then count.
- Reminders before the RSVP date to members who have not answered.
- An optional message and a "Notify group members" choice when confirming, and "Send meeting details".
- Calendar entries of meetings that have taken place stay in the course calendar when the activity is deleted.
- Necessary participants: automatic scheduling and the best times never use a time they cannot make; optionally
  such times are greyed out.
- The RSVP date in large type above the description.
- Start and end times as tooltips on the maps, and click to keep a time's details shown.

### Changed
- The overlap map is colour-coded from red (nobody) to dark green (everybody), with a colour key.
- Neutral and feedback colours come from the Moodle Design System tokens (falling back to the Bootstrap variables),
  so the styles follow Moodle 5.3's dark colour mode.
- The activity icon (`pix/monologo.svg`) is redrawn as a 24x24 line icon.
- The camp listing has new screenshots, summary and description.

## [0.1.3] - 2026-10-04

### Changed

- Release archives leave out development files (`.github`, `.camp`, `tests` and similar) through `.gitattributes` export-ignore rules, which the camp release workflow requires. No change to the plugin itself; this release carries 0.1.2 to the camp registry.

## [0.1.2] - 2026-10-04

### Added
- The GPL-3.0 licence text (`LICENSE`) at the repository root.

### Changed
- Maturity raised from `MATURITY_ALPHA` to `MATURITY_BETA`.
- CI: the non-blocking moodle.git `main` jobs become blocking `MOODLE_503_STABLE` jobs now that Moodle 5.3 is released.
- Composer: the `moodle/moodle` constraint is `^4.5 || ^5.0` (was `>=4.5 <5.4`), so new 5.x releases are not excluded.

## [0.1.1] - 2026-10-04

### Added
- Tagged releases are published to the camp plugin registry.

## [0.1.0] - 2026-09-28

### Added
- Availability grid with click-and-drag, touch and keyboard input, saved automatically through web services.
- Group overlap heatmap with names on hover and focus, and a ranked list of the best meeting times.
- Confirming, moving and cancelling a group's meeting; a group calendar event and Message API notifications follow.
- Automatic confirmation of the most popular time at a chosen moment; "Any group member may confirm" setting.
- Teacher overview of every group's response rate and meeting status; Moodle 5 course overview items.
- Activity completion rule "submitted availability", course reset, backup and restore, privacy provider, events.
