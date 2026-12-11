# Early-Stage Registration and Test-Account Cleanup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Turn test-account mechanics into official account registration, let applicants choose owner or cashier access, and show an early-stage caution at the top of account pages.

**Architecture:** Keep the existing setup-code path for creating the first owner. When an active owner exists, registration creates a pending account with the applicant's selected role, and only an owner can approve the account through the existing account-request screen. Remove the local-only test-account console command and its test.

**Tech Stack:** Laravel 12, PHP 8.5, Pest, Blade, Tailwind CSS

**Spec:** User request in the 2026-12-11 conversation

## Global Constraints

- Owner accounts must not become active through self-registration.
- A requested owner role requires approval by an active owner.
- The first owner requires a valid, unexpired one-time setup code.
- The early-stage caution must appear at the top of both login and registration pages.
- Existing cashier-only staff management and authorization behavior remains unchanged.

## Review Focus

- Pending account with requested owner role must not sign in until approved, owned by `RegistrationTest`.
- Pending account with requested cashier role must remain cashier, owned by `RegistrationTest`.
- Invalid setup code or expired setup code must never create an owner, owned by `RegistrationTest`.
- Login page must expose account creation and the early-stage caution, owned by `RegistrationTest`.
- Production must not expose or execute the test-account command, owned by removal and route/artisan verification.

---

### Task 1: Update registration behavior and remove test-account command

**Files:**
- Modify: `app/Http/Controllers/Auth/RegisteredUserController.php`
- Modify: `resources/views/auth/register.blade.php`
- Modify: `resources/views/auth/login.blade.php`
- Delete: `app/Console/Commands/CreateTestAccounts.php`
- Delete: `tests/Feature/TestAccountsCommandTest.php`
- Test: `tests/Feature/Auth/RegistrationTest.php`

**Interfaces:**
- Consumes: `role` form value (`owner` or `cashier`) when an active owner already exists.
- Produces: Pending `User` with `role` matching the selected role; owner/cashier selection is not self-activating.
- Preserves: Existing setup-code fields and behavior for the first owner.

- [ ] **Step 1: Replace tests that assume later registrations are always cashier-only**

In `tests/Feature/Auth/RegistrationTest.php`, update the later-registration test to submit `role=owner` and assert the created account has `status=pending`, `role=owner`, and remains signed out.

Add assertions that the login page contains the early-stage caution and the account creation link.

Add assertions that the registration page contains owner and cashier role choices when an active owner exists.

- [ ] **Step 2: Run the registration feature test and confirm the new expectations fail**

Run: `php artisan test --compact tests/Feature/Auth/RegistrationTest.php`

Expected: FAIL for missing role selection/caution behavior and owner role submission.

- [ ] **Step 3: Add role handling to `RegisteredUserController::store`**

Validate `role` as `in:owner,cashier` only on the registration path after an active owner exists.

Inside the active-owner branch, map `role=owner` to `UserRole::Owner` and `role=cashier` to `UserRole::Cashier`; set `status=pending`.

Preserve the first-owner branch exactly: no role selection can bypass the setup code.

- [ ] **Step 4: Update the registration view**

When an active owner exists, show a two-option role field labelled `Account type` with `Owner` and `Cashier`.

Default the selection to `Cashier`. Preserve selected values after validation errors.

Keep the setup-code field only when no active owner exists.

- [ ] **Step 5: Add the early-stage caution to both account pages**

Place a prominent notice above the login form content at the top of `resources/views/auth/login.blade.php`.

Place the same prominent notice at the top of `resources/views/auth/register.blade.php`.

Use copy: `Early-stage notice: This app is still in development. Data and accounts may be reset or changed.`

- [ ] **Step 6: Remove test-only account creation**

Delete `app/Console/Commands/CreateTestAccounts.php`.

Delete `tests/Feature/TestAccountsCommandTest.php`.

Do not remove the production owner setup or staff approval features.

- [ ] **Step 7: Run focused feature tests**

Run: `php artisan test --compact tests/Feature/Auth/RegistrationTest.php tests/Feature/Owner/AccountRequestManagementTest.php tests/Feature/Owner/StaffManagementTest.php`

Expected: PASS, with registration role selection and owner approval behavior consistent.
