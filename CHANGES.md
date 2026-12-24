# Release notes

## 0.2.2 (2026-12-24)

- A cancelled meeting is always announced to a group that was told about it. Before, a group member's cancellation soon after the last message was silent, so the group kept a time that no longer existed. If the meeting had been moved since, the message names both times.
- After confirming a time, the page says so when the group was not messaged. It always said members had been notified.
- The teacher overview can be sorted by group, response rate and meeting time.
- When "Any group member may confirm" is on, a group member who confirms, changes or cancels the meeting time now notifies the group at most once every 10 minutes. This stops one member flooding the group with messages by repeating confirm and cancel. Their changes are still saved and shown on the activity page and in the calendar. Teachers (anyone with the "Confirm or cancel a group meeting" capability) are not limited.
- The help for "Any group member may confirm" now says that members can then also change or cancel a time a teacher confirmed, and explains the 10-minute message limit.
- The upgrade adds one field to the meetings table.

## 0.2.1 (2026-11-10)

- On the group overlap map, times that suit everybody are now blue instead of dark green, so they stand out clearly from the times that suit most people. A time is blue only when every member is available, not when some can come only "if need be".
- The activity's help text now describes its three uses: a whole course finding one time, group work (with separate groups, each group finds its own time and sees only its own members), and teachers planning together, in a staff course or by allowing the teacher roles the "Mark own availability" capability in the activity.
- No database changes.
