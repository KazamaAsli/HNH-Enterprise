# Persistent Category Navigation for POS and QR Self-Order

Date: 2026-07-29  
Status: Approved design  
Applies to: Main POS and QR self-order catalogue

## Problem

The POS catalogue already renders a category trigger and category lists from
`$menu_categories`, but the responsive rules hide both available category
navigation surfaces at widths of 700px and below. This is especially disruptive
for QR self-order because that flow opens the product pane automatically on a
phone, yet customers cannot open the category list.

The same `application/views/sale/POS/main_screen.php` view serves the main POS
and QR self-order experiences. The solution therefore needs to be a shared
catalogue-navigation pattern, not a self-order-only exception.

## Goals

- Keep a clearly labelled **Category** button available at every supported
  viewport size.
- Apply the same interaction to the main POS and QR self-order modes.
- On mobile, keep Category reachable while the user is viewing Products, Cart,
  or My Orders.
- If Category is pressed outside the product pane, switch to Products first and
  immediately open the category list.
- Preserve the existing category filtering behavior and the **All** option.
- Make the control touch-friendly, keyboard-accessible, and visually consistent
  with the current POS redesign tokens.

## Non-goals

- Redesigning product cards, cart rows, checkout, or order-history contents.
- Changing category data, sorting, permissions, or controller/model queries.
- Introducing a new frontend framework or replacing the existing
  PHP/jQuery/CSS implementation.
- Changing the desktop POS column architecture.

## Chosen Interaction

Use one persistent Category action with a responsive presentation:

- Mobile: a global Category button in the mobile navigation opens a bottom
  sheet.
- Tablet and compact desktop: the Category button beside search opens the
  existing category list as a dropdown/popover.
- Wide desktop: keep both the Category button and the existing category rail.
  The rail supports fast repeated selection while the button satisfies
  consistency and discoverability.

The existing category data and filtering handlers remain the single source of
truth. Responsive surfaces may expose more than one trigger, but they control
the same category state.

## Layout by Breakpoint

### Mobile: up to 700px

- Add a labelled **Category** button to `.for-mobile-mode` beside the existing
  Products and Cart controls.
- The button remains visible while either `.main_middle` or `.main_right` is the
  active pane.
- My Orders uses a blocking modal, so its modal header also includes the same
  Category action. Pressing it closes My Orders before continuing the normal
  Products-and-category sequence.
- Pressing Category performs this sequence:
  1. Activate the product pane using the same state transition as Products.
  2. Open the category surface as a bottom sheet.
  3. Move focus to the sheet heading or first category option.
- The sheet uses the existing category options, including **All**, with a
  backdrop and a visible close action.
- Selecting a category filters products, updates the active category, closes
  the sheet, and returns focus to the Category trigger.
- The sheet must fit the viewport, respect safe-area spacing, and scroll
  internally when the category count is long.

### Tablet and compact desktop: 701px to 1299px

- Keep the Category button beside the search field.
- Open the category list as an anchored dropdown/popover.
- Close it after a category is selected, on outside click, or on Escape.
- Do not display the wide category rail.

### Wide desktop: 1300px and above

- Keep the Category button beside search instead of hiding it.
- Preserve the existing category rail in the product catalogue.
- Both the button list and rail show the same active category.
- Selecting from either surface updates the product list and the active state
  in both surfaces.

## Visual Design

- Reuse the existing POS design tokens for color, borders, radius, shadows, and
  focus styling.
- Use an icon plus the localized `category` label; do not use an icon-only
  control.
- Minimum interactive size is 44 by 44 pixels with at least 8 pixels between
  adjacent touch targets.
- Use a strong selected state for the active category through text color,
  background, and border—not color alone.
- The Category trigger reflects its open state by rotating or changing the
  chevron and exposes `aria-expanded`.
- Motion is limited to a short sheet/popover transition and is disabled when
  `prefers-reduced-motion` is active.

## Component and State Model

