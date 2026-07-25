# safi-db-redbean — TODO

## Core Refactorings

- [ ] Move `AbstractModel` from `safi-auth` into `safi-db-redbean`.
- [ ] Add mass-assignment guard (`$fillable` / `$guarded`) to `AbstractModel`.
- [ ] Add `HasAuditTrail` trait for logging model mutations (`insert`, `update`, `delete`) to `audit_logs` table.
- [ ] Refactor `AbstractModel` and entities to PHP 8.5 Property Hooks.

## Telemetry & Query Tracking

- [ ] Implement `DatabaseStatProviderInterface`.
- [ ] Implement development query collector (execution count and latency per request).
