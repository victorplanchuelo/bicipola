# DDD and the Modular Monolith

## 💡 Convention

**Status: Adopted.**

BiciPola is one deployable application divided into modules around business capabilities. The initial bounded contexts are Mobility, Rental, and Wallet & Billing. Each module owns its model and business rules.

Use the current layout as the starting point:

```text
src/
├── Mobility/
│   ├── Application/
│   ├── Domain/
│   └── Infrastructure/
├── Rental/
│   ├── Application/
│   ├── Domain/
│   └── Infrastructure/
├── Wallet/
│   ├── Application/
│   ├── Domain/
│   └── Infrastructure/
└── Shared/
    ├── Domain/
    └── Infrastructure/
```

- Keep entities, value objects, and aggregate decisions inside the module that owns the concept.
- Do not share domain entities between contexts. Consumers use identifiers, application contracts, or explicit events.
- Keep module dependencies explicit and avoid cycles.
- Use `Shared` only for genuinely generic and stable concepts. Similar names or duplicated mechanics do not justify sharing by themselves.
- Decide aggregate boundaries from invariants and consistency needs. Do not make every entity an aggregate or place a whole context inside one aggregate.

## 🏆 Benefits

- Business language and rules stay with the capability that owns them.
- Changes in one context are less likely to break another context's model.
- One deployment keeps operations straightforward while preserving module boundaries.
- The system can evolve without introducing microservices prematurely.

## 👀 Examples

### ✅ Good: Use an explicit boundary

Rental stores a `BikeId` and asks Mobility through an application contract whether a bike can be rented. It does not import Mobility's Doctrine entity.

### ❌ Bad: Share persistence models

Rental reads and changes a Mobility ORM entity directly, or Wallet stores an ORM relation to Rental's Trip. One module can then bypass another module's rules.

## 🧐 Real world examples

- `src/Mobility`, `src/Rental`, `src/Wallet`, and `src/Shared` establish the initial layout. Their business directories currently contain placeholders.
- `docs/domain/domain-model-day-1.md` lists the initial bounded contexts and business invariants.

## 🔗 Related agreements

- [Hexagonal Architecture](hexagonal-architecture.md)
- [CQRS](cqrs.md)
- [Events](events.md)
- [Initial domain model](../domain/domain-model-day-1.md)
- [Project plan](../PLAN_BICIPOLA.md)

DDD guidance maintained with 🐢 💨 (Turbotuga™, [Codely](https://codely.com)'s mascot).
