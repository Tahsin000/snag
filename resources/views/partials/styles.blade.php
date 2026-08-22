@once
<style id="snag-styles">
/* snag widget styles - every selector is namespaced with `snag-`
   so nothing here can affect the host application's UI. */
.snag-root{all:initial;
--snag-color-bg:#fff;--snag-color-fg:#1a1d21;--snag-color-muted:#5b6472;
--snag-color-border:#e5e7eb;--snag-color-surface:#f7f8fa;
--snag-color-accent:#1d4ed8;--snag-color-accent-fg:#fff;--snag-color-accent-weak:#e8efff;
--snag-color-danger:#b91c1c;--snag-color-success:#15803d;--snag-color-success-weak:#e9f7ee;
--snag-color-scrim:rgba(9,12,16,.45);
--snag-radius:10px;--snag-radius-sm:6px;
--snag-space-1:4px;--snag-space-2:8px;--snag-space-3:12px;--snag-space-4:16px;--snag-space-5:20px;
--snag-font:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
--snag-text-sm:13px;--snag-text-base:14px;--snag-text-lg:16px;
--snag-shadow:0 10px 30px rgba(0,0,0,.15);--snag-z:2147483000;
font-family:var(--snag-font);font-size:var(--snag-text-base);line-height:1.45;
color:var(--snag-color-fg);-webkit-font-smoothing:antialiased;
/* The root spans the full viewport height at one edge and is click-through,
   so the launcher can sit flush against the edge and stay vertically placed
   WITHOUT a transform: a transformed ancestor would become the containing
   block for the fixed-position panel and collapse it to this element's box. */
display:flex;flex-direction:column;position:fixed;top:0;bottom:0;
z-index:var(--snag-z);pointer-events:none}
.snag-root>*{pointer-events:auto}
.snag-root--mr{right:0;justify-content:center;align-items:flex-end}
.snag-root--ml{left:0;justify-content:center;align-items:flex-start}
.snag-root--br{right:0;justify-content:flex-end;align-items:flex-end;
padding-bottom:calc(24px + env(safe-area-inset-bottom))}
.snag-root--bl{left:0;justify-content:flex-end;align-items:flex-start;
padding-bottom:calc(24px + env(safe-area-inset-bottom))}
.snag-root--theme-dark{--snag-color-bg:#15181d;--snag-color-fg:#eef1f5;--snag-color-muted:#9aa4b2;
--snag-color-border:#2b3038;--snag-color-surface:#1d2128;--snag-color-accent:#5b8cff;
--snag-color-accent-fg:#0b0d10;--snag-color-accent-weak:#1f2a44;--snag-color-danger:#fca5a5;
--snag-color-success:#86efac;--snag-color-success-weak:#16281d;
--snag-color-scrim:rgba(0,0,0,.6);--snag-shadow:0 10px 30px rgba(0,0,0,.5)}
@media (prefers-color-scheme:dark){.snag-root--theme-auto{--snag-color-bg:#15181d;--snag-color-fg:#eef1f5;
--snag-color-muted:#9aa4b2;--snag-color-border:#2b3038;--snag-color-surface:#1d2128;
--snag-color-accent:#5b8cff;--snag-color-accent-fg:#0b0d10;--snag-color-accent-weak:#1f2a44;
--snag-color-danger:#fca5a5;--snag-color-success:#86efac;--snag-color-success-weak:#16281d;
--snag-color-scrim:rgba(0,0,0,.6);--snag-shadow:0 10px 30px rgba(0,0,0,.5)}}
.snag-root *,.snag-root *::before,.snag-root *::after{box-sizing:border-box}

/* ------------------------------------------------------------------ launcher
   A tab flush against the viewport edge, with the label set vertically. It
   owns only its own edge, so it cannot collide with a chat bubble parked in
   the bottom corner. */
.snag-launcher{display:flex;flex-direction:column;align-items:center;justify-content:center;
gap:var(--snag-space-2);padding:var(--snag-space-4) 7px;margin:0;border:0;
background:var(--snag-color-accent);color:var(--snag-color-accent-fg);
font-family:inherit;font-size:var(--snag-text-sm);font-weight:600;letter-spacing:.02em;
cursor:pointer;box-shadow:var(--snag-shadow);
transition:filter .15s ease,opacity .15s ease}
.snag-root--mr .snag-launcher,.snag-root--br .snag-launcher{border-radius:var(--snag-radius) 0 0 var(--snag-radius)}
.snag-root--ml .snag-launcher,.snag-root--bl .snag-launcher{border-radius:0 var(--snag-radius) var(--snag-radius) 0}
.snag-launcher:hover{filter:brightness(1.08)}
.snag-launcher__icon{display:block;width:16px;height:16px;flex:0 0 auto}
.snag-launcher__label{writing-mode:vertical-rl;line-height:1;white-space:nowrap}
/* Out of the way while the panel or the region picker is on screen. */
.snag-root.snag-is-open .snag-launcher,.snag-root.snag-is-capturing .snag-launcher{opacity:0;pointer-events:none}

