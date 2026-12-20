# Changelog

Notable changes to flipflap, release by release.

## [1.0.0]

First public release of flipflap: an emergency switch for the day a failed update makes the gallery administration unusable; it remembers the active plugins, turns them off, and can switch them back on.

### Added

**Switch plugins off and back on**

- Remembers the list of active plugins, then deactivates all the gallery's plugins (or a
  selection), except flipflap itself: it cannot deactivate itself.
- The list is saved before the first deactivation: if the operation is interrupted, the plugins
  already switched off remain recoverable.
- "Switch everything back on" restores the remembered list. If things have changed in the meantime
  (a plugin already re-enabled by hand, a plugin folder gone), a confirmation screen points it out
  before acting.
- A second shutdown before restoring adds to the remembered list instead of replacing it.
- "Forget saved state" erases the memory without reactivating anything.
- A third-party plugin that crashes during the operation does not stop the others; the final
  report lists what failed.
- "Do not wake": a red button on each card of the remembered state excludes a suspect plugin from
  the switch-back-on. "Switch everything back on" leaves it off and removes it from the list. The
  mark can be undone ("Undo") until the switch-back-on has happened, and the report names the
  plugins "Left off".
- An "emergency stop" tile on the administration home page (webmaster only) switches plugins off in
  one click, without leaving the page, after confirmation, and switches them back on the same way.
- A "Safe mode for plugins" switch makes every plugin ineffective at once, without touching the
  database. It requires the Piwigo core "safe mode" patch, described in the help.
- Switching plugins off or on, like locking the gallery, is reserved to the webmaster.

**Gallery lock**

- Locks the gallery in maintenance mode: visitors see Piwigo's unavailable page, the
  administration stays reachable.
- The emergency stop, "Turn everything off" and safe mode lock the gallery first, unless it is
  already locked, so visitors are not exposed to a degraded gallery; if locking fails, the shutdown
  still happens and the failure is reported. "Turn off selection" and the switch-back-on do not
  touch the lock: switching plugins back on never reopens the gallery.
- While the gallery is locked, a warning is shown on every administration page, with a one-click
  unlock link.
- Built-in help ("?" button) in French and English.
