# BiciPola — Dominio inicial (Día 1)

> Base de reglas acordadas para el MVP. Este documento recoge decisiones de dominio; los puntos técnicos pendientes se resolverán antes de implementarlos.

## Objetivo y alcance

BiciPola gestionará un sistema municipal de bicicletas compartidas para Santa Pola. Una persona con un abono vigente retira una bicicleta de una estación y la devuelve en cualquier estación activa con espacio. Los pagos se realizan en EUR desde un monedero virtual, con recargas simuladas y sin pasarela de pago real.

El proyecto será un monolito modular con Arquitectura Hexagonal y DDD. PostgreSQL será la fuente de verdad. Supabase se usará solo para PostgreSQL, sin Supabase Auth. La aplicación tendrá su propio mecanismo de autenticación.

## Contextos

- **Movilidad:** estaciones, bicicletas, capacidad y disponibilidad.
- **Alquileres:** ciclo de vida del viaje, tarifa, usuario, bicicleta y estaciones de origen/destino.
- **Monedero y facturación:** abonos, saldos, reservas, capturas, liberaciones, recargas y movimientos inmutables.

Los agregados y puertos entre contextos se concretarán al diseñar los casos de uso y la persistencia. No se compartirán entidades de dominio entre contextos.

## Actores

- **Persona usuaria:** registrarse, autenticarse, contratar un abono, recargar y consultar su monedero, iniciar/devolver viajes y consultar historial.
- **Persona administradora:** revisar incidencias, atribuir responsabilidad si hay evidencia, clasificar gravedad y asignar sanciones configurables.
- **Máquina de alquiler futura:** validará un QR temporal de persona y registrará la bicicleta seleccionada. No se integrarán hardware ni aplicación móvil en el MVP actual.

## Abonos y tarifas

Importes iniciales, según la tabla proporcionada:

| Abono | Servicio | Gestión alta/renovación | Total |
|---|---:|---:|---:|
| Diario | 3,70 € | 7,40 € | 11,10 € |
| Semanal | 12,30 € | 7,40 € | 19,70 € |
| Mensual | 18,45 € | 7,40 € | 25,85 € |
| Anual | 29,50 € | 7,40 € | 36,90 € |

Abono y gestión se pagan desde el monedero. Duración: diario 24 horas; semanal 7 días; mensual hasta la misma fecha del mes siguiente; anual hasta la misma fecha del año siguiente.

Con abono vigente, cada viaje incluye los primeros 30 minutos. El precio es el total del tramo alcanzado, no la suma de los tramos:

| Duración | Precio total |
|---|---:|
| Hasta 30 min | Incluido |
| Más de 30 y hasta 60 min | 0,62 € |
| Más de 60 y hasta 90 min | 1,85 € |
| Más de 90 y hasta 120 min | 3,08 € |

La política de precios será configurable para poder sustituir tramos e importes sin reescribir las reglas de alquiler.

## Inicio del viaje

Para iniciar un viaje, la persona debe existir, tener servicio activo y abono vigente, no estar suspendida ni tener otro viaje activo. La bicicleta debe existir, estar disponible en una estación activa y no participar en otro viaje. El monedero debe tener al menos 3,08 € disponibles. Se reservan 3,08 € al inicio y la bicicleta pasa a estado IN_USE sin estación asociada.

## Devolución y liquidación

El viaje debe estar activo; la estación de destino debe existir, estar activa y tener espacio. La hora de devolución no puede preceder al inicio. La devolución puede hacerse en la estación de origen o en cualquier otra que cumpla esas condiciones.

Al devolver, se calcula el precio total por duración; se captura ese importe de la reserva y se libera el resto. Viaje, movimientos económicos y actualización de bicicleta deben liquidarse de forma atómica. Un viaje completado no puede finalizarse otra vez.

## Límite y sanciones

El máximo continuado es de dos horas. Si se supera, el viaje permanece activo hasta la devolución. En ese momento se cobra como máximo 3,08 €, se registra el exceso y se suspende automáticamente el servicio durante un día. La suspensión debe impedir iniciar otro viaje.

- **Caso leve:** suspensión de un día.
- **Caso grave:** baja definitiva del servicio; no se puede volver a contratar un abono.
- **Daño material atribuible:** la persona administradora asigna días de suspensión y penalización económica, ambos configurables por caso.

Las incidencias y sanciones serán auditables. No se fija ahora el importe ni la duración de la sanción por daños.

## Estados iniciales

- **Bicicleta:** AVAILABLE (en estación), IN_USE (viaje activo, sin estación), MAINTENANCE (no alquilable).
- **Viaje:** ACTIVE, COMPLETED.
- **Abono:** ACTIVE, EXPIRED, CANCELLED.
- **Acceso:** ACTIVE, SUSPENDED_UNTIL, PERMANENTLY_BANNED.
- **Reserva:** OPEN, CAPTURED, RELEASED.

Las transiciones por cancelación de un viaje y recuperación ante fallos se detallarán con los casos de uso.

## Invariantes

1. Una bicicleta AVAILABLE pertenece a una estación; una IN_USE no pertenece a ninguna.
2. Una bicicleta en mantenimiento no se puede alquilar.
3. Una bicicleta o persona no puede participar en más de un viaje activo.
4. Una estación nunca supera su capacidad y una devolución requiere una plaza.
5. Solo una persona con abono vigente y acceso activo puede iniciar un viaje.
6. La finalización registra destino y un instante igual o posterior al inicio.
7. El saldo disponible nunca es negativo; una reserva no supera dicho saldo.
8. Una captura no supera su reserva y esta solo se captura/libera una vez.
9. El ledger es inmutable; importes son enteros en céntimos, nunca float.
10. Operaciones de inicio, fin y movimientos económicos resisten reintentos y concurrencia; los mecanismos concretos se decidirán en persistencia.

