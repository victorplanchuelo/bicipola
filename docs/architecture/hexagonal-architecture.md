# Hexagonal Architecture

## 💡 Convention

**Status: Adopted.**

Keep business policy independent from delivery and persistence technology. Dependencies point towards the domain and application rules.

- **Domain** contains business concepts, invariants, and behavior. It does not depend on Symfony, Doctrine, PostgreSQL, Redis, or RabbitMQ.
- **Application** coordinates use cases. It can depend on Domain and defines ports needed by those use cases.
- **Infrastructure** implements ports with adapters, such as Doctrine repositories, database transactions, message transports, and external services.
- Inbound adapters, including HTTP controllers and message consumers, translate input into application requests. They do not implement business rules.
- Define a port in the inner layer that needs the capability. Persistence ports usually belong to Application.

Typical flow:

```text
HTTP controller -> application handler -> domain model
                               |
                               v
                       application port
                               ^
                               |
                    infrastructure adapter
```

## 🏆 Benefits

- Domain behavior can be tested without booting Symfony or external services.
- Infrastructure can change without rewriting business behavior.
- Adapters have explicit responsibilities and cannot become hidden homes for rules.

## 👀 Examples

### ✅ Good: Keep policy inside the use case and domain

A controller maps a request to a command. Its handler loads a domain object through a port, asks the object to perform a valid transition, then saves it through the port. A Doctrine adapter implements the port.

### ❌ Bad: Put policy in an adapter

A controller injects Doctrine's EntityManager, checks bike availability, changes state, and persists the result. A message consumer duplicates those checks.

## 🧐 Real world examples

- `src/Mobility`, `src/Rental`, `src/Wallet`, and `src/Shared` define the initial module layout. Their business directories are still placeholders.
- `docs/domain/domain-model-day-1.md` records domain rules that application use cases must preserve.

## 🔗 Related agreements

- [DDD and the modular monolith](ddd-modular-monolith.md)
- [CQRS](cqrs.md)
- [Events](events.md)
- [Initial domain model](../domain/domain-model-day-1.md)
- [Project plan](../PLAN_BICIPOLA.md)

Hexagonal guidance maintained with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)'s mascot).
