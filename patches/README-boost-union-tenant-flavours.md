# Boost Union callbacks: tenant flavours

Everon stores MuTMS tenant ↔ flavour mappings and the matching predicate itself
(`\theme_boost_union_everon\local\flavours`). Boost Union decides which flavour applies.
From Everon **v5.3-r44** that decision calls two generic plugin callbacks. Everon does
**not** rewrite `flavourslib.php` on install, upgrade, or page load.

## Callbacks

Implemented in `theme/boost_union_everon/lib.php`:

1. `theme_boost_union_everon_extend_flavour_cache_key()` adds `t{tenantId}` to the
   flavours session cache key (`{categoryId}_t{tenantId}`).
2. `theme_boost_union_everon_flavour_applies($flavour)` returns true when the flavour
   is mapped to the active MuTMS tenant. Boost Union checks this after categories and cohorts.

If Everon is not installed, Boost Union behaviour stays stock.

## One-time patch on Boost Union

`theme_boost_union_get_flavour_which_applies()` has to call those callbacks. The generic
diff is:

`patches/upstream/boost-union-flavour-callbacks.patch`

Apply it once, from the Moodle public root, to the pinned Boost Union version, then purge caches:

```bash
patch -p1 --forward --dry-run < theme/boost_union_everon/patches/upstream/boost-union-flavour-callbacks.patch
patch -p1 --forward < theme/boost_union_everon/patches/upstream/boost-union-flavour-callbacks.patch
php admin/cli/purge_caches.php
```

Re-apply the same diff after a Boost Union upgrade that restores a stock `flavourslib.php`.
Do this in the release or image build. The web server does not need write access to the file.

`patches/boost_union-flavour-tenant-hook.patch` is the retired Everon-specific hook
(hardcoded class names, applied from `after_config` with `shell_exec`). Do not apply it.
Do not leave it in place together with the callback patch.

## Status check

Site administration → Reports → Status checks reports whether `flavourslib.php` calls
`extend_flavour_cache_key` and `flavour_applies`, and whether the retired Everon marker
is still present. The check only reads the file.

## Upstream

Contribute `patches/upstream/boost-union-flavour-callbacks.patch` to Boost Union.
After it ships in a release Everon depends on, drop the local patch. Keep the two
lib.php callbacks.