/* -------------------------------------------------------------------- panel
   A drawer pinned to the same edge as the launcher: full viewport height, so
   it is anchored at every window size and can never drift out of view. */
.snag-modal{position:fixed;inset:0;display:none}
.snag-modal.snag-is-open{display:block}
.snag-modal__backdrop{position:absolute;inset:0;background:var(--snag-color-scrim)}
.snag-modal__panel{position:absolute;top:0;bottom:0;right:0;
display:flex;flex-direction:column;width:min(420px,100vw);
background:var(--snag-color-bg);border-left:1px solid var(--snag-color-border);
box-shadow:var(--snag-shadow);animation:snag-slide-from-right .18s ease-out}
.snag-root--ml .snag-modal__panel,.snag-root--bl .snag-modal__panel{right:auto;left:0;
border-left:0;border-right:1px solid var(--snag-color-border);
animation-name:snag-slide-from-left}
@keyframes snag-slide-from-right{from{transform:translateX(100%)}to{transform:translateX(0)}}
@keyframes snag-slide-from-left{from{transform:translateX(-100%)}to{transform:translateX(0)}}
.snag-modal__header{flex:0 0 auto;display:flex;align-items:center;justify-content:space-between;
gap:var(--snag-space-3);padding:var(--snag-space-4) var(--snag-space-5);
border-bottom:1px solid var(--snag-color-border)}
.snag-modal__title{margin:0;font-size:var(--snag-text-lg);font-weight:600;color:var(--snag-color-fg)}
.snag-modal__body{flex:1 1 auto;overflow-y:auto;-webkit-overflow-scrolling:touch;
display:flex;flex-direction:column;gap:var(--snag-space-4);
padding:var(--snag-space-5);padding-bottom:calc(var(--snag-space-5) + env(safe-area-inset-bottom))}
.snag-modal__close{display:flex;align-items:center;justify-content:center;flex:0 0 auto;
width:36px;height:36px;margin:0;padding:0;border:0;border-radius:var(--snag-radius-sm);
background:transparent;color:var(--snag-color-muted);cursor:pointer}
.snag-modal__close:hover{background:var(--snag-color-surface);color:var(--snag-color-fg)}

.snag-form{display:flex;flex-direction:column;gap:var(--snag-space-4);margin:0}
.snag-fieldset{margin:0;padding:0;border:0}
.snag-legend{display:block;padding:0;margin:0 0 var(--snag-space-2);
font-size:var(--snag-text-sm);font-weight:600;color:var(--snag-color-fg)}
.snag-options{display:flex;flex-direction:column;gap:var(--snag-space-1)}
.snag-option{display:flex;align-items:center;gap:var(--snag-space-3);
min-height:44px;padding:0 var(--snag-space-3);border:1px solid var(--snag-color-border);
border-radius:var(--snag-radius-sm);background:var(--snag-color-bg);
font-size:var(--snag-text-base);color:var(--snag-color-fg);cursor:pointer}
.snag-option:hover{background:var(--snag-color-surface)}
.snag-option--selected{border-color:var(--snag-color-accent);background:var(--snag-color-accent-weak)}
.snag-option__input{width:16px;height:16px;margin:0;flex:0 0 auto;accent-color:var(--snag-color-accent)}

.snag-field{display:flex;flex-direction:column;gap:var(--snag-space-2)}
.snag-field__label{font-size:var(--snag-text-sm);font-weight:600;color:var(--snag-color-fg)}
.snag-field__hint{font-size:var(--snag-text-sm);color:var(--snag-color-muted)}
.snag-field__error{display:none;font-size:var(--snag-text-sm);color:var(--snag-color-danger)}
.snag-field__error.snag-is-visible{display:block}
.snag-textarea{width:100%;min-height:110px;padding:var(--snag-space-3);resize:vertical;
font-family:inherit;font-size:var(--snag-text-base);line-height:1.45;
color:var(--snag-color-fg);background:var(--snag-color-bg);
border:1px solid var(--snag-color-border);border-radius:var(--snag-radius-sm)}
.snag-textarea::placeholder{color:var(--snag-color-muted)}
.snag-file{width:100%;padding:var(--snag-space-2);font-family:inherit;font-size:var(--snag-text-sm);
color:var(--snag-color-fg);background:var(--snag-color-bg);
border:1px dashed var(--snag-color-border);border-radius:var(--snag-radius-sm)}
.snag-counter{align-self:flex-end;font-size:var(--snag-text-sm);color:var(--snag-color-muted)}

