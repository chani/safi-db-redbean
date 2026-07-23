# µADR-034: Decoupled Slow Query Monitoring via Event Dispatching
-----
tags: #db #performance #event #slow-query #architecture
status: accepted
context: Database performance bottlenecks must be observable without hardcoding logging infrastructure or profiling tools into the driver itself.
decisions:
  - Measure execution timing in milliseconds for `exec`, `query`, and `storeModel`.
  - Dispatch a synchronous `SlowQueryEvent` when execution duration exceeds 100ms.
consequences:
  - Keeps the database driver uncoupled from specific APM or logging implementations.
