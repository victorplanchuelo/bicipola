---
name: "2026_12_23-bike-aggregate"
description: "Implementation plan for the Bike aggregate of the Mobility module"
created_at: "2026-12-23T16:59:05Z"

created_by:
  tool: "OpenCode"
  model:
    name: "DeepSeek V4.1 Flash"
    version: "4.1"
    reasoning_effort: "high"
---

# Bike aggregate implementation plan

## Goal

Implement the `Bike` aggregate of the Mobility module as a pure domain model. Protect the agreed status, location, identity, code and transition invariants with unit tests and without infrastructure dependencies.

## Context

- Module directory: [`src/Mobility/Domain`](../../../src/Mobility/Domain)
- Test directory: [`tests/Unit`](../../../tests/Unit)
- Project rules: [`AGENTS.md`](../../../AGENTS.md)
- Architecture documents:
  - [`docs/architecture/ddd-modular-monolith.md`](../../../docs/architecture/ddd-modular-monolith.md)
  - [`docs/architecture/hexagonal-architecture.md`](../../../docs/architecture/hexagonal-architecture.md)
  - [`docs/architecture/cqrs.md`](../../../docs/architecture/cqrs.md)
  - [`docs/architecture/events.md`](../../../docs/architecture/events.md)
  - [`docs/architecture/testing.md`](../../../docs/architecture/testing.md)
- Domain rules: [`docs/domain/domain-model-day-1.md`](../../../docs/domain/domain-model-day-1.md)
- Task sequence: [`docs/PLAN_BICIPOLA.md`](../../../docs/PLAN_BICIPOLA.md), Jornada 3
- Agent workflow: [`docs/working-with-agents.md`](../../../docs/working-with-agents.md)
- The current `src/Mobility/Domain` directory contains only `.gitkeep`. No Doctrine entities, application handlers or persistence ports exist yet.
- The test runner is PHPUnit. The triple of verification commands is run through Docker:

```bash
docker compose --env-file .env.docker run --rm --no-deps php php vendor/bin/phpunit
docker compose --env-file .env.docker run --rm --no-deps php php vendor/bin/phpstan analyse --no-progress
docker compose --env-file .env.docker run --rm --no-deps php php vendor/bin/ecs check
```

- `symfony/uid` is not installed and is not in `composer.json`. No dependency is added by this plan. UUIDv7 generation is outside Domain: `BikeId` and `StationId` validate, compare and expose identifiers supplied by future Application or Infrastructure code.
- Domain code must not depend on Symfony, Doctrine, PostgreSQL, Redis or RabbitMQ.

## Design decisions

### Identity and visible code

- `BikeId` is the technical identity. It validates UUIDv7 format, exposes the value and compares identifiers. It has no generation method.
- `StationId` is a minimal reusable value object for the future `Station` aggregate. It follows the same UUIDv7 validation rule and has no generation method.
- `BikeCode` is the visible code. It trims outer whitespace, rejects an empty value, accepts up to 64 characters and uses no rigid regular expression. Its uniqueness is a persistence concern, not an aggregate invariant.
- `Bike::register(BikeId $id, BikeCode $code, StationId $stationId)` creates a `Bike` with status `AVAILABLE` and an `atStation` location.

### BikeStatus and BikeLocation

`BikeStatus` is the operational state enum. `BikeLocation` is an independent value object for the operational location. `BikeLocation` is not GPS data or geographic coordinates. A future geolocation concept, such as `BikePosition` or `GeoLocation`, is outside this scope.

Valid combinations are:

| BikeStatus | BikeLocation |
|---|---|
| `AVAILABLE` | Station |
| `IN_USE` | None |
| `MAINTENANCE` | Station |
| `IN_REPAIR` | Workshop |
| `RETIRED` | None |

`Bike` changes status and location together in one guarded operation. It has no public setters. Every transition validates the source status, updates both values and leaves the object unchanged when validation fails.

### Aggregate boundaries

- `Bike` owns only identity, code, current status and current location.
- The history of breakdowns, repairs, transfers and responsible operators is outside `Bike` and outside this scope. Future events, audit records or Outbox mechanisms can record history.
- Rental observations and experience incidents belong to the future Rental/Trip record, not to `Bike`.
- Authorization belongs to Application. `Bike` does not contain roles, actors or permissions.
- The capacity and active state of a station belong to the future `Station` aggregate and Application use cases. `Bike` only refers to a `StationId` and enforces its own status/location invariants.
- Rental coordination, active-trip uniqueness, wallet operations and transactions belong to future Application/Rental work. `Bike` exposes the domain operations needed by those use cases.
- One domain exception, `InvalidBikeTransitionException` in `src/Mobility/Domain/Exception/InvalidBikeTransitionException.php`, covers invalid transitions. Malformed `BikeId`, `StationId` or `BikeCode` values throw the native `\InvalidArgumentException`. There is no exception class per transition.

### Out of scope

No Doctrine entities, mappings, migrations, repositories, application handlers, HTTP controllers, authorization/RBAC, UUID generation, domain events, Outbox, history storage, GPS/position handling, `Station` aggregate implementation or `Rental` implementation.

## Phases

### Phase 1: Identity, location and rental lifecycle

**Description:** Create the value objects, the full status enum, the location value object and the `Bike` aggregate with registration and rental transitions. Keep all code in pure PHP under `src/Mobility/Domain`.

**Public contracts:**

