# Safi DB RedBean Driver - Road Map & Planned Improvements

- [ ] **Configurable Slow Query Threshold:** Allow configuring the `SlowQueryEvent` trigger threshold (currently hardcoded to 100ms).
- [ ] **Freeze Mode Helper:** Add a command/helper to trigger RedBean `R::freeze(true)` for production deployments.
- [ ] **Connection Lifecycle:** Expose health check and reconnection helpers for long-running CLI worker daemons.
