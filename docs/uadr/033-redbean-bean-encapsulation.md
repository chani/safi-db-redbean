# µADR-033: RedBeanPHP Bean Encapsulation via ModelInterface
-----
tags: #db #redbean #orm #encapsulation #architecture
status: accepted
context: RedBeanPHP operates on dynamic `OODBBean` instances. Directly exposing `OODBBean` to controllers or services leaks the active-record implementation and breaks domain model abstraction.
decisions:
  - Encapsulate `OODBBean` inside abstract `RedBeanModel` implementing `Safi\Core\Contracts\ModelInterface`.
  - Expose `unwrap()` strictly for internal driver persistence methods (`storeModel`, `trashModel`).
consequences:
  - Domain models remain decoupled from RedBean internals while retaining fluid schema capabilities.
