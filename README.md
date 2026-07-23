# Safi Database Driver (`safi-db-redbean`)

RedBeanPHP persistence driver adapter for the Safi Microframework. Implements `Safi\Core\Contracts\DatabaseDriverInterface`.

Powered by [RedBeanPHP](https://redbeanphp.com/).

---

## Features

* Implements `dispenseModel`, `loadModel`, `storeModel`, and `trashModel` wrappers around RedBean beans.
* Dispatches `SlowQueryEvent` when query execution exceeds threshold limits.

---

## License

Distributed under the **MIT License**. Author: **Jean Bruenn**
