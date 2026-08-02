# safi-db-redbean — TODO

## Driver Enhancements
- [ ] Add mass-assignment guard helper (`$fillable` / `$guarded`) to `RedBeanModel`.
- [ ] Add `HasAuditTrail` trait to log model mutations to an `audit_logs` table.
- [ ] Support custom table prefix overrides per component namespace.

## Telemetry & Driver Profiling
- [ ] Implement `DatabaseStatProviderInterface` for execution metrics.
- [ ] Measure hydration memory usage delta before and after loading RedBean models.