/* ------------------------------------------------------------------- capture */
.snag-capture{display:flex;flex-direction:column;gap:var(--snag-space-2)}
.snag-capture__start{display:inline-flex;align-items:center;justify-content:center;
gap:var(--snag-space-2);width:100%;min-height:44px;padding:0 var(--snag-space-3);
border:1px dashed var(--snag-color-border);border-radius:var(--snag-radius-sm);
background:var(--snag-color-surface);color:var(--snag-color-fg);
font-family:inherit;font-size:var(--snag-text-base);font-weight:600;line-height:1;
cursor:pointer;transition:border-color .15s ease,color .15s ease}
.snag-capture__start:hover:not([disabled]){border-color:var(--snag-color-accent);color:var(--snag-color-accent)}
.snag-capture__start[disabled]{opacity:.6;cursor:progress}
.snag-capture__result{display:flex;align-items:center;gap:var(--snag-space-3);
padding:var(--snag-space-2);border:1px solid var(--snag-color-border);
border-radius:var(--snag-radius-sm);background:var(--snag-color-surface)}
.snag-capture__preview{width:72px;height:52px;flex:0 0 auto;object-fit:cover;
background:var(--snag-color-bg);border:1px solid var(--snag-color-border);
border-radius:var(--snag-radius-sm)}
.snag-capture__actions{display:flex;flex-wrap:wrap;gap:var(--snag-space-3)}
.snag-linkbutton{padding:0;border:0;background:none;color:var(--snag-color-accent);
font-family:inherit;font-size:var(--snag-text-sm);font-weight:600;
text-decoration:underline;text-underline-offset:2px;cursor:pointer}
.snag-linkbutton:hover{opacity:.8}

/* --------------------------------------------------------------- region picker
   Covers the viewport, dims it, and lets the user drag a rectangle. The dim
   outside the selection is the selection's own huge spread shadow, so the
   chosen region stays perfectly readable while dragging. */
.snag-crop{position:fixed;inset:0;cursor:crosshair;background:var(--snag-color-scrim);
touch-action:none;user-select:none;-webkit-user-select:none}
.snag-crop--active{background:transparent}
.snag-crop__selection{position:absolute;border:2px solid var(--snag-color-accent);
border-radius:2px;background:transparent;pointer-events:none;
box-shadow:0 0 0 9999px var(--snag-color-scrim)}
.snag-crop__hint{position:absolute;left:50%;top:24px;margin:0;
max-width:calc(100vw - 32px);padding:10px var(--snag-space-4);
transform:translateX(-50%);border-radius:999px;
background:#0f1216;color:#fff;font-size:var(--snag-text-sm);font-weight:600;
text-align:center;pointer-events:none;box-shadow:0 6px 20px rgba(0,0,0,.35)}
.snag-crop--active .snag-crop__hint{opacity:0}

.snag-actions{display:flex;justify-content:flex-end;gap:var(--snag-space-2)}
.snag-button{display:inline-flex;align-items:center;justify-content:center;
min-height:44px;padding:0 var(--snag-space-4);border:1px solid transparent;
border-radius:var(--snag-radius-sm);font-family:inherit;font-size:var(--snag-text-base);
font-weight:600;line-height:1;cursor:pointer;transition:opacity .15s ease}
.snag-button[disabled]{opacity:.6;cursor:progress}
.snag-button--primary{background:var(--snag-color-accent);color:var(--snag-color-accent-fg)}
.snag-button--primary:hover:not([disabled]){opacity:.92}
.snag-button--ghost{background:transparent;color:var(--snag-color-fg);border-color:var(--snag-color-border)}
.snag-button--ghost:hover{background:var(--snag-color-surface)}

.snag-alert{display:none;padding:var(--snag-space-3);border-radius:var(--snag-radius-sm);font-size:var(--snag-text-base)}
.snag-alert.snag-is-visible{display:block}
.snag-alert--success{background:var(--snag-color-success-weak);color:var(--snag-color-success);
border:1px solid var(--snag-color-success)}
.snag-alert--error{background:transparent;color:var(--snag-color-danger);border:1px solid var(--snag-color-danger)}

.snag-root :focus-visible{outline:2px solid var(--snag-color-accent);outline-offset:2px}
.snag-sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;
overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.snag-is-hidden{display:none}

/* ------------------------------------------------------------------- mobile
   Below this width a side drawer would leave no usable page behind it, so the
   panel becomes a bottom sheet that can never exceed the viewport. */
@media (max-width:560px){
.snag-modal__panel,.snag-root--ml .snag-modal__panel,.snag-root--bl .snag-modal__panel{
top:auto;right:0;left:0;bottom:0;width:100%;max-height:88vh;
border:0;border-top:1px solid var(--snag-color-border);
border-radius:var(--snag-radius) var(--snag-radius) 0 0;
animation-name:snag-slide-from-bottom}
@keyframes snag-slide-from-bottom{from{transform:translateY(100%)}to{transform:translateY(0)}}
.snag-launcher{padding:var(--snag-space-3) 6px;font-size:12px}
.snag-launcher__icon{width:14px;height:14px}
.snag-crop__hint{top:16px;font-size:12px;padding:8px var(--snag-space-3)}
}
@media (prefers-reduced-motion:reduce){
.snag-root,.snag-root *{transition:none;animation:none}
}
</style>
@endonce