## QR futuro

La aplicación móvil emitirá un QR temporal diferente en cada uso, ligado a la identidad de la persona. La máquina validará el QR y asociará el identificador de la bicicleta seleccionada. El servidor comprobará abono, suspensión, disponibilidad, saldo y concurrencia antes de aceptar el inicio.

Firma, caducidad, uso único, protección contra repetición y protocolo entre app, máquina y API requieren un ADR previo a su implementación. El MVP no depende de QR ni hardware.

## Idiomas y moneda

El MVP usa EUR y español. Valenciano e inglés quedan previstos. El idioma de presentación no afectará a las reglas ni a los identificadores internos.

## Pendiente antes de implementar las áreas correspondientes

- Mecanismo de autenticación y roles.
- Renovación automática o manual de abonos.
- Fechas mensuales/anuales no existentes (día 31, 29 de febrero).
- Cancelación y recuperación ante fallos al iniciar un viaje.
- Versionado tarifario y cambios mientras hay abonos vigentes.
- Autorización, auditoría y API de administración.
- Reglas técnicas del QR temporal.
- Límites y condiciones de las recargas simuladas.

## Flujo de trabajo solicitado

Trabajar en ramas por feature; main solo se actualiza tras aprobación de una PR. Utilizar CodelyTV Agent Harness. Incorporar GitHub Actions para tests, ECS y PHPStan. Al cerrar cada jornada, generar un documento o bloque Markdown de continuidad.


## Diagrama de contextos

```mermaid
flowchart LR
    User[Persona usuaria]
    Admin[Persona administradora]
    Mobility[Movilidad]
    Rental[Alquileres]
    Wallet[Monedero y facturación]
    DB[(PostgreSQL / Supabase)]

    User --> Rental
    User --> Wallet
    Admin --> Rental
    Admin --> Wallet
    Rental --> Mobility
    Rental --> Wallet
    Mobility --> DB
    Rental --> DB
    Wallet --> DB
```

El diagrama expresa colaboración de alto nivel, no una dependencia directa entre modelos. El mecanismo para coordinar transacciones entre contextos se definirá en los casos de uso y en el diseño de persistencia.

## Ciclo de vida del viaje

```mermaid
stateDiagram-v2
    [*] --> ACTIVE: Abono válido, bici disponible, reserva de 3,08 €
    ACTIVE --> COMPLETED: Devolución válida, captura y liberación
    ACTIVE --> COMPLETED: Devolución tras superar 2 h / sanción de 1 día
```

La bicicleta pasa a IN_USE al iniciar. Al completar el viaje queda AVAILABLE en la estación de destino. Una devolución inválida no completa el viaje ni liquida la reserva.

## ADRs iniciales

| ADR | Decisión | Estado |
|---|---|---|
| ADR-001 | Monolito modular | Accepted |
| ADR-002 | Arquitectura Hexagonal y DDD | Accepted |
| ADR-003 | PostgreSQL como fuente de verdad; Supabase solo como proveedor de base de datos | Accepted |
| ADR-004 | Ledger económico inmutable y dinero en céntimos enteros | Accepted |
| ADR-005 | Reserva máxima de 3,08 € al inicio y captura/liberación al devolver | Accepted |
| ADR-006 | Abonos diario, semanal, mensual y anual pagados desde el monedero | Accepted |
| ADR-007 | Política inicial de tarifas por tramo, reemplazable/configurable | Accepted |
| ADR-008 | Límite continuado de 2 h y suspensión de 1 día al devolver con exceso | Accepted |
| ADR-009 | QR dinámico y hardware pospuestos; preparar una frontera para su futura integración | Deferred |
| ADR-010 | RabbitMQ, Outbox y Redis se incorporarán en las jornadas de infraestructura/eventos | Planned |

Los ADR en estado Accepted registran decisiones de dominio o arquitectura de alto nivel. La implementación detallada debe respetar el proceso de revisión por PR definido para el proyecto.

## Backlog inicial del dominio

### Funcional

- Registrar y autenticar personas usuarias.
- Mantener estaciones con capacidad y bicicletas.
- Mantener el estado operativo de las bicicletas.
- Contratar y consultar abonos; controlar su vigencia.
- Recargar el monedero de forma simulada.
- Consultar saldo y movimientos.
- Iniciar un viaje con validación de abono, acceso, bicicleta y saldo.
- Reservar el máximo de 3,08 € al inicio.
- Devolver en cualquier estación activa con espacio.
- Calcular el precio por tramo y liquidar la reserva.
- Suspender automáticamente un día tras un viaje superior a dos horas.
- Registrar incidencias y sanciones administrativas auditables.
- Consultar viaje activo e historial.

### Técnico y de calidad

- Definir límites de agregados, puertos y coordinación entre contextos.
- Diseñar transacciones y restricciones PostgreSQL para capacidad, viajes activos y saldo.
- Asegurar idempotencia en inicio, finalización y movimientos económicos.
- Configurar pruebas unitarias, integración y escenarios concurrentes con PostgreSQL real.
- Añadir eventos/outbox y procesamiento asíncrono según el plan.
- Mantener PHPStan, ECS y tests dentro de GitHub Actions.
- Registrar en un ADR futuro el contrato de autorización QR antes de construir app/máquina.
