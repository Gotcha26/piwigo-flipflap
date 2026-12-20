# 02. The turn-off / restore cycle

> *"Turning off is easy. The hard part is knowing what to switch back on."*

## Table of Contents

- [02. The turn-off / restore cycle](#02-the-turn-off--restore-cycle)
  - [The page at a glance](#the-page-at-a-glance)
  - [Choosing what to turn off](#choosing-what-to-turn-off)
  - [Running the shutdown](#running-the-shutdown)
  - [What flipflap writes, and when](#what-flipflap-writes-and-when)
  - [Reading the report](#reading-the-report)
  - [Switching back on](#switching-back-on)
  - [Not waking a plugin](#not-waking-a-plugin)
  - [When reality has moved](#when-reality-has-moved)
  - [One state, never a history](#one-state-never-a-history)
  - [Forgetting the saved state](#forgetting-the-saved-state)
  - [flipflap never turns itself off](#flipflap-never-turns-itself-off)

---

## The page at a glance

![flipflap configuration panel|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/config.webp)

The flipflap page has four sections, always in the same order:

| Section | Role |
| --- | --- |
| **Switch back on** | What flipflap has saved, and since when.<br>Empty as long as you have not turned anything off. |
| **Turn plugins off** | The list of your currently active plugins, ready to be turned off. |
| **Maintenance & advanced options** | The lock offered after flipflap has been triggered.<br>The [safe mode for plugins](Safe-Mode).<br>The behavior of the accordions. |
| **Help & support** | All the buttons needed to report a problem or to find information. |

The order is not decorative: on the day of the outage, the first question is "what have I already
turned off?", not "what can I turn off?".

## Choosing what to turn off

![Section: Turn off plugins|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-desactiver.webp)

The **Turn plugins off** section lists **all your currently active plugins**, one card each, with
their version number. Every box is **ticked in advance**: the usual case is to turn everything
off, and an emergency is not the time to click twenty times.

Untick whatever you want to keep running. Nothing is saved at this stage — the selection lives
only in the page, until you start the shutdown.

flipflap is in the list too, **greyed out and without a checkbox**: see
[further down](#flipflap-never-turns-itself-off).

## Running the shutdown

Two buttons, two intentions:

| Button | Effect |
| --- | --- |
| **"Turn off selection"** | Turns off only the plugins whose box is ticked. Starts immediately. |
| **"Turn everything off"** | Turns off every active plugin, whatever the boxes say. Asks for confirmation, and **locks the gallery first** (see [Locking the gallery](Locking-The-Gallery#bulk-shutdowns-lock-the-gallery)). |

**"Turn everything off"** asks for confirmation, **"Turn off selection"** does not. This is not an
inconsistency: the selection *is* the confirmation — you have already gone through the list.
**"Turn everything off"** ignores what you have just unticked, and that is what deserves a second
question.

During the operation, the page shows a progress line: `3 / 12 — plugin-name`. Each plugin is
processed **one at a time**, in its own request. This is deliberate: if a third-party plugin's
deactivation code raises a fatal error, only *its* request dies. The following ones still go
ahead, and you get a complete report instead of a blank page.

## What flipflap writes, and when

This is the most important point of the whole plugin, so let us put it in black and white:

> **⚠️ flipflap saves the list of plugins to switch back on BEFORE turning off the first one.**

The order is not incidental. If the shutdown is interrupted midway — a plugin's fatal error, a
lost connection, a closed tab, a power cut — the plugins already turned off remain recoverable,
because their names were written before flipflap touched them.

```mermaid
sequenceDiagram
    participant V as You
    participant F as flipflap
    participant B as Database
    participant P as Plugins

    V->>F: Turn everything off
    F->>B: Writes the full list
    B-->>F: Written ✔
    Note over F,B: From here on, the list survives anything
    loop one plugin at a time
        F->>P: Turns the plugin off
        P-->>F: OK, or failure reported
    end
    F-->>V: Report
```

The reverse — turning off first, noting afterwards — would have produced exactly the scenario
flipflap exists to avoid: a gallery with its plugins turned off and no list to switch them back on.

## Reading the report

![Report after a shutdown|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-compte-rendu.webp)

At the end of the operation, flipflap shows what it did. The possible lines depend on the
action.

**After a shutdown:**

| Line | Meaning |
| --- | --- |
| `3 plugins turned off, 1 failure.` | The overall count, in the singular or plural to match. |
| `Skipped, not saved: …` | These plugins were not recorded in the state, so they were not touched. |
| `Failures: …` | These plugins could not be turned off. They stay active. |
| `X raised a fatal error and was skipped.` | The plugin itself crashed while being turned off. |
| `X did not answer properly.` | Uncertain case — see the [FAQ](Faq#a-plugin-did-not-answer-properly). |

**After switching back on:**

| Line | Meaning |
| --- | --- |
| `2 plugins switched back on, 0 failures.` | The overall count, in the singular or plural to match. |
| `Not found: …` | Their folder has gone: nothing to switch back on, entry removed from the list. |
| `Left off: …` | Marked "Do not wake": not switched on, entry removed from the list. |
| `Activated since the shutdown, left alone: …` | Activated after the shutdown, never recorded: left as they are. |
| `Failures: …` | These plugins could not be switched back on. |
| `X raised a fatal error and was skipped.` | The plugin itself crashed while being switched back on. |
| `X did not answer properly.` | Uncertain case — see the [FAQ](Faq#a-plugin-did-not-answer-properly). |
| `The state is kept for 2 failed plugins.` | Their name stays in the list: you can try again. |

A failure is never silent and never loses the matching entry. The principle fits in one sentence:
**as long as a plugin has not come back, its name stays in the list**.

## Switching back on

![Saved state|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/memory-state.webp)

The **Switch back on** section shows what flipflap has saved:

- the **date of the first shutdown** (and, if there were others, the date of the last addition);
- the **number of plugins to switch back on**;
- the **list** of those plugins, with their version at the time they were turned off.

One button switches everything on: **"Switch everything back on"**. There is nothing to tick. To
switch everything on **except** a plugin you consider suspect, see
[Not waking a plugin](#not-waking-a-plugin).

If nothing has changed since the shutdown, flipflap switches back on without asking anything. The
message "No saved state. Every active plugin is active on purpose." means there is nothing to
restore — the normal state of a healthy gallery.

## Not waking a plugin

![Do not wake up|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/do-not-waking-up.webp)

You turned every plugin off and found the culprit: a plugin you **must not** switch back on.  
→ Each card in the **Switch back on** section carries a red **"Do not wake"** button.

- One click marks the plugin: its card turns red, its name is struck through, the note
  *"Will not be woken"* appears and the button becomes **"Undo"**. A second click removes the mark.
- The mark is **saved**: it survives a page reload and closing the browser.
- The *"N plugins to switch back on"* counter no longer counts marked plugins.

On the next **"Switch everything back on"**, the marked plugin **stays off** and **leaves
flipflap's list**. The report says so: *"Left off: …"*. From then on it is an ordinary plugin,
installed and inactive: deleting it, updating it or switching it on one day is your call, from the
core **Plugins** page — that is outside flipflap's scope.

Marking a plugin does **not** open the discrepancies screen: it is your choice, not a surprise.
And if every plugin on the list is marked, **"Switch everything back on"** switches nothing on and
simply empties the list.

> 💡 Even if another tool called the reactivation service directly, flipflap refuses to wake a
> marked plugin: the protection is on the server, not only in the page.

## When reality has moved

Between the shutdown and the restore, the world may have changed: you reactivated a plugin *"just to
see"* by hand, a folder was deleted, a new plugin was installed... all of it while forgetting that a
"saved" state was still waiting to be used.  
Fortunately, flipflap checks all of this **before touching anything**, and sorts it into four
categories:

| Category | What flipflap does with it |
| --- | --- |
| **To switch back on** | The normal case: the plugin is present, inactive, expected. It is reactivated. |
| **Not found — folder removed, nothing to switch on** | Nothing to switch back on. Reported, never swept under the rug. |
| **Already switched on by hand** | Left alone, and removed from the list. |
| **Activated since the shutdown — these will be left alone** | **Never touched.** Switching back on turns nothing off, on principle. |

If either of the two middle categories is non-empty, flipflap shows the **"Things changed since
the shutdown"** screen before acting: the result would no longer match what a plain
**"Switch everything back on"** leads you to expect, so it shows you the discrepancies and waits
for your agreement. The **"Switch on anyway"** button goes ahead.

A restore without surprises never goes through this screen.
Plugins marked **"Do not wake"** do not appear on this screen either, and what is observed wins
over the mark: a marked plugin whose folder has gone is *not found*, and a marked plugin you
switched on by hand is *already switched on*.

> 💡 Looking at the discrepancies changes **nothing**. If you close the page in front of this
> screen, your saved state is intact.

## One state, never a history

![A single saved list|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/memorised.webp)

flipflap keeps **exactly one** list of "plugins to switch back on". Not one per session, not a
journal.

- The **first shutdown** creates the list.
- A **later shutdown**, before a restore, **adds** the new names to the same list. Nothing that
  was in it is overwritten or lost.
- The **date shown** stays that of the *first* shutdown — it tells you how long the gallery has
  been running amputated. The date of the last addition is shown next to it.

This list never contains flipflap itself: it does not turn itself off, so there is nothing to
switch back on on its account.

## Forgetting the saved state

The **"Forget saved state"** button erases the list without reactivating anything. It is for when
you have switched your plugins back on some other way, or decided they will stay off.

**It cannot be undone**, and flipflap says so in its confirmation: the plugins concerned will stay
off and will have to be switched back on by hand. After forgetting, the page returns to its resting
state — "No saved state".

## flipflap never turns itself off

flipflap is shown in the list of active plugins, greyed out, without a checkbox. This is neither
an oversight nor a privilege: **if flipflap could turn itself off, an emergency stop would take
away the only page able to undo it**. A rescue switch that turns off along with the rest is no
longer a rescue switch.

It is also why it is shown rather than hidden: a list where flipflap does not appear looks like a
bug, whereas a greyed-out card with its reason written underneath is understood at a glance.
