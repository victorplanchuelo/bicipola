# CQRS

## 💡 Convention

**Status: Adopted on 2026-12-03.**

Separate requests that change business state from requests that return information.

- A **command** expresses an intent to change state. An application handler coordinates the use case; the domain enforces its invariants.
- A **query** requests information and must not change business state. Its handler can return a read DTO or projection rather than a domain entity.
- Keep command and query models separate at the application boundary, even when both use the same PostgreSQL database and tables.
- Optimize a read model only when a real query need justifies it. A separate database, asynchronous projection, or cache is not required for CQRS.
- CQRS does not mean Event Sourcing. PostgreSQL remains the source of truth under the current project decisions.

Command names end in `Command` and their handlers end in `CommandHandler`. Query names end in `Query` and their handlers end in `QueryHandler`. Example names are `StartTripCommand` with `StartTripCommandHandler`, and `GetTripQuery` with `GetTripQueryHandler`.

Enforced by: ECS · CqrsHandlerNamingSniff

## 🏆 Benefits

- Write operations have explicit entry points for enforcing business rules.
- Read operations can return the shape an API needs without exposing domain entities.
- Read and write concerns can evolve independently within the modular monolith.
- Side effects in queries are easier to detect.

## 👀 Examples

### ✅ Good: Separate intent from lookup

`StartTripCommand` is handled by a use case that validates the person, bike, and wallet before changing state. `AvailableStationsQuery` returns availability data and performs no business mutation.

### ❌ Bad: Hide a write inside a query

A query named `GetWalletBalance` also reserves money, or a controller changes a bike while preparing a station response.

### ❌ Bad: Add infrastructure without a use case

Creating separate read and write databases, Event Sourcing, or a message bus merely because CQRS is present. These require separate decisions.

## 🧐 Real world examples

- `docs/PLAN_BICIPOLA.md` includes command and query separation in the application architecture.
- The current source tree is a skeleton; application command and query handlers are not implemented yet.

## 🔗 Related agreements

- [DDD and the modular monolith](ddd-modular-monolith.md)
- [Hexagonal Architecture](hexagonal-architecture.md)
- [Events](events.md)
- [Initial domain model](../domain/domain-model-day-1.md)

CQRS guidance maintained with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)'s mascot).
