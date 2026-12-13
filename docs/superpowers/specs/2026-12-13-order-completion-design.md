# Order completion design

## Intent

Let cashiers and owners track whether each order is finished, so staff can tell at a glance which orders still need attention.

## Goals and non-goals

- Add only two states: not done (the default) and done.
- Allow authenticated cashiers and owners to change the state.
- Show the state in the order list and on the order details page.
- Keep order editing and deletion owner-only; do not add intermediate states or workflow automation.

## Approaches

- **Boolean completion flag (chosen):** a `completed` field and a clear toggle on order details. This directly models the two requested states with minimal complexity.
- **Expandable status field:** a status value and dropdown could accommodate future stages such as “preparing,” but adds complexity that is not needed for the current two-state workflow.

## Implementation choices

- Add a database column defaulting to not done.
- Add a dedicated authenticated update action so completion can be changed by both roles without broadening owner-only order edits.
- Provide a Done / Mark not done control on order details, and display a status label in the order list.
- Cover default state, updates by both roles, and the visible status with feature tests.

## Constraints

Follow the existing Laravel routes, controllers, Blade views, and Pest feature-test patterns. No new dependencies.
