# Domain and Integration Events

## 💡 Convention

**Status: Part of the target architecture. Transactional Outbox and RabbitMQ are planned; neither is implemented in the current skeleton.**

Use an event to state that something has already happened. Use a command to request that something happen.

- A **domain event** records a relevant fact inside the bounded context that owns it. Name it in the past tense, such as `BikeMarkedForMaintenance`.
- An **integration event** is an explicit contract for communicating across a module or system boundary. Do not publish a domain object or ORM entity as a message.
- Keep event data immutable and limited to the identifiers and facts a consumer needs. Do not include secrets or mutable object references.
- When a fact must be delivered after a business transaction, persist its integration event in a Transactional Outbox in the same PostgreSQL transaction as the state change. A publisher can deliver it to RabbitMQ later.
- Consumers must tolerate duplicate delivery and make side effects idempotent. Do not assume exactly-once delivery.
- A consumer that needs current business truth must verify it through the owning module's contract. An old event is not a substitute for current state.
- Events do not imply Event Sourcing. The database and domain model remain the source of truth.

Until the Outbox and RabbitMQ are implemented, do not claim a business change is reliably published asynchronously.

## 🏆 Benefits

- Events let a module announce a business fact without exposing its internal entities.
- The Outbox prevents a committed change from losing its integration event when the broker is unavailable.
- Idempotent consumers make retries and at-least-once delivery safe to handle.
- Clear event/command distinctions prevent messages from becoming hidden remote procedure calls.

## 👀 Examples

### ✅ Good: Record a committed business fact

Mobility changes a bike to maintenance and records an integration event in the same database transaction. An Outbox publisher sends it to RabbitMQ after commit. A Rental consumer handles duplicate deliveries safely.

### ❌ Bad: Publish before commit

The application sends a message before the database transaction commits. If the transaction rolls back, another module may act on a change that never happened.

### ❌ Bad: Use an event as a command

`MarkBikeForMaintenance` asks Mobility to perform an action. It is a command. A fact after the transition could be named `BikeMarkedForMaintenance`.

## 🧐 Real world examples

- `docs/PLAN_BICIPOLA.md` schedules events, Transactional Outbox, and RabbitMQ for a later implementation phase.
- `docs/domain/domain-model-day-1.md` records event infrastructure as planned.
- The current source skeleton has no event publisher or consumer.

## 🔗 Related agreements

- [DDD and the modular monolith](ddd-modular-monolith.md)
- [CQRS](cqrs.md)
- [Hexagonal Architecture](hexagonal-architecture.md)
- [Initial domain model](../domain/domain-model-day-1.md)
- [Project plan](../PLAN_BICIPOLA.md)

Event guidance maintained with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)'s mascot).
