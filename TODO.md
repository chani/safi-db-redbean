# safi-db-redbean — TODO

## Core Refactorings

- [ ] Move `AbstractModel` from `safi-auth` into `safi-db-redbean`.
- [ ] Add mass-assignment guard (`$fillable` / `$guarded`) to `AbstractModel`.
- [ ] Add `HasAuditTrail` trait for logging model mutations (`insert`, `update`, `delete`) to `audit_logs` table.
- [ ] Refactor `AbstractModel` and entities to PHP 8.5 Property Hooks.

## Telemetry & Query Tracking

- [ ] Implement `DatabaseStatProviderInterface`.
- [ ] Implement development query collector (execution count and latency per request).

## APM & SQL Query Telemetry

- [ ] Capture executed SQL queries with exact duration, trace, and bound parameters.
- [ ] Implement automated `EXPLAIN` execution and logging for queries exceeding threshold limits (e.g., > 50ms).
- [ ] Measure hydration memory usage delta before and after dispensing/loading RedBean models.
