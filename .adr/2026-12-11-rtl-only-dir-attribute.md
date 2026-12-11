# Only set dir="rtl" on the html element for RTL locales

- Date: 2026-12-11
- Status: Accepted

## Context
The observer `LokiCheckout\Rtl\Observer\AddDirSupportToHtml` (event `layout_load_before`, frontend area) set the `dir` attribute of the `<html>` element on every page: `rtl` for RTL locales and `ltr` for all others. This overwrote any `dir` value set by a theme or another module, also on pages where this module has nothing to add. The language was detected by the first two characters of the locale, so the three-letter language codes `arc` and `khw` in the RTL list could never match.

Magento renders `<html>` attributes without escaping (`Magento\Framework\View\Page\Config\Renderer::renderElementAttributes()`), so whatever is passed to `setElementAttribute()` must be a safe, fixed value.

## Decision
- `dir="rtl"` is only set when the language of the current locale is in the RTL list; for all other locales the observer does nothing (browsers default to `ltr`).
- The language is the part of the locale before `_` (for instance `khw` from `khw_PK`), compared strictly against the list in the class constant `AddDirSupportToHtml::RTL_LANGUAGES`.
- The value written is always the literal `rtl`, never a value derived from configuration or the locale.

## Consequences
- Backward compatibility: pages with an LTR locale no longer get `dir="ltr"` from this module. Visual behaviour is unchanged, because `ltr` is the browser default. CSS or JS selecting on `[dir="ltr"]` no longer matches unless something else sets it.
- Changed method signatures: none; the constructor now uses readonly promoted properties with the same arguments.
- Configuration, DB schema, DI, events, API: none.
- Behavior: locales `arc` and `khw` now get `dir="rtl"`. A `dir` set by other code on LTR pages is no longer overwritten.

## Upgrade notes
Themes that relied on `dir="ltr"` being present on `<html>` should use `:not([dir="rtl"])` or set the attribute themselves.
