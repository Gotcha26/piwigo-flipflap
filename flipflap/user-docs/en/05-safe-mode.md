# 05. Safe mode for plugins

> *"Turn everything off at once, without undoing anything."*

## Table of Contents

- [What safe mode does](#what-safe-mode-does)
- [Safe mode or "Turn everything off"](#safe-mode-or-turn-everything-off)
- [Enabling it](#enabling-it)
- [A core patch is required](#a-core-patch-is-required)
- [Leaving it](#leaving-it)
- [The switch does not lie](#the-switch-does-not-lie)

---

## What safe mode does

Safe mode makes **all plugins ineffective at once** while you investigate a blockage. Your
administration stays available.

It touches **no row of the database**. It creates a simple file, `local/config/plugins_safe_mode`,
which Piwigo's core reads *before* loading the plugins: if it exists, no plugin is loaded.
Removing the file restores everything exactly as it was.

This is the essential difference with the [turn-off / restore](Turn-Off-And-Restore) cycle:
nothing is deactivated, so nothing has to be saved, and nothing can be forgotten along the way.

## Safe mode or "Turn everything off"

| | Safe mode | Turn everything off |
| --- | --- | --- |
| What it changes | A file, nothing in the database | The state of each plugin, in the database |
| The plugins' deactivation code | **Never run** | Run, plugin by plugin |
| To go back | Leave the mode | Switch everything back on, from the saved state |
| If a plugin crashes while turning off | Not applicable | Reported in the report |
| flipflap during the operation | Ineffective too | Still active |

Safe mode is the safest move when the plugins' own code is suspect: it runs nothing of what they
contain. "Turn everything off" is the right choice when you then want to reactivate the plugins
one by one to find the culprit.

## Enabling it

![Switch: Plugin safe mode|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-mode-sans-echec.webp)

In the **Maintenance & advanced options** section of the flipflap page, the **Safe mode for
plugins** switch (reserved for the webmaster). Under it, a line always states the current state:

- *"Inactive: plugins load normally."*
- *"Active: plugins have no effect."*

Enabling it asks for confirmation (*"Enable safe mode?"*), and the box says what is going to
happen: the site's plugins will have no effect until you leave the mode, nothing is deactivated,
and flipflap — ineffective too — will no longer be shown. If the gallery is not already locked, it is locked **first**
(see [Locking the gallery](Locking-The-Gallery#bulk-shutdowns-lock-the-gallery)); leaving the mode does not reopen it. The effect is **immediate**: the mode
applies as soon as you confirm, without waiting.

Once the mode is active, flipflap **automatically takes you back to the administration home page**
(`admin.php`): its own page is now ineffective and could no longer be displayed. That is where the
orange safe-mode banner is.

## A core patch is required

![Safe mode banner (shown here with the interface in French)|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-bandeau-sans-echec.webp)

flipflap's switch only creates the file. It is **a patch to Piwigo's core** that reads it so as to
load no plugin — and that patch is **missing from a stock Piwigo**.

> **⚠️ Without this patch, the switch is greyed out**, with the note *"Requires a patch to the
> Piwigo core, which this installation does not have."* The file would have no effect: flipflap
> therefore refuses activation, rather than letting you believe your plugins are neutralised.

One exception: if the file is **already in place** while the patch is missing (created by hand,
or before the patch was removed), the switch stays active — so that you can **remove** it.

With the patch, the confirmation is visible: once the mode is active, a **"Safe mode is active:
plugins have no effect."** banner appears at the top of the administration.

## Leaving it

From the banner at the top of the administration, use the **Disable safe mode** button. Since
flipflap is ineffective too while the mode is on, this is the only way out from the interface.

If the administration itself no longer responds, delete the file `local/config/plugins_safe_mode`
by hand (over FTP or with your host's file manager): the mode is left on the next load.

When a plugin has brought a page down, the banner may also name the plugin probably responsible,
with a **Deactivate this plugin** button and a copyable error report.

## The switch does not lie

As with the gallery lock, if writing the file fails (read-only folder, permission denied),
flipflap shows the error **and puts the switch back on the real state**, read again from the
server. If that read fails in turn, the switch goes back to the state it had before your click,
the last confirmed one. And the displayed state is read again **on every page load**: the file may have been created or
removed by hand in the meantime.
