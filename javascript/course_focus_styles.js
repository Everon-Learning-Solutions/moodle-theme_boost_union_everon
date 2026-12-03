/**
 * Injected Focus Mode layout CSS (fallback when aggregated theme CSS is stale).
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
(function(global) {
    'use strict';

    var STYLE_ID = 'theme-boost-union-everon-focus-live-css';
    var HTML_CLASS = 'theme-boost-union-everon-focus-mode';
    var OUTSIDE = ':is(.main-inner-outside-right,.main-inner-outside-left,.main-inner-outside-left-right)';

    var CSS = [
        'html.' + HTML_CLASS + ' .secondary-navigation,',
        'body.' + HTML_CLASS + ' .secondary-navigation,',
        'html.' + HTML_CLASS + ' .tertiary-navigation,',
        'body.' + HTML_CLASS + ' .tertiary-navigation{',
        'display:grid!important;grid-template-rows:minmax(0,0fr)!important;',
        'padding-top:0!important;padding-bottom:0!important;margin-bottom:0!important;',
        'opacity:0!important;visibility:hidden!important;pointer-events:none!important}',
        'html.' + HTML_CLASS + ' .secondary-navigation>*,',
        'body.' + HTML_CLASS + ' .secondary-navigation>*,',
        'html.' + HTML_CLASS + ' .tertiary-navigation>*,',
        'body.' + HTML_CLASS + ' .tertiary-navigation>*{',
        'overflow:hidden!important;min-height:0!important;height:auto!important;margin-top:0!important;margin-bottom:0!important}',
        '@media (prefers-reduced-motion:reduce){',
        'html.' + HTML_CLASS + ' .secondary-navigation,',
        'body.' + HTML_CLASS + ' .secondary-navigation,',
        'html.' + HTML_CLASS + ' .tertiary-navigation,',
        'body.' + HTML_CLASS + ' .tertiary-navigation{display:none!important}}',
        'html.' + HTML_CLASS + ' .drawer-toggles,',
        'body.' + HTML_CLASS + ' .drawer-toggles,',
        'html.' + HTML_CLASS + ' .drawer-toggler,',
        'body.' + HTML_CLASS + ' .drawer-toggler{display:none!important}',
        'html.' + HTML_CLASS + ' .drawer.drawer-left,',
        'html.' + HTML_CLASS + ' .drawer.drawer-right,',
        'html.' + HTML_CLASS + ' .drawer.drawer-top,',
        'body.' + HTML_CLASS + ' .drawer.drawer-left,',
        'body.' + HTML_CLASS + ' .drawer.drawer-right,',
        'body.' + HTML_CLASS + ' .drawer.drawer-top{visibility:hidden!important;pointer-events:none!important}',
        '@media (max-width:991.98px){',
        'body.' + HTML_CLASS + ' .drawer.drawer-left.show{left:calc(-285px - 10px)!important}',
        'body.' + HTML_CLASS + ' .drawer.drawer-right.show{right:calc(-315px - 10px)!important}}',
        '@media (min-width:992px){',
        'body.' + HTML_CLASS + ' .drawer.drawer-left.show{width:0!important}',
        'body.' + HTML_CLASS + ' .drawer.drawer-right.show{clip-path:inset(0 100% 0 0)!important}',
        'body.' + HTML_CLASS + '.limitedwidth:has(#theme-block-region-outside-left,#theme-block-region-outside-right,#theme-block-region-outside-top,#theme-block-region-header) .drawer.drawer-left.show{left:calc(-285px - 10px)!important}',
        'body.' + HTML_CLASS + '.limitedwidth:has(#theme-block-region-outside-left,#theme-block-region-outside-right,#theme-block-region-outside-top,#theme-block-region-header) .drawer.drawer-right.show{right:calc(-315px - 10px)!important}}',
        '@media (prefers-reduced-motion:reduce){',
        'html.' + HTML_CLASS + ' .drawer.drawer-left,',
        'html.' + HTML_CLASS + ' .drawer.drawer-right,',
        'html.' + HTML_CLASS + ' .drawer.drawer-top,',
        'body.' + HTML_CLASS + ' .drawer.drawer-left,',
        'body.' + HTML_CLASS + ' .drawer.drawer-right,',
        'body.' + HTML_CLASS + ' .drawer.drawer-top{transition:none!important}}',
        'html.' + HTML_CLASS + ' .drawer-offcanvas-toggle,',
        'body.' + HTML_CLASS + ' .drawer-offcanvas-toggle,',
        'html.' + HTML_CLASS + ' .divider:has(+ .drawer-offcanvas-toggle),',
        'body.' + HTML_CLASS + ' .divider:has(+ .drawer-offcanvas-toggle),',
        'html.' + HTML_CLASS + ' #theme-block-region-offcanvas-editing,',
        'body.' + HTML_CLASS + ' #theme-block-region-offcanvas-editing,',
        'html.' + HTML_CLASS + ' #theme-block-region-outside-top,',
        'html.' + HTML_CLASS + ' #theme-block-region-outside-bottom,',
        'html.' + HTML_CLASS + ' #theme-block-region-outside-left,',
        'html.' + HTML_CLASS + ' #theme-block-region-outside-right,',
        'html.' + HTML_CLASS + ' .theme-block-region-outside-left-spacer,',
        'html.' + HTML_CLASS + ' .theme-block-region-outside-right-spacer,',
        'html.' + HTML_CLASS + ' .theme-block-region-header-wrapper,',
        'body.' + HTML_CLASS + ' #theme-block-region-outside-top,',
        'body.' + HTML_CLASS + ' #theme-block-region-outside-bottom,',
        'body.' + HTML_CLASS + ' #theme-block-region-outside-left,',
        'body.' + HTML_CLASS + ' #theme-block-region-outside-right,',
        'body.' + HTML_CLASS + ' .theme-block-region-outside-left-spacer,',
        'body.' + HTML_CLASS + ' .theme-block-region-outside-right-spacer,',
        'body.' + HTML_CLASS + ' .theme-block-region-header-wrapper{display:none!important}',
        'html.' + HTML_CLASS + ':has(#theme_boost_union-drawers-offcanvas.show) .modal-backdrop,',
        'body.' + HTML_CLASS + ':has(#theme_boost_union-drawers-offcanvas.show) .modal-backdrop{display:none!important}',
        'html.' + HTML_CLASS + ' #page.drawers,',
        'body.' + HTML_CLASS + ' #page.drawers{margin-left:0!important;margin-right:0!important}',
        'body.' + HTML_CLASS + '.limitedwidth #page.drawers .main-inner,',
        'body.' + HTML_CLASS + '.limitedwidth.uses-drawers #page.drawers .main-inner,',
        'html.' + HTML_CLASS + ' body.limitedwidth #page.drawers .main-inner,',
        'html.' + HTML_CLASS + ' body.limitedwidth.uses-drawers #page.drawers .main-inner,',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner,',
        'html.' + HTML_CLASS + ' #page.drawers .main-inner{',
        'max-width:min(92rem,calc(100vw - 2.5rem))!important;width:100%!important;',
        'margin-left:auto!important;margin-right:auto!important}',
        'body.' + HTML_CLASS + '.limitedwidth .header-maxwidth,',
        'html.' + HTML_CLASS + ' body.limitedwidth .header-maxwidth,',
        'body.' + HTML_CLASS + ' .header-maxwidth,',
        'html.' + HTML_CLASS + ' .header-maxwidth{',
        'max-width:min(92rem,calc(100vw - 2.5rem))!important;',
        'padding-left:0!important;padding-right:0!important}',
        'body.' + HTML_CLASS + '.limitedwidth.uses-drawers .sticky-footer-content,',
        'html.' + HTML_CLASS + ' body.limitedwidth.uses-drawers .sticky-footer-content{',
        'max-width:min(92rem,calc(100vw - 2.5rem))!important}',
        'html.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + ',',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + ',',
        'html.' + HTML_CLASS + ' #page.drawers .theme-block-region-header-wrapper' + OUTSIDE + ',',
        'body.' + HTML_CLASS + ' #page.drawers .theme-block-region-header-wrapper' + OUTSIDE + '{',
        'max-width:min(92rem,calc(100vw - 2.5rem))!important;width:100%!important;',
        'margin-left:auto!important;margin-right:auto!important}',
        'html.' + HTML_CLASS + ' body.limitedwidth #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'body.' + HTML_CLASS + '.limitedwidth #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'html.' + HTML_CLASS + ' body #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner{',
        'max-width:none!important;margin-left:0!important;margin-right:0!important}',
        '@media (min-width:992px){',
        'html.' + HTML_CLASS + ' body.limitedwidth #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'body.' + HTML_CLASS + '.limitedwidth #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'html.' + HTML_CLASS + ' body #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner,',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>.main-inner{',
        'flex:1 1 auto!important;min-width:0!important;width:auto!important}',
        'html.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>#theme-block-region-outside-right,',
        'html.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>#theme-block-region-outside-left,',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>#theme-block-region-outside-right,',
        'body.' + HTML_CLASS + ' #page.drawers .main-inner-wrapper' + OUTSIDE + '>#theme-block-region-outside-left{',
        'flex:0 0 auto}}',
        'html.' + HTML_CLASS + ' #page.drawers #region-main,',
        'body.' + HTML_CLASS + ' #page.drawers #region-main{max-width:none!important}',
        'html.' + HTML_CLASS + ' .local-aim-work__toggle,',
        'body.' + HTML_CLASS + ' .local-aim-work__toggle,',
        'html.' + HTML_CLASS + ' .local-aim-tutor__toggle,',
        'body.' + HTML_CLASS + ' .local-aim-tutor__toggle,',
        'html.' + HTML_CLASS + ' .local-aim-studio__toggle,',
        'body.' + HTML_CLASS + ' .local-aim-studio__toggle{display:none!important}',
        'html.' + HTML_CLASS + ' .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' .local-aim-work--drawer-mode .local-aim-work__drawer--open,',
        'body.' + HTML_CLASS + ' .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-work--drawer-mode .local-aim-work__drawer--open{',
        'right:calc(-1 * var(--aimw-drawer-width, 400px) - 10px)!important;',
        'visibility:hidden!important;pointer-events:none!important}',
        'html.' + HTML_CLASS + ' .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open,',
        'body.' + HTML_CLASS + ' .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open{',
        'right:calc(-1 * var(--aimt-drawer-width, 400px) - 10px)!important;',
        'visibility:hidden!important;pointer-events:none!important}',
        'html.' + HTML_CLASS + ' .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' .local-aim-studio--drawer-mode .local-aim-studio__drawer--open,',
        'body.' + HTML_CLASS + ' .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-studio--drawer-mode .local-aim-studio__drawer--open{',
        'right:calc(-1 * var(--aims-drawer-width, 400px) - 10px)!important;',
        'visibility:hidden!important;pointer-events:none!important}',
        '@media (min-width:992px){',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-work--drawer-mode .local-aim-work__drawer--open,',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-work--drawer-mode .local-aim-work__drawer--open,',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-work--drawer-mode .local-aim-work__drawer--open,',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-work--drawer-mode .local-aim-work__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-work--drawer-mode .local-aim-work__drawer--open,',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open,',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open,',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open,',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-tutor--drawer-mode .local-aim-tutor__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-tutor--drawer-mode .local-aim-tutor__drawer--open,',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.limitedwidth .local-aim-studio--drawer-mode .local-aim-studio__drawer--open,',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' body.pagelayout-standard .local-aim-studio--drawer-mode .local-aim-studio__drawer--open,',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.limitedwidth .local-aim-studio--drawer-mode .local-aim-studio__drawer--open,',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-studio--drawer-mode .local-aim-studio__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + '.pagelayout-standard .local-aim-studio--drawer-mode .local-aim-studio__drawer--open{',
        'right:auto!important;clip-path:inset(0 100% 0 0)!important;',
        'visibility:hidden!important;pointer-events:none!important}}',
        'html.' + HTML_CLASS + ' .local-aim-work:not(.local-aim-work--drawer-mode) .local-aim-work__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-work:not(.local-aim-work--drawer-mode) .local-aim-work__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' .local-aim-tutor:not(.local-aim-tutor--drawer-mode) .local-aim-tutor__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-tutor:not(.local-aim-tutor--drawer-mode) .local-aim-tutor__drawer[aria-hidden="false"],',
        'html.' + HTML_CLASS + ' .local-aim-studio:not(.local-aim-studio--drawer-mode) .local-aim-studio__drawer[aria-hidden="false"],',
        'body.' + HTML_CLASS + ' .local-aim-studio:not(.local-aim-studio--drawer-mode) .local-aim-studio__drawer[aria-hidden="false"]{',
        'opacity:0!important;pointer-events:none!important}',
        'html.' + HTML_CLASS + ' .aimw-drawer-backdrop.is-visible,',
        'body.' + HTML_CLASS + ' .aimw-drawer-backdrop.is-visible,',
        'html.' + HTML_CLASS + ' .aimt-drawer-backdrop.is-visible,',
        'body.' + HTML_CLASS + ' .aimt-drawer-backdrop.is-visible,',
        'html.' + HTML_CLASS + ' .aims-drawer-backdrop.is-visible,',
        'body.' + HTML_CLASS + ' .aims-drawer-backdrop.is-visible{',
        'opacity:0!important;visibility:hidden!important;pointer-events:none!important}',
        'html.' + HTML_CLASS + ' #page.drawers.aimw-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'html.' + HTML_CLASS + ' #page.drawers.aimw-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper,',
        'html.' + HTML_CLASS + ' #page.drawers.aimt-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'html.' + HTML_CLASS + ' #page.drawers.aimt-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper,',
        'html.' + HTML_CLASS + ' #page.drawers.aims-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'html.' + HTML_CLASS + ' #page.drawers.aims-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aimw-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aimw-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aimt-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aimt-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aims-drawer-push .stickyfooter .sticky-footer-content-wrapper,',
        'body.' + HTML_CLASS + ' #page.drawers.aims-drawer-push .stickyfooter .sticky-footer-supplementary-wrapper{',
        'margin-right:0!important}'
    ].join('');

    function syncFocusLayoutStyles(enabled) {
        var style = document.getElementById(STYLE_ID);
        if (enabled) {
            if (!style) {
                style = document.createElement('style');
                style.id = STYLE_ID;
                style.textContent = CSS;
                document.head.appendChild(style);
            }
            return;
        }
        if (style) {
            style.remove();
        }
    }

    function isFocusModeActive() {
        return document.documentElement.classList.contains(HTML_CLASS)
            || (document.body && document.body.classList.contains(HTML_CLASS));
    }

    global.themeEveronSyncFocusLayoutStyles = syncFocusLayoutStyles;

    if (isFocusModeActive()) {
        syncFocusLayoutStyles(true);
    }
})(typeof window !== 'undefined' ? window : this);
