# Release Notes

Pre-releases (`-beta.*`) are not listed.

## [4.x]

#### 2026-12-18
* [[4.0.0]](https://github.com/lapaliv/laravel-bulk-upsert/compare/v3.0.1...v4.0.0)

Requirements
* PHP ^8.4 (was ^8.2); `illuminate/database` ^11.0|^12.0|^13.0.
* The documented database versions are now the tested ones: MySQL 8.0+ (was 5.7+) and
  PostgreSQL 14+ (was 9.6+). Older servers are not known to fail; they are not tested.

Changes which may affect your code
* The insert of `upsert()` skips a duplicate key only: NOT NULL, CHECK, foreign key and
  too-long-value errors of new rows reach the caller.
* A new upsert row which is sent but neither created nor found afterwards throws
  `BulkRowsWereNotSaved` (it was lost silently).
* A model bound to another table or connection than the bulk throws `BulkModelDoesNotMatch`:
  when it is given, before its chunk and right before each statement (after the listeners).
  The table and the connection of the bulk are taken when the bulk is made.
* A creation cancelled by `saving`/`creating` (or their `-Many` events) stays cancelled in
  an upsert: the row is not written by its update part either.
* Several stored rows equal to one unique key may throw `BulkIdentifierIsAmbiguous`.
* A row which `update()` does not find gets no `saving`/`saved` events, is not returned and
  touches nothing; a row which `delete()` does not find gets no deleting/deleted events.
* A soft delete writes `updated_at`, as `Model::delete()` does; deleted models get
  `deleted_at` / `exists = false` whether there are listeners or not.
* After a failed flush exactly the unsaved accumulated rows stay; a forced flush of the same
  storage from a listener is rejected.

Fixes
* Unique keys without hash collisions; rows matched by the equality of the database.
* Upsert races: the driver tells which rows its insert has created (`BulkInsertedIndexes`
  for custom drivers), so a row inserted meanwhile is updated with the input.
* Dates in the storage format of the model; date-only casts; optional `CREATED_AT`/`UPDATED_AT`.
* Casts, mutators and written changes of updated models; `selectAndUpdateMany()` honours casts
  and scopes and updates every row once.
* Writes by the primary keys of the scoped rows; read-backs on the writer.
* Changes which `savingMany` makes to clean models are written.
* Touches: only written rows touch; `morphTo` parents of several classes.
* The table prefix of the connection is kept on Laravel 11.
* SQLite before 3.32: a conditional update is a `CASE` expression instead of `iif()`.
* `INF`, `-INF` and `NAN` are bound as `Model::save()` binds them; they were written into the
  statement as `INF`/`NAN`, which the database read as a column name.


## [3.x]

#### 2026-06-02
* [[3.0.0]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.10...v3.0.0) Dropped the old platforms [#61](https://github.com/lapaliv/laravel-bulk-upsert/pull/61)
  * PHP ^8.2 (was ^8.0);
  * `illuminate/database` ^11.0|^12.0|^13.0 (8.x, 9.x and 10.x are no longer supported).
#### 2026-07-22
* [[3.0.1]](https://github.com/lapaliv/laravel-bulk-upsert/compare/v3.0.0...v3.0.1) Updated the development dependencies, the library itself has not changed [#65](https://github.com/lapaliv/laravel-bulk-upsert/pull/65)


## [2.x]

#### 2023-06-13
* [[2.0.0]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.12...2.0.0) The library has been rewritten [#27](https://github.com/lapaliv/laravel-bulk-upsert/pull/27)
  * `Bulk` replaces `BulkInsert`, `BulkUpdate` and `BulkUpsert`, which have been removed. It is also
    available from the query builder of a model with the `Bulkable` trait: `Model::query()->bulk()`;
  * PostgreSQL support has been added;
  * the `*Many` events (`creatingMany`, `createdMany`, etc.) have been added;
  * generics in the annotations [#28](https://github.com/lapaliv/laravel-bulk-upsert/pull/28);
  * `Bulk::withTrashed()` [#34](https://github.com/lapaliv/laravel-bulk-upsert/pull/34);
  * rows can be created without unique attributes [#35](https://github.com/lapaliv/laravel-bulk-upsert/pull/35).
#### 2023-10-01
* [[2.1.0]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.0.0...2.1.0) Soft and force deleting: `delete()`, `forceDelete()` and their accumulating versions [#36](https://github.com/lapaliv/laravel-bulk-upsert/pull/36)
#### 2023-10-19
* [[2.1.1]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.1.0...2.1.1) Fix `updated_at` being ignored in a row given as an array by @d3radicated in [#37](https://github.com/lapaliv/laravel-bulk-upsert/pull/37)
####  2023-12-18
* [[2.2.0]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.1.1...2.2.0) SQLite support has been added [#41](https://github.com/lapaliv/laravel-bulk-upsert/pull/41)
####  2023-12-25
* [[2.2.1]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.0...2.2.1) Refactoring the creating scenario [#44](https://github.com/lapaliv/laravel-bulk-upsert/pull/44)
####  2024-01-23
* [[2.2.2]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.1...2.2.2) Fix for issues with syncing the origins for the updating models [#46](https://github.com/lapaliv/laravel-bulk-upsert/issues/46)
####  2024-01-26
* [[2.2.3]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.2...2.2.3) Fix error when row doesn't exist during upsert by @d3radicated in [#47](https://github.com/lapaliv/laravel-bulk-upsert/pull/47)
####  2024-02-05
* [[2.2.4]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.3...2.2.4) Fixed the problem with not clean the storage after accumulating [#48](https://github.com/lapaliv/laravel-bulk-upsert/issues/48), [#49](https://github.com/lapaliv/laravel-bulk-upsert/issues/49), [#50](https://github.com/lapaliv/laravel-bulk-upsert/issues/50)
#### 2024-05-22
* [[2.2.5]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.4...2.2.5) Replaced PHPStan with Psalm, the behaviour has not changed [#51](https://github.com/lapaliv/laravel-bulk-upsert/pull/51)
#### 2024-05-30
* [[2.2.6]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.5...2.2.6) Carbon 3 support by @d3radicated in [#52](https://github.com/lapaliv/laravel-bulk-upsert/pull/52); the supported versions of `illuminate/database` are listed explicitly: ^8.19|^9.0|^10.0|^11.0 [#53](https://github.com/lapaliv/laravel-bulk-upsert/pull/53)
#### 2024-06-18
* [[2.2.7]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.6...2.2.7) Fixed updating with PHP enums by @Miteugene in [#54](https://github.com/lapaliv/laravel-bulk-upsert/pull/54)
#### 2024-07-01
* [[2.2.8]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.7...2.2.8) Fixed binding of PHP enums and using them as unique attributes by @Miteugene in [#55](https://github.com/lapaliv/laravel-bulk-upsert/pull/55), [#57](https://github.com/lapaliv/laravel-bulk-upsert/pull/57)
#### 2025-04-28
* [[2.2.9]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.8...2.2.9) Laravel 12 support [#59](https://github.com/lapaliv/laravel-bulk-upsert/issues/59); fixed the values with `__toString()`, which were rejected, by @Miteugene in [#58](https://github.com/lapaliv/laravel-bulk-upsert/pull/58)
#### 2026-05-30
* [[2.2.10]](https://github.com/lapaliv/laravel-bulk-upsert/compare/2.2.9...2.2.10) Laravel 13 support [#62](https://github.com/lapaliv/laravel-bulk-upsert/pull/62)


## [1.x]

#### 2023-02-10
* [[1.0.0]](https://github.com/lapaliv/laravel-bulk-upsert/releases/tag/1.0.0) The first stable version: `BulkInsert`, `BulkUpdate` and `BulkUpsert` for MySQL
#### 2023-02-15
* [[1.0.1]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.0...1.0.1) Duplicates are removed from the given rows; the where clause has been optimised [#14](https://github.com/lapaliv/laravel-bulk-upsert/pull/14)
* [[1.0.2]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.1...1.0.2) Duplicates are looked for among the models instead of the raw rows [#15](https://github.com/lapaliv/laravel-bulk-upsert/pull/15)
* [[1.0.3]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.2...1.0.3) Models without changes are not updated [#16](https://github.com/lapaliv/laravel-bulk-upsert/pull/16)
* [[1.0.4]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.3...1.0.4) An update goes on to its next steps even if the statement has nothing to write or changes no rows [#17](https://github.com/lapaliv/laravel-bulk-upsert/pull/17)
* [[1.0.5]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.4...1.0.5) The update statement covers only the models which have changes [#18](https://github.com/lapaliv/laravel-bulk-upsert/pull/18)
#### 2023-02-22
* [[1.0.6]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.5...1.0.6) Fixed the selection of soft deleted rows [#19](https://github.com/lapaliv/laravel-bulk-upsert/pull/19)
#### 2023-03-04
* [[1.0.7]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.6...1.0.7) Added the `deleting`, `deleted`, `restoring` and `restored` events and the callbacks for them [#20](https://github.com/lapaliv/laravel-bulk-upsert/pull/20)
#### 2023-03-09
* [[1.0.8]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.7...1.0.8) Removed the transactions [#24](https://github.com/lapaliv/laravel-bulk-upsert/pull/24); added the `Bulk` wrapper for all the operations [#21](https://github.com/lapaliv/laravel-bulk-upsert/pull/21)
#### 2023-04-19
* [[1.0.9]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.8...1.0.9) Fixed the condition for unique attributes which are objects with `__toString()`
#### 2023-04-29
* [[1.0.10]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.9...1.0.10) Updated the development dependencies, the library itself has not changed
#### 2023-05-03
* [[1.0.11]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.10...1.0.11) The `$ignore` flag is respected when there are no events and callbacks
#### 2023-05-10
* [[1.0.12]](https://github.com/lapaliv/laravel-bulk-upsert/compare/1.0.11...1.0.12) Fixed touching of the relations which give a single model