The shared category-navigation behavior has three pieces:

1. **Triggers**
   - Product-toolbar trigger for tablet and desktop.
   - Persistent mobile-navigation trigger for mobile.
2. **Category surface**
   - Existing server-rendered category options.
   - Presented as a bottom sheet on mobile and dropdown/popover on larger
     compact screens.
3. **Active category state**
   - `all` or a category ID.
   - Mirrored across the category rail and responsive category surface.

Required UI state:

- Active pane: `products`, `cart`, or another existing mobile pane.
- Category surface: `open` or `closed`.
- Active category: `all` or category ID.
- Last trigger: element that opened the category surface, used for focus
  restoration.

The current `.category_button` and `.button_category_show_all1` filtering
events remain authoritative. New logic should orchestrate pane switching,
open/close state, accessibility attributes, and synchronized active styling
without duplicating product-filter code.

## Accessibility and Interaction

- Every trigger is a native `button` with an accessible localized name.
- Use `aria-controls` and `aria-expanded` on category triggers.
- The mobile sheet exposes a dialog label, moves focus on open, contains focus
  while modal, closes on Escape/backdrop, and restores focus on close.
- The tablet/desktop popover supports keyboard activation, Escape, outside
  click, and logical tab order.
- Category options expose the selected item with `aria-current="true"` or an
  equivalent selected-state attribute.
- Focus indicators remain visible and meet the existing theme contrast.
- Touch interaction uses `touch-action: manipulation`.

## Empty and Edge States

- If no categories exist, keep the Category button visible but disabled and
  provide a non-interactive empty message in the surface.
- Long category names wrap to two lines without shrinking the touch target.
- A long list scrolls inside its panel rather than expanding beyond the
  viewport.
- Repeated presses do not queue animations or leave the cart and product panes
  simultaneously visible.
- Resizing or rotating the device closes any stale category surface and
  recalculates its presentation.

## Files Expected to Change

- `application/views/sale/POS/main_screen.php`
  - Add the persistent mobile trigger, My Orders modal trigger, and
    accessibility attributes.
  - Reuse the existing localized labels and category markup.
- `assets/POS/css/pos-redesign.css`
  - Keep the trigger visible at every breakpoint.
  - Add bottom-sheet, backdrop, responsive popover, touch-target, active, and
    reduced-motion styles.
- `assets/POS/js/pos-redesign.js`
  - Coordinate pane switching, category open/close behavior, focus, active
    state synchronization, and resize cleanup.
- Tests
  - Add focused static/behavior checks using the repository's existing test
    conventions.

The legacy category filter in
`frequent_changing/js/pos_script_v7.3.js` should only be changed if tests prove
that a small compatibility hook is required.

## Acceptance Criteria

1. Category is visibly reachable at 360, 390, 768, 1024, and 1366 pixel widths.
2. Both normal POS and QR self-order modes use the same category behavior.
3. On mobile Cart or My Orders, pressing Category opens Products and then the
   category bottom sheet.
4. Selecting a category filters the visible products and marks that category
   active.
5. Selecting All restores the complete product list.
6. On wide desktop, the Category button and category rail remain visible and
   synchronized.
7. Escape, backdrop, outside click, and focus restoration work for the
   appropriate presentation.
8. Product search, cart switching, My Orders, and existing category filtering
   continue to work.
9. No horizontal page overflow or category panel clipping appears at the
   target widths.
10. Relevant automated tests and syntax checks pass.

## Verification Plan

- Run focused automated tests for markup hooks, breakpoint rules, and category
  orchestration.
- Run PHP syntax validation for the modified view.
- Run JavaScript syntax validation for the modified script.
- Exercise normal POS and QR self-order at all target widths.
- Verify Products, Cart, My Orders, search, All, individual categories, Escape,
  backdrop, keyboard focus, resize, and orientation changes.
- Run `graphify update .` after implementation so the project graph reflects
  the final code.
