# 03. The emergency stop tile

> *"On the day it matters, the tool must be where you already are."*

## Table of Contents

- [03. The emergency stop tile](#03-the-emergency-stop-tile)
  - [Why a tile on the home page](#why-a-tile-on-the-home-page)
  - [The two faces of the tile](#the-two-faces-of-the-tile)
  - [Turning off from the tile](#turning-off-from-the-tile)
  - [Switching back on from the tile](#switching-back-on-from-the-tile)
  - [When the tile offers nothing](#when-the-tile-offers-nothing)
  - [Tile or full page](#tile-or-full-page)

---

![flipflap tile on the first page of the administration panel|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/tuile-admin.webp)

## Why a tile on the home page

When a gallery is in trouble, the administration home is the first page you open — and often the
only one that still responds. Forcing the administrator to find a menu entry, load a plugin page
and hope it displays adds three more chances to fail at the worst moment.

So flipflap adds **the emergency stop tile (STOP)** among the status badges of the home page
(**Administration → Dashboard**), next to the photo and album counters. It looks exactly like
Piwigo's native badges, and takes two clicks to use.

It is offered only to the **webmaster**: turning plugins off or back on is an action the Piwigo
core reserves for them, and a regular administrator does not see the tile.

## The two faces of the tile

![The tile at rest and waiting|300](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-tuile-deux-visages.webp)

The tile does not do the same thing depending on whether anything is saved:

| Appearance | Meaning | What a click triggers |
| :---: | --- | --- |
| **STOP** | Nothing is saved. The gallery runs with all its plugins. | Turns off **all** active plugins. |
| **`7` / pending** | Seven plugins are saved and waiting to be switched back on. | Switches all seven back on. |

In other words, the tile flips: it turns off when there is nothing to switch back on, and it
switches back on when something is waiting. A single spot, never two buttons to tell apart in an
emergency.

Hovering always gives the full sentence — *"flipflap — turn off every active plugin"* or
*"flipflap — switch pending plugins back on"*.

## Turning off from the tile

![Emergency stop confirmation|380](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-tuile-confirmation.webp)

A click opens a confirmation that says **what is going to happen**, not just "are you sure?":

> **Turn off 7 active plugins AND lock the gallery?**
> Their list is remembered: you will be able to switch them back on from this tile. Your
> visitors, however, will get an unavailability page until you unlock the gallery — switching the
> plugins back on does not reopen it.

The emergency stop **always** locks the gallery before turning off (see [Locking the
gallery](Locking-The-Gallery#bulk-shutdowns-lock-the-gallery)), regardless of the "Lock the
gallery" switch on the flipflap page: that switch is manual and the emergency stop does not
consult it. If it is **already
locked**, there is nothing to lock: the title becomes the one below, and the body points it out:

> **Turn off 7 active plugins?**
> Their list is remembered: you will be able to switch them back on from this tile or from the
> flipflap page. The gallery is already locked: your visitors get an unavailability page.

You do not close a gallery to the public without announcing it in the box you are reading.

The processing is **the same as from the full page**: the list is written to the database before
the first deactivation, plugins are processed one at a time, and the report is shown at the end
(`7 plugins turned off, 0 failures.`). See [What flipflap writes, and
when](Turn-Off-And-Restore#what-flipflap-writes-and-when).

Its last line always states the lock: *"Gallery locked: not accessible to the public."* or
*"Gallery open to the public."*

If the lock was requested but could not be set, flipflap says so explicitly — *"The gallery could
not be locked — the plugins were still processed."* — rather than letting you believe in a closed
gallery that is not.

## Switching back on from the tile

Same gesture, adapted message:

> **Switch 7 saved plugins back on?**
> Plugins that cannot be found, and those you already switched back on by hand, are simply
> dropped from the list. The gallery is currently open to the public.

If the gallery is locked, the last sentence becomes: *"The gallery stays locked: switching the
plugins back on does not unlock it."*

The report follows the same form — `7 plugins switched back on, 0 failures.` — and it too ends
with the state of the lock.

> **⚠️ Switching the plugins back on never unlocks the gallery.** If you had locked it, it stays
> locked until you decide to reopen it. That is your decision, not a side effect.

## When the tile offers nothing

If no plugin is active and nothing is saved, a click simply answers *"No active plugin to turn
off."* and writes nothing. No empty state is created — flipflap never saves a list containing
nobody.

## Tile or full page

Both surfaces work on **the same saved state**. Turning off from the tile and switching back on
from the page (or the other way round) works exactly as expected.

| You want to… | Use |
| --- | --- |
| Turn everything off, fast, without thinking | The **STOP tile** on the home page. |
| Pick plugins one by one | The **flipflap page**. |
| See what is saved, and since when | The **flipflap page**. |
| Review the discrepancies before switching back on | The **flipflap page** — it is the one that shows the comparison screen. |
| Lock or reopen the gallery | The **flipflap page**, *Maintenance & advanced options* section. |