- `BikeId`: `fromString(string $value): self`, `value(): string`, `equals(self $other): bool`
- `BikeCode`: `fromString(string $value): self`, `value(): string`, `equals(self $other): bool`
- `StationId`: `fromString(string $value): self`, `value(): string`, `equals(self $other): bool`
- `BikeStatus`: string-backed enum with `AVAILABLE`, `IN_USE`, `MAINTENANCE`, `IN_REPAIR`, `RETIRED`
- `BikeLocation`: `atStation(StationId $stationId): self`, `atWorkshop(): self`, `none(): self`, `isAtStation(): bool`, `isAtWorkshop(): bool`, `isNone(): bool`, `stationId(): ?StationId`
- `Bike`: `register(BikeId $id, BikeCode $code, StationId $stationId): self`, `id(): BikeId`, `code(): BikeCode`, `status(): BikeStatus`, `location(): BikeLocation`, `startRental(): void`, `finishRental(StationId $stationId): void`
- `InvalidBikeTransitionException`
- Test suites:
  - `BikeIdTest`: valid UUIDv7 input, malformed input, wrong version or variant, `value()` and `equals()`
  - `BikeCodeTest`: outer whitespace trimming, empty value rejection, 64-character boundary, 65-character rejection, `value()` and `equals()`
  - `StationIdTest`: valid and malformed UUIDv7 input, `value()` and `equals()`
  - `BikeLocationTest`: all factories, type queries and `stationId()`
  - `BikeTest`: registration, valid rental transitions, invalid rental transitions, rejected transitions leave status and location unchanged

**To-do actions:**

- [ ] Create `BikeId`, `BikeCode`, `StationId`, `BikeLocation` and their unit tests.
- [ ] Create `BikeStatus` with all five enum cases.
- [ ] Create `InvalidBikeTransitionException`.
- [ ] Create `Bike` with `register()`, `id()`, `code()`, `status()`, `location()`, `startRental()` and `finishRental(StationId)`.
- [ ] Enforce the initial combination: `AVAILABLE` with an `atStation` location.
- [ ] Enforce rental transitions: `AVAILABLE` to `IN_USE` with location `none`, and `IN_USE` to `AVAILABLE` with the destination station location.
- [ ] Enforce that rejected transitions throw `InvalidBikeTransitionException` and do not change status or location.
- [ ] Keep history, rental observations, authorization and operator data outside `Bike`.
- [ ] Verify the changes in terms of typechecking, linting and tests using the project's verification commands. Fix issues if any.
- [ ] STOP. Present the changes to the user for review and suggest commit messages or pull request titles. Do not proceed to the next phase until the user explicitly asks.

### Phase 2: Maintenance, repair and retirement lifecycle

**Description:** Add the operator-owned transitions, workshop location, retirement and their unit tests. Preserve the existing aggregate, value objects and public contracts.

**Public contracts:**

- `Bike::markForMaintenance(): void`
- `Bike::repairInPlace(): void`
- `Bike::sendToRepair(): void`
- `Bike::returnFromRepair(StationId $stationId): void`
- `Bike::retire(): void`
- Additional test cases in `BikeTest`:
  - valid maintenance transitions: `AVAILABLE` to `MAINTENANCE`, `MAINTENANCE` to `AVAILABLE`, `MAINTENANCE` to `IN_REPAIR`, `IN_REPAIR` to `AVAILABLE`
  - valid retirement transitions from `AVAILABLE`, `MAINTENANCE` and `IN_REPAIR`
  - invalid transitions, including `IN_USE` to `MAINTENANCE`, every transition from `RETIRED` and `IN_USE` to `RETIRED`
  - location checks: station retained by `MAINTENANCE`, workshop location in `IN_REPAIR`, no location after retirement
  - rejected transitions leave status and location unchanged

**To-do actions:**

- [ ] Add `markForMaintenance()` with `AVAILABLE` as source and station location retained.
- [ ] Add `repairInPlace()` with `MAINTENANCE` as source and station location retained.
- [ ] Add `sendToRepair()` with `MAINTENANCE` as source, `IN_REPAIR` as target and workshop location without a station.
- [ ] Add `returnFromRepair(StationId)` with `IN_REPAIR` as source, `AVAILABLE` as target and the supplied station location.
- [ ] Add `retire()` from `AVAILABLE`, `MAINTENANCE` or `IN_REPAIR`, set `RETIRED` with location `none` and reject every transition from `RETIRED`.
- [ ] Add the valid and invalid transition tests, including status/location consistency and non-mutating failure checks.
- [ ] Verify the changes in terms of typechecking, linting and tests using the project's verification commands. Fix issues if any.
- [ ] STOP. Present the changes to the user for review and suggest commit messages or pull request titles. Do not proceed to the next phase until the user explicitly asks.

## Decisions and assumptions

- No blocking decisions remain after the agreed adjustments.
- `StationId` uses the same UUIDv7 validation as `BikeId`; this is a technical assumption derived from the project identifier decision. It has no generation method.
- `BikeLocation::atWorkshop()` has no workshop identity in this scope. Add `WorkshopId` later if the MVP needs multiple workshops.
- `symfony/uid` is not available. UUIDv7 generation remains a future Application or Infrastructure concern and no dependency is added by this plan.
- `docs/domain/domain-model-day-1.md` still lists the old three-state model. Update that document in a later documentation change after the implementation if needed.

## Next step

Implement Phase 1: create the identity, code, location and status value objects and the `Bike` rental lifecycle with their unit tests.

Plan prepared with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)’s mascot).
