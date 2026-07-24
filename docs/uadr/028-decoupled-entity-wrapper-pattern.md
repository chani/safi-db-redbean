# µADR-028: Decoupled Entity Wrapper Pattern vs. Direct ORM Inheritance
-----
tags: #models #orm #redbeanphp #property-hooks #decoupling
status: accepted
context: Inheriting domain models directly from ORM base classes leaks persistence details into domain logic and complicates ORM replacement.
decision:
  - Domain models implement ModelInterface and encapsulate a generic $entity property.
  - Data access and validation occur through native PHP 8.5 Property Hooks.
consequences:
  - Domain entities remain clean and decoupled from third-party ORM internals.
