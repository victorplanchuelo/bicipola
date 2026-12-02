# BiciPola 🚲

### Plataforma backend para la gestión de un sistema municipal de bicicletas compartidas

[![PHP](https://img.shields.io/badge/PHP-8.6-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Symfony](https://img.shields.io/badge/Symfony-Framework-000000?logo=symfony&logoColor=white)](https://symfony.com/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Database-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![RabbitMQ](https://img.shields.io/badge/RabbitMQ-Messaging-FF6600?logo=rabbitmq&logoColor=white)](https://www.rabbitmq.com/)
[![Redis](https://img.shields.io/badge/Redis-Cache-DC382D?logo=redis&logoColor=white)](https://redis.io/)
[![Docker](https://img.shields.io/badge/Docker-Containers-2496ED?logo=docker&logoColor=white)](https://www.docker.com/)
[![PHPStan](https://img.shields.io/badge/PHPStan-Static%20Analysis-4B32C3)](https://phpstan.org/)
[![ECS](https://img.shields.io/badge/ECS-Code%20Style-6C757D)](https://github.com/easy-coding-standard/easy-coding-standard)
[![Pest](https://img.shields.io/badge/Pest-Testing-00A86B?logo=pest&logoColor=white)](https://pestphp.com/)
[![React](https://img.shields.io/badge/React-Frontend-61DAFB?logo=react&logoColor=black)](https://react.dev/)
[![GitHub Actions](https://img.shields.io/badge/GitHub%20Actions-CI-2088FF?logo=githubactions&logoColor=white)](https://github.com/features/actions)

---

## 1. Descripción

**BiciPola** es una plataforma para gestionar un sistema municipal de bicicletas compartidas.

Permite que los usuarios alquilen bicicletas desde distintas estaciones, realicen desplazamientos y devuelvan las bicicletas en una estación diferente.

El coste del servicio se calcula en función de la duración del viaje y se liquida mediante un monedero virtual.

El proyecto está diseñado como una aplicación backend orientada a demostrar conocimientos de arquitectura, modelado de dominio, consistencia de datos y procesamiento asíncrono.

No pretende ser una aplicación CRUD convencional. Su principal interés técnico está en resolver correctamente las reglas de negocio y los problemas de concurrencia que aparecen en un sistema de alquiler.

## 2. Objetivos técnicos

El proyecto pretende demostrar experiencia práctica en:

- Domain-Driven Design (DDD).
- Arquitectura Hexagonal.
- CQRS.
- Diseño de monolitos modulares.
- Modelado de agregados e invariantes.
- Transacciones y concurrencia en PostgreSQL.
- Gestión económica mediante un ledger inmutable.
- Procesamiento asíncrono con RabbitMQ.
- Transactional Outbox.
- Idempotencia.
- Redis como caché.
- Testing unitario, de integración y funcional.
- Análisis estático con PHPStan.
- Estandarización con ECS.
- Entornos reproducibles mediante Docker.
- Integración continua con GitHub Actions.
- Desarrollo asistido por agentes mediante CodelyTV Agent Harness.

## 3. Funcionalidades

### 3.1. Gestión de usuarios

- Registro.
- Autenticación.
- Consulta de perfil.
- Historial de viajes.
- Consulta del viaje activo.

### 3.2. Gestión de estaciones

- Consulta de estaciones.
- Ubicación geográfica.
- Capacidad máxima.
- Bicicletas disponibles.
- Plazas libres.
- Visualización en mapa.

### 3.3. Gestión de bicicletas

- Identificación única.
- Asociación a estaciones.
- Estados de disponibilidad.
- Control de mantenimiento.
- Restricciones de alquiler.

### 3.4. Alquiler de bicicletas

- Desbloqueo mediante credencial.
- Inicio de viaje.
- Validación de disponibilidad.
- Validación de saldo.
- Aplicación de tarifa.
- Finalización en otra estación.
- Cálculo del importe.
- Liquidación del viaje.

### 3.5. Monedero virtual

- Consulta de saldo.
- Recargas simuladas.
- Reservas de saldo.
- Capturas de importe.
- Liberación de cantidades no consumidas.
- Historial de movimientos.

### 3.6. Disponibilidad

- Consulta de bicicletas por estación.
- Consulta de plazas libres.
- Caché de información de disponibilidad.
- Actualización mediante eventos.

## 4. Alcance del MVP

El MVP implementará el ciclo completo de alquiler:

1. El usuario se registra y se autentica.
2. Consulta las estaciones disponibles.
3. Selecciona una bicicleta.
4. Inicia un viaje.
5. El sistema valida el estado de la bicicleta y del usuario.
6. Se reserva saldo en el monedero.
7. La bicicleta pasa a estado de uso.
8. El usuario finaliza el viaje en otra estación.
9. El sistema calcula el coste.
10. Se captura el importe correspondiente.
11. Se libera el saldo no consumido.
12. La bicicleta vuelve a estar disponible en la estación de destino.

El proyecto no requiere bicicletas físicas ni cerraduras electrónicas.

Las operaciones de desbloqueo se simularán mediante credenciales gestionadas por el backend.

## 5. Stack tecnológico

| Tecnología | Uso |
|---|---|
| PHP | Lenguaje principal |
| Symfony | Framework backend |
| PostgreSQL | Persistencia principal |
| RabbitMQ | Mensajería asíncrona |
| Redis | Caché |
| Docker | Entorno de desarrollo |
| PHPStan | Análisis estático |
| ECS | Estilo y convenciones |
| Pest o PHPUnit | Testing |
| React | Interfaz mínima |
| Vite | Herramienta de frontend |
| Leaflet | Mapas |
| GitHub Actions | Integración continua |
| CodelyTV Agent Harness | Flujo de trabajo con agentes |

Las versiones concretas de PHP, Symfony y dependencias se fijarán y validarán al configurar el repositorio. El badge de PHP refleja la versión objetivo del proyecto, no una garantía de que esté instalada en todos los entornos.

## 6. Arquitectura

BiciPola utiliza un **monolito modular** con Arquitectura Hexagonal.

La aplicación se organiza en tres bounded contexts:

- Mobility Management.
- Rental Management.
- Wallet & Billing.

Cada contexto mantiene sus propias reglas y responsabilidades.

### 6.1. Diagrama de alto nivel

```mermaid
flowchart TB
    Client[React Client]
    API[Symfony REST API]

    subgraph Application["Application Layer"]
        Commands[Commands]
        Queries[Queries]
        Handlers[Handlers]
    end

    subgraph Domain["Domain Layer"]
        Mobility[Mobility]
        Rental[Rental]
        Wallet[Wallet & Billing]
        Events[Domain Events]
    end

    subgraph Infrastructure["Infrastructure Layer"]
        DB[(PostgreSQL)]
        Outbox[Transactional Outbox]
        MQ[(RabbitMQ)]
        Cache[(Redis)]
    end

    Client --> API
    API --> Commands
    API --> Queries
    Commands --> Handlers
    Queries --> Handlers
    Handlers --> Mobility
    Handlers --> Rental
    Handlers --> Wallet
    Mobility --> Events
    Rental --> Events
    Wallet --> Events
    Handlers --> DB
    Events --> Outbox
    Outbox --> MQ
    Handlers --> Cache
```

### 6.2. Mobility Management

Responsable de la infraestructura física y lógica del sistema.

Conceptos principales:

- Bike.
- Station.
- BikeAvailability.
- BikeMaintenance.

Responsabilidades:

- Gestionar bicicletas.
- Gestionar estaciones.
- Controlar capacidad.
- Gestionar estados.
- Informar sobre disponibilidad.

### 6.3. Rental Management

Responsable del ciclo de vida de los alquileres.

Conceptos principales:

- Trip.
- Tariff.
- UnlockCredential.
- TripDuration.
- TripCost.

Responsabilidades:

- Iniciar viajes.
- Validar condiciones de alquiler.
- Aplicar tarifas.
- Finalizar viajes.
- Calcular importes.

### 6.4. Wallet & Billing

Responsable de la gestión económica.

Conceptos principales:

- Wallet.
- Money.
- LedgerEntry.
- WalletReservation.

Responsabilidades:

- Gestionar saldo.
- Reservar cantidades.
- Capturar importes.
- Liberar cantidades.
- Registrar movimientos económicos.

## 7. Principales decisiones de diseño

### 7.1. PostgreSQL como fuente de verdad

PostgreSQL será la autoridad sobre el estado de bicicletas, estaciones, viajes y monederos.

Redis no se utilizará para tomar decisiones críticas de negocio.

### 7.2. Monedero basado en ledger

Los movimientos económicos serán inmutables.

No se modificará el historial para corregir operaciones anteriores. Se registrarán nuevos movimientos cuando sea necesario.

El saldo disponible y el saldo reservado se mantendrán de forma transaccional y coherente con el ledger.

### 7.3. Dinero en unidades menores

No se utilizarán números de coma flotante para importes monetarios.

Los importes se representarán mediante unidades menores enteras y un Value Object `Money`.

### 7.4. Concurrencia en PostgreSQL

Las operaciones críticas utilizarán transacciones, restricciones de integridad, bloqueos y actualizaciones condicionales.

Se protegerán especialmente:

- El alquiler de una misma bicicleta por varios usuarios.
- Los viajes activos duplicados.
- La capacidad de las estaciones.
- Las reservas de saldo.
- Las capturas económicas.

### 7.5. Tarifa congelada

Cada viaje conservará la tarifa aplicada en el momento de su inicio.

Un cambio posterior en la configuración de tarifas no modificará el coste de un viaje que ya esté en curso.

### 7.6. Idempotencia

Las operaciones críticas podrán reintentarse sin duplicar sus efectos.

Se utilizarán identificadores de operación y restricciones de persistencia adecuadas.

## 8. Eventos y procesamiento asíncrono

Se utilizarán eventos para comunicar hechos relevantes del dominio.

Eventos iniciales:

| Evento | Descripción |
|---|---|
| `TripStarted` | Viaje iniciado |
| `TripCompleted` | Viaje finalizado |
| `BikeMarkedForMaintenance` | Bicicleta enviada a mantenimiento |
| `WalletCredited` | Monedero recargado |

### 8.1. Transactional Outbox

La aplicación utilizará el patrón Transactional Outbox.

La modificación de negocio y el registro del evento pendiente se realizarán dentro de una misma transacción de PostgreSQL.

Un publicador independiente enviará los eventos a RabbitMQ.

```mermaid
sequenceDiagram
    participant App as Application
    participant DB as PostgreSQL
    participant Outbox
    participant MQ as RabbitMQ
    participant Consumer

    App->>DB: Begin transaction
    App->>DB: Update business state
    App->>Outbox: Insert pending event
    App->>DB: Commit
    Outbox->>MQ: Publish event
    MQ->>Consumer: Deliver message
    Consumer->>Consumer: Idempotent processing
```

### 8.2. Garantías de mensajería

- Entrega al menos una vez.
- Consumidores idempotentes.
- Reintentos controlados.
- Identificadores únicos de eventos.
- Tratamiento de mensajes fallidos.
- Contratos de eventos documentados.

No se asumirá entrega exactamente una vez.

## 9. Redis y caché

Redis se utilizará para mejorar las consultas de disponibilidad.

Información potencialmente cacheable:

- Disponibilidad por estación.
- Datos públicos de estaciones.
- Información resumida para el mapa.

Características:

- TTL limitado.
- Estrategia cache-aside.
- Invalidación o actualización mediante eventos.
- Reconstrucción desde PostgreSQL.
- Tolerancia a fallos.

Redis no decidirá si una bicicleta puede alquilarse ni si una estación puede aceptar una devolución.

## 10. API REST

La API propuesta inicialmente incluye:

### Autenticación

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/auth/register` | Registro |
| POST | `/api/auth/login` | Autenticación |

### Estaciones

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/stations` | Listado |
| GET | `/api/stations/{id}` | Detalle |
| GET | `/api/stations/{id}/availability` | Disponibilidad |

### Viajes

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/trips` | Iniciar viaje |
| POST | `/api/trips/{id}/finish` | Finalizar viaje |
| GET | `/api/trips/active` | Viaje activo |
| GET | `/api/trips/history` | Historial |

### Monedero

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/wallet` | Saldo |
| GET | `/api/wallet/movements` | Movimientos |
| POST | `/api/wallet/top-ups` | Recarga simulada |

Los contratos definitivos se establecerán durante la implementación.

## 11. Estructura del proyecto

La siguiente estructura es una propuesta inicial y podrá ajustarse durante la configuración de Symfony:

```text
src/
├── Mobility/
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
├── Rental/
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
├── Wallet/
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
└── Shared/
    ├── Domain/
    ├── Application/
    └── Infrastructure/

config/
migrations/
tests/
├── Unit/
├── Integration/
└── Functional/

docker/
docs/
├── adr/
├── architecture/
└── diagrams/
```

### Principios de organización

- El dominio no dependerá del framework.
- Los módulos tendrán límites claros.
- No se compartirán entidades entre contextos.
- Los servicios de aplicación coordinarán los casos de uso.
- Los adaptadores implementarán los puertos.
- `Shared` contendrá únicamente conceptos realmente compartidos.
- No se permitirán dependencias circulares.

## 12. Instalación y ejecución

Los siguientes comandos describen la interfaz de desarrollo prevista. Se ajustarán a los archivos reales del repositorio cuando estén implementados.

### Requisitos

- PHP en la versión objetivo compatible.
- Composer.
- Docker.
- Docker Compose.
- Git.
- Node.js y npm para el frontend.

### Clonar el repositorio

```bash
git clone <repository-url>
cd bicipola
```

### Levantar los servicios

```bash
docker compose up -d
```

### Instalar dependencias

```bash
composer install
```

### Ejecutar migraciones

```bash
php bin/console doctrine:migrations:migrate
```

### Ejecutar pruebas

```bash
vendor/bin/pest
```

Si se utiliza PHPUnit directamente:

```bash
vendor/bin/phpunit
```

### Ejecutar análisis estático

```bash
vendor/bin/phpstan analyse
```

### Ejecutar ECS

```bash
vendor/bin/ecs check
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

**Importante:** los comandos y scripts definitivos se documentarán una vez creados. No deben considerarse implementados únicamente por aparecer aquí.

## 13. Testing y calidad

La estrategia de pruebas tendrá tres niveles principales.

### 13.1. Unit Testing

Se probarán:

- Value Objects.
- Entidades.
- Agregados.
- Servicios de dominio.
- Reglas tarifarias.
- Cálculos económicos.
- Transiciones de estado.
- Invariantes del monedero.

Estas pruebas no dependerán de servicios externos.

### 13.2. Integration Testing

Se probarán:

- Adaptadores de persistencia.
- Repositorios.
- Transacciones.
- Outbox.
- RabbitMQ.
- Redis.
- Consultas CQRS.

Las pruebas que dependan de PostgreSQL se ejecutarán contra PostgreSQL real.

### 13.3. Functional Testing

Se probarán los flujos completos:

- Registro y autenticación.
- Inicio de viaje.
- Finalización.
- Saldo insuficiente.
- Bicicleta no disponible.
- Estación sin capacidad.
- Reintentos.
- Operaciones duplicadas.
- Concurrencia.

### 13.4. Controles automatizados

La pipeline de CI incluirá progresivamente:

- Instalación de dependencias.
- Validación de Composer.
- Tests.
- PHPStan.
- ECS.
- Construcción de imágenes Docker cuando corresponda.

Los criterios de calidad se configurarán de manera explícita y se harán más estrictos conforme avance el proyecto.

## 14. Desarrollo asistido por IA

El proyecto utilizará CodelyTV Agent Harness como parte del flujo de trabajo.

El objetivo es demostrar un uso profesional de agentes de IA, no delegar indiscriminadamente la implementación.

### Flujo de trabajo

```mermaid
flowchart TD
    Requirement[Requisito]
    Research[Investigación]
    Plan[Plan de implementación]
    Tasks[División en tareas]
    Agents[Implementación asistida]
    Review[Revisión técnica]
    Tests[Pruebas y análisis]
    Diff[Revisión del diff]
    Commit[Conventional Commit]
    PR[Pull Request]

    Requirement --> Research
    Research --> Plan
    Plan --> Tasks
    Tasks --> Agents
    Agents --> Review
    Review --> Tests
    Tests --> Diff
    Diff --> Commit
    Commit --> PR
```

### Principios de trabajo

- Investigar antes de modificar.
- Planificar antes de implementar.
- Dividir las tareas.
- Proporcionar contexto suficiente.
- Definir criterios de aceptación.
- Revisar los cambios.
- Ejecutar pruebas y análisis.
- Revisar el diff.
- Mantener commits pequeños.
- Documentar decisiones relevantes.

Los nombres de skills y comandos concretos se incorporarán cuando se hayan verificado contra la versión del Agent Harness utilizada.

### Conventional Commits

Ejemplos:

```text
feat: add trip initiation
feat: implement wallet reservations
fix: prevent duplicate trip completion
test: add wallet concurrency tests
refactor: isolate rental domain
docs: document rental architecture
chore: configure phpstan
```

## 15. ADRs

Las decisiones arquitectónicas se documentarán mediante Architecture Decision Records.

| ADR | Decisión | Estado |
|---|---|---|
| ADR-001 | Monolito modular | Accepted |
| ADR-002 | Arquitectura Hexagonal | Accepted |
| ADR-003 | PostgreSQL como fuente de verdad | Accepted |
| ADR-004 | Ledger económico inmutable | Accepted |
| ADR-005 | Dinero en unidades menores enteras | Accepted |
| ADR-006 | Concurrencia protegida en PostgreSQL | Accepted |
| ADR-007 | Transactional Outbox | Accepted |
| ADR-008 | RabbitMQ para mensajería | Accepted |
| ADR-009 | Redis como caché | Accepted |
| ADR-010 | Tarifa congelada al inicio del viaje | Accepted |
| ADR-011 | Integración con cerraduras IoT | Deferred |
| ADR-012 | Pasarela de pagos real | Deferred |
| ADR-013 | Geofencing | Deferred |
| ADR-014 | Redistribución inteligente | Deferred |
| ADR-015 | Predicción de demanda | Deferred |
| ADR-016 | Aplicación móvil nativa | Deferred |

## 16. Roadmap

### MVP

- [x] Definición inicial del alcance.
- [ ] Infraestructura Docker.
- [ ] Modelo de dominio.
- [ ] Persistencia PostgreSQL.
- [ ] Gestión de bicicletas y estaciones.
- [ ] Gestión de viajes.
- [ ] Monedero y ledger.
- [ ] Control de concurrencia.
- [ ] Transactional Outbox.
- [ ] RabbitMQ.
- [ ] Redis.
- [ ] API REST.
- [ ] Frontend mínimo.
- [ ] Testing y calidad.
- [ ] Documentación y demo.

### Evoluciones futuras

- Integración con cerraduras IoT.
- Aplicación móvil.
- Pagos reales.
- Geofencing.
- Tarifas dinámicas.
- Bonificaciones.
- Redistribución inteligente.
- Predicción de demanda.
- Notificaciones push.
- Integración municipal.

## 17. Alcance y limitaciones

BiciPola es un proyecto de portfolio y una simulación funcional de un sistema de bicicletas compartidas.

No representa una plataforma municipal lista para producción.

En particular:

- No controla bicicletas físicas.
- No integra cerraduras reales.
- No procesa pagos reales.
- No garantiza disponibilidad física de bicicletas.
- No implementa optimización de flotas.
- No incluye una aplicación móvil nativa.

Estas limitaciones son deliberadas para mantener un alcance controlado y dedicar el esfuerzo a los aspectos de backend que se quieren demostrar.

## 18. Licencia

La licencia del proyecto se definirá en el repositorio.

---

**BiciPola:** un proyecto centrado en modelado de dominio, consistencia transaccional, concurrencia y arquitectura backend mantenible.