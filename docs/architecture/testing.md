# Testing Strategy

## 💡 Convention

**Status: Adopted.**

Choose the test level that verifies behavior with the fewest unrelated dependencies. Run project PHP, Symfony, and Composer commands through Docker.

- **Unit tests** verify domain objects and services without Symfony, PostgreSQL, RabbitMQ, or Redis.
- **Application tests** verify use cases through their ports, using test doubles when adapters are not the subject of the test.
- **Integration tests** verify infrastructure adapters and database or messaging behavior against the real service when that behavior depends on it.
- **Functional tests** verify HTTP behavior through the application boundary.
- Prefer observable behavior and business invariants over private implementation details.
- Keep tests deterministic. Control time and external responses rather than relying on the wall clock or a live service.

## 🏆 Benefits

- Unit tests give fast feedback on business rules.
- Integration tests catch mapping, transaction, and database behavior that doubles cannot reproduce.
- Functional tests confirm that delivery adapters expose application behavior correctly.
- Separating test levels makes failures easier to diagnose.

## 👀 Examples

### ✅ Good: Test the rule at its owner

A unit test verifies that a station cannot accept another docked bike when its capacity is full. An integration test verifies persistence and database constraints.

### ❌ Bad: Use a database for a pure domain rule

A test for an in-memory bike transition boots Symfony and connects to PostgreSQL even though neither is involved in the rule.

### ❌ Bad: Test only a mock

A repository test verifies that a mocked method was called but never checks how the Doctrine adapter maps or persists the object.

## 🧐 Real world examples

- `tests/Unit`, `tests/Integration`, and `tests/Functional` are separated in the project skeleton.
- `docs/PLAN_BICIPOLA.md` describes unit, integration, and functional test goals.

## 🔗 Related agreements

- [Hexagonal Architecture](hexagonal-architecture.md)
- [DDD and the modular monolith](ddd-modular-monolith.md)
- [CQRS](cqrs.md)
- [Project plan](../PLAN_BICIPOLA.md)

Testing guidance maintained with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)'s mascot).
