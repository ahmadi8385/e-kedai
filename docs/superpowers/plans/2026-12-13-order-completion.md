# Order Completion Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Let cashiers and owners mark orders done or not done and see the state on order pages.

**Architecture:** Add a `completed` boolean to orders, defaulting to false, and a dedicated authenticated update route that is not restricted by the owner-only shop-management gate. Show the state and a toggle form on order details, and the state in each order-list row.

**Tech Stack:** PHP, Laravel, Blade, Pest feature tests.

**Spec:** `docs/superpowers/specs/2026-12-13-order-completion-design.md`

## Global Constraints

- Add only two states: not done (the default) and done.
- Allow authenticated cashiers and owners to change the state.
- Show the state in the order list and on the order details page.
- Keep order editing and deletion owner-only; do not add intermediate states or workflow automation.
- Follow the existing Laravel routes, controllers, Blade views, and Pest feature-test patterns. No new dependencies.

## Review Focus

- Orders must be not done when created; assert the stored default in the order-creation feature test.
- Only boolean completion values should be accepted; reject invalid input in the update endpoint feature test.
- Guests must not change completion; assert the authenticated route redirects guests to login.
- Cashiers and owners must both be able to set either value; exercise both roles and both states in the endpoint feature test.
- Missing order IDs must not create or alter records; assert the update endpoint returns 404 for a nonexistent order.

---

### Task 1: Persist and update completion

**Files:**
- Create: `database/migrations/2026_12_13_223203_add_completed_to_orders_table.php`
- Modify: `app/Models/Order.php`
- Modify: `app/Http/Controllers/OrderController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/OrdersTest.php`

**Interfaces:**
- Produces: `PATCH /orders/{order}/completion`, named `orders.completion.update`, handled by `OrderController::updateCompletion(Request $request, Order $order): RedirectResponse`. It accepts a required boolean `completed` value and redirects back to the order details page.

- [x] **Step 1: Write the failing feature tests**

  Assert newly created orders store `completed = false`; assert authenticated cashiers and owners can set `completed` to true and back to false; assert invalid values are rejected; assert guests are redirected to login; assert a nonexistent order returns 404.

- [x] **Step 2: Run the focused tests and verify they fail for the missing feature**

  Run: `php artisan test tests/Feature/OrdersTest.php`
  Expected: the new completion assertions fail because the column and update route do not exist yet.

- [x] **Step 3: Implement persistence and the dedicated update action**

  Add a boolean `completed` column with a false default; include it in the model's fillable fields and boolean casts; register the named PATCH route inside the authenticated route group but outside the `can:manage-shop` group; add `updateCompletion` with boolean validation and a redirect with a status message.

- [x] **Step 4: Run the focused tests and verify they pass**

  Run: `php artisan test tests/Feature/OrdersTest.php`
  Expected: all tests in `OrdersTest.php` pass, including the new default, authorization, validation, and 404 cases.

### Task 2: Show status and toggle on order pages

**Files:**
- Modify: `resources/views/orders/index.blade.php`
- Modify: `resources/views/orders/show.blade.php`
- Test: `tests/Feature/OrdersTest.php`

**Interfaces:**
- Consumes: `Order::$completed` and the `orders.completion.update` route from Task 1.

- [x] **Step 1: Write the failing view feature test**

  For both a cashier and an owner, assert the order list and details show the correct Done / Not done state, and order details render a POST form with method override PATCH and a `completed` value that switches the order's current state.

- [x] **Step 2: Run the focused test and verify it fails because the status UI is absent**

  Run: `php artisan test tests/Feature/OrdersTest.php`
  Expected: the new view assertions fail because completion state and controls are not yet rendered.

- [x] **Step 3: Render the status and completion form**

  Add a visible state label to each order-list row. On order details, render the state and a form for authenticated users that submits the opposite `completed` value to `orders.completion.update`; label the action Done when incomplete and Mark not done when complete.

- [x] **Step 4: Run the focused tests and verify they pass**

  Run: `php artisan test tests/Feature/OrdersTest.php`
  Expected: the order status and action are present for both roles and reflect the persisted value.

- [x] **Step 5: Run the complete test suite**

  Run: `php artisan test`
  Expected: all project tests pass.
