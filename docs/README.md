# Project documentation

Use this index to load only the guidance relevant to a task.

## Map

```text
docs/
├── README.md
├── CONTEXTO_PROYECTOS.md
├── PLAN_BICIPOLA.md
├── working-with-agents.md
├── architecture/
│   ├── cqrs.md
│   ├── ddd-modular-monolith.md
│   ├── events.md
│   ├── hexagonal-architecture.md
│   └── testing.md
├── domain/
│   └── domain-model-day-1.md
└── sessions/
    ├── 2026-12-02.md
    └── 2026-12-16.md
```

## Read by task

| Task | Documents |
|---|---|
| Any project task | This index and the root `AGENTS.md` |
| Agent-assisted feature work | `working-with-agents.md`, then the relevant domain and architecture documents |
| Domain rules | `domain/domain-model-day-1.md` |
| Module boundaries or domain modeling | `architecture/ddd-modular-monolith.md` |
| Ports, adapters, or dependency direction | `architecture/hexagonal-architecture.md` |
| Commands, queries, or read models | `architecture/cqrs.md` |
| Events or asynchronous messaging | `architecture/events.md` |
| Test design | `architecture/testing.md` |
| Project scope and sequence | `PLAN_BICIPOLA.md` |
| Cross-project background | `CONTEXTO_PROYECTOS.md` |
| Resume work | The latest relevant file in `sessions/` |

## Status

- Modular monolith, DDD, and Hexagonal Architecture are adopted.
- CQRS is adopted. It does not imply Event Sourcing or separate databases.
- Domain and integration events are part of the target design. Transactional Outbox and RabbitMQ are planned, not implemented in the skeleton.
- Architecture documents describe the agreed conventions; the source tree shows what is implemented.

The domain model is authoritative for business rules. The plan describes scope and sequence. Session notes support continuity and do not override accepted decisions. Update this index and the root `AGENTS.md` map when documents change.
