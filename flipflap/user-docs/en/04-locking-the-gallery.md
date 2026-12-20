# 04. Locking the gallery

> *"You lock to intervene. The trap is forgetting to reopen."*

## Table of Contents

- [What locking means](#what-locking-means)
- [Where the switch is](#where-the-switch-is)
- [Bulk shutdowns lock the gallery](#bulk-shutdowns-lock-the-gallery)
- [The warning that reminds you about the lock](#the-warning-that-reminds-you-about-the-lock)
- [No automatic unlocking](#no-automatic-unlocking)
- [The switch does not lie](#the-switch-does-not-lie)

---

## What locking means

Locking the gallery closes **public access** to the site for the duration of an intervention:

- your **visitors** — and any user who is not an administrator, logged in or not — get an
  unavailability page, served with HTTP code **503** (*service temporarily unavailable*), the one search engines read as "come
  back later" rather than "this page is gone";
- **you keep the whole administration**: nothing changes for a logged-in administrator, who
  keeps browsing the gallery and the panel normally.

flipflap **reimplements nothing**: it drives the `gallery_locked` setting of the Piwigo core,
exactly the same one as the **Tools → Maintenance** page. It is the same lock, with the same
mechanics and the same effects; flipflap merely puts it where you are when the gallery is in
trouble.

```
                     Locked gallery
                            │
             ┌──────────────┴──────────────┐
             ▼                             ▼
      Non-administrator               Administrator
             │                             │
   Unavailability page             Everything works
        (HTTP 503)                (gallery + admin)
```

## Where the switch is

![Section: Maintenance & advanced options|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-verrou.webp)

On the flipflap page, in the **Maintenance & advanced options** section, at the bottom of the
page. Expand it: the first switch is **Lock the gallery**.

Under the switch, a line always states the current state, in plain words:

- *"Currently open to the public."*
- *"Currently locked: visitors get an unavailability page."*

Locking asks for confirmation — closing a site to the public deserves a second. Unlocking does
not: reopening has never done any damage.

The effect is **immediate**. There is no "Save" button: the switch flips, the setting is written,
done.

> **This switch is a manual action, not a setting.** It conditions nothing: the emergency stop,
> "Deactivate all" and safe mode lock the gallery **whatever position the switch is in**, and
> there is no option to prevent it (see the next section). It exists to lock *without* turning
> off any plugin, and to reopen afterwards.

## Bulk shutdowns lock the gallery

There is **no setting** for this: every action that turns plugins off in bulk locks the gallery
**before** acting, every time — unless it is already locked, in which case there is nothing to
do. These are:

- the [emergency stop tile (STOP)](Emergency-Stop) on the administration home page;
- the **"Turn everything off"** button on the flipflap page;
- enabling [safe mode](Safe-Mode).

**"Turn off selection"** is not concerned: turning off a few hand-picked plugins is not a bulk
shutdown.

This is deliberate. As soon as plugins are turned off in bulk, the gallery can degrade for your
visitors: broken pages, missing features, even content a protection plugin used to hide. A single
action therefore shelters the site *and* isolates the plugins, with nothing to prepare in advance.
The confirmation of each of these actions says so before you validate.

If the lock cannot be set, the shutdown happens anyway — turning off takes priority over closing —
and the failure is reported, never silently dropped.

Locking also remains an action you can take on its own, at any time, with the switch above.

## The warning that reminds you about the lock

![Locked gallery warning|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-verrou-avertissement.webp)

As long as your gallery is locked, flipflap shows a warning on **every administration page**:

> Your gallery is locked: your visitors get an unavailability page and you are the only one still
> seeing it. — **Unlock it now**

The link is live: one click reopens the gallery, without hunting for the Maintenance tab — it
triggers the native action of the **Tools → Maintenance** page, to which you are then redirected.

Why this addition? Because the message Piwigo displays by default in this situation is *"The
gallery is locked for maintenance. Please, come back later."* — "come back later". It is a
sentence addressed to a visitor, and the administrator reads exactly the same one. Nothing tells
them where to unlock, or even that they have the power to. You lock to intervene, you repair, and
the gallery stays closed to the public because nothing draws attention to the lock any more.

> 💡 The warning triggers on **the real state of the gallery**, whatever the origin of the lock:
> flipflap's switch, an emergency stop, Piwigo's **Tools → Maintenance** page, or another plugin.
> It therefore applies even to someone who never uses flipflap's switch.

## No automatic unlocking

flipflap **never reopens your gallery on its own**. In particular:

- switching the plugins back on does not unlock the gallery;
- forgetting the saved state does not unlock the gallery;
- a bulk shutdown that locked the gallery does not reopen it when you switch the plugins back on
  (or leave safe mode).

This is deliberate. The moment the public comes back is a decision — often made after a check,
sometimes several hours after the repair. A tool that reopened the site for you would inevitably
get it wrong one day, and on that day it would expose a gallery you still knew to be broken.

The lock is lifted by hand, with flipflap's switch, with the warning's link, or with the **Tools →
Maintenance** page. All three do the same thing.

## The switch does not lie

If writing the setting fails — read-only database, permission denied, incident — flipflap shows
the error message **and puts the switch back on the gallery's real state**, read again from the
server. If that read fails in turn, the switch goes back to the state it had before your click,
the last confirmed one. Never on the state you asked for.

That is an important property for a rescue tool: a switch showing "locked" while the site stayed
open is worth less than no switch at all. For the same reason, the displayed state is read again
**on every page load**, never cached: the lock may have been set or lifted elsewhere in the
meantime.
