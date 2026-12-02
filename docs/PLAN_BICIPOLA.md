# BiciPola — Plan de desarrollo

> Plan de implementación de BiciPola, una plataforma backend para la gestión de un sistema municipal de bicicletas compartidas.

## 1. Objetivo del proyecto

BiciPola es una aplicación para gestionar un sistema de bicicletas compartidas que permite a los usuarios iniciar y finalizar viajes entre diferentes estaciones, utilizando una credencial de desbloqueo y un monedero virtual.

El proyecto está concebido como una demostración práctica de arquitectura backend profesional con PHP y Symfony, aplicando Domain-Driven Design, Arquitectura Hexagonal y CQRS.

El objetivo no es construir únicamente una API CRUD, sino resolver problemas reales de dominio y consistencia:

- Gestión del ciclo de vida de bicicletas y estaciones.
- Inicio y finalización de alquileres.
- Cálculo de tarifas.
- Gestión de saldo disponible y saldo reservado.
- Registro de movimientos económicos.
- Control de concurrencia.
- Comunicación mediante eventos de dominio e integración.
- Procesamiento asíncrono con RabbitMQ.
- Uso de Redis para información de consulta.
- Persistencia transaccional con PostgreSQL.
- Automatización de calidad y pruebas.
- Uso de agentes de IA mediante un flujo de trabajo estructurado.

El alcance se limita a un MVP funcional y demostrable. No se pretende construir una plataforma municipal completa ni integrar hardware real.

## 2. Alcance funcional del MVP

### 2.1. Usuarios

- Registro de usuarios.
- Autenticación.
- Consulta del perfil.
- Consulta del historial de viajes.
- Consulta del viaje activo.

### 2.2. Estaciones

- Registro y consulta de estaciones.
- Ubicación geográfica mediante coordenadas.
- Capacidad máxima.
- Consulta de bicicletas disponibles.
- Consulta de plazas libres.
- Visualización de estaciones en un mapa.

### 2.3. Bicicletas

- Identificación única.
- Asociación a una estación cuando está disponible.
- Estados de disponibilidad.
- Control de bicicletas en mantenimiento.
- Consulta de información y estado.

Estados iniciales propuestos:

- `AVAILABLE`
- `IN_USE`
- `MAINTENANCE`

### 2.4. Alquileres

- Inicio de un viaje mediante una credencial de desbloqueo.
- Selección de una bicicleta disponible.
- Validación del usuario.
- Validación del saldo.
- Reserva del importe máximo o de una cantidad previamente definida.
- Registro de la tarifa aplicada al viaje.
- Finalización del viaje en otra estación.
- Cálculo del importe definitivo.
- Liquidación del viaje.
- Consulta de viajes anteriores.

### 2.5. Monedero

- Consulta del saldo.
- Consulta de movimientos.
- Registro de recargas simuladas.
- Reserva de saldo al iniciar un viaje.
- Captura del importe correspondiente al finalizarlo.
- Liberación del saldo no utilizado.

No se integrarán proveedores de pago reales en el MVP.

### 2.6. Disponibilidad

- Consulta de estaciones.
- Número de bicicletas disponibles.
- Número de plazas libres.
- Actualización de la información mediante eventos.
- Uso de Redis como caché de lectura.

PostgreSQL será siempre la fuente de verdad.

## 3. Fuera del alcance del MVP

Las siguientes funcionalidades se documentarán como posibles evoluciones, pero no formarán parte de las 14 jornadas:

- Integración con cerraduras físicas.
- Desbloqueo mediante Bluetooth, NFC o códigos QR físicos.
- Aplicación móvil nativa.
- Integración con pasarelas de pago.
- Geofencing.
- Tarifas dinámicas.
- Bonificaciones y descuentos complejos.
- Redistribución automática de bicicletas.
- Predicción de demanda.
- Notificaciones push.
- Integración con sistemas municipales.
- Gestión avanzada de mantenimiento.
- Microservicios.
- Kubernetes.
- Infraestructura cloud compleja.

El objetivo es demostrar profundidad técnica sin dispersar el esfuerzo.

## 4. Stack tecnológico

| Área | Tecnología | Responsabilidad |
|---|---|---|
| Lenguaje | PHP 8.6 | Lenguaje principal, sujeto a disponibilidad y compatibilidad reales |
| Framework | Symfony | Framework de aplicación |
| Arquitectura | Hexagonal | Separación entre dominio, aplicación e infraestructura |
| Diseño de dominio | DDD | Modelado de reglas y límites del dominio |
| Patrón de consultas | CQRS | Separación de operaciones de lectura y escritura |
| Base de datos | PostgreSQL | Fuente de verdad |
| Mensajería | RabbitMQ | Procesamiento asíncrono |
| Caché | Redis | Optimización de consultas |
| Contenedores | Docker | Entorno reproducible |
| Análisis estático | PHPStan | Detección de errores estáticos |
| Estilo | ECS | Aplicación de convenciones de código |
| Testing | Pest o PHPUnit | Pruebas unitarias y de integración |
| Frontend | React + Vite | Interfaz mínima |
| Mapas | Leaflet | Visualización de estaciones |
| CI | GitHub Actions | Validación automatizada |
| Control de versiones | Git | Historial y colaboración |
| Flujo de IA | CodelyTV Agent Harness | Planificación e implementación asistida por agentes |

**Nota sobre versiones:** las versiones concretas de PHP, Symfony y las dependencias se fijarán al iniciar el repositorio, comprobando previamente su disponibilidad, compatibilidad y soporte. No se deben asumir versiones futuras como instalables por el mero hecho de estar mencionadas en este documento.

## 5. Arquitectura

Se utilizará un **monolito modular** con Arquitectura Hexagonal.

No se crearán microservicios. La separación se realizará mediante módulos y límites explícitos entre contextos.

### 5.1. Bounded Contexts

Se proponen tres contextos principales.

#### Mobility Management

Responsable de la infraestructura de movilidad.

Conceptos principales:

- Bike.
- Station.
- BikeAvailability.
- BikeMaintenance.

Responsabilidades:

- Gestionar bicicletas.
- Gestionar estaciones.
- Controlar la capacidad de las estaciones.
- Gestionar los estados de las bicicletas.
- Informar sobre la disponibilidad.

#### Rental Management

Responsable del ciclo de vida de los viajes.

Conceptos principales:

- Trip.
- Tariff.
- UnlockCredential.
- TripDuration.
- TripCost.

Responsabilidades:

- Validar el inicio de un viaje.
- Comprobar la disponibilidad de bicicletas.
- Aplicar las tarifas.
- Gestionar viajes activos.
- Finalizar viajes.
- Calcular el coste definitivo.

#### Wallet & Billing

Responsable del monedero y de los movimientos económicos.

Conceptos principales:

- Wallet.
- Money.
- LedgerEntry.
- WalletReservation.

Responsabilidades:

- Consultar el saldo.
- Reservar saldo.
- Capturar importes.
- Liberar reservas.
- Registrar movimientos.
- Mantener la trazabilidad económica.

### 5.2. Diagrama de arquitectura

```mermaid
flowchart TB
    Client[Cliente web]
    API[API REST - Symfony]

    subgraph Application["Capa de aplicación"]
        Commands[Commands]
        Queries[Queries]
        Handlers[Application Handlers]
    end

    subgraph Domain["Dominio"]
        Mobility[Mobility Management]
        Rental[Rental Management]
        Wallet[Wallet & Billing]
        Events[Domain Events]
    end

    subgraph Infrastructure["Infraestructura"]
        PostgreSQL[(PostgreSQL)]
        RabbitMQ[(RabbitMQ)]
        Redis[(Redis)]
        Outbox[Outbox]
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
    Handlers --> PostgreSQL
    Events --> Outbox
    Outbox --> RabbitMQ
    Handlers --> Redis
```

### 5.3. Reglas de arquitectura

- El dominio no dependerá de Symfony.
- El dominio no dependerá de Doctrine.
- El dominio no conocerá RabbitMQ ni Redis.
- Los casos de uso estarán en la capa de aplicación.
- Los puertos definirán las dependencias necesarias.
- Los adaptadores implementarán los puertos.
- Los controladores HTTP serán adaptadores de entrada.
- Los repositorios de persistencia serán adaptadores de salida.
- Los consumidores de mensajes serán adaptadores de entrada.
- La infraestructura no contendrá reglas de negocio.
- Las consultas no deberán modificar el estado del dominio.

## 6. Modelo de dominio e invariantes

Las invariantes son condiciones que deben cumplirse independientemente del punto de entrada de la operación.

### 6.1. Bicicletas y estaciones

1. Una bicicleta disponible debe estar asociada a una estación.
2. Una bicicleta en uso no debe estar asociada a una estación.
3. Una bicicleta en mantenimiento no puede iniciar un alquiler.
4. Una bicicleta no puede participar en dos viajes activos.
5. Una estación no puede superar su capacidad máxima.
6. Una estación no puede recibir una bicicleta si no tiene plazas disponibles.

### 6.2. Viajes

1. Un usuario no puede tener más de un viaje activo.
2. Una bicicleta no puede tener más de un viaje activo.
3. Un viaje debe tener una bicicleta y un usuario válidos.
4. Un viaje debe conservar la tarifa aplicada en el momento de su inicio.
5. Un viaje finalizado no puede volver a finalizarse.
6. La finalización debe registrar la estación de destino.
7. El instante de finalización no puede ser anterior al inicio.

### 6.3. Monedero

1. El saldo no puede quedar negativo.
2. Una reserva no puede superar el saldo disponible.
3. Una reserva solo puede capturarse o liberarse según las transiciones permitidas.
4. Una captura no puede superar el importe reservado.
5. Un movimiento económico registrado no se modifica ni se elimina.
6. Cada operación económica debe poder identificarse y auditarse.

### 6.4. Representación del dinero

Los importes se representarán mediante unidades menores enteras.

Por ejemplo:

- 1 euro = 100 céntimos.
- 3,50 euros = 350 céntimos.

No se utilizarán números de coma flotante para representar importes monetarios.

Se creará un Value Object `Money` que encapsule:

- Importe.
- Moneda.
- Operaciones permitidas.
- Validaciones.
- Comparaciones.

El MVP utilizará una única moneda, pero el modelo no debería depender de operaciones con `float`.

## 7. Gestión del monedero y consistencia económica

Esta es una de las partes más importantes del proyecto.

No se resolverá el monedero mediante una simple columna `balance` que se modifica sin trazabilidad.

Se utilizará un registro inmutable de movimientos económicos.

### 7.1. Conceptos

- Saldo disponible: importe que el usuario puede utilizar.
- Saldo reservado: importe comprometido para operaciones pendientes.
- Saldo total: suma del saldo disponible y reservado.
- Ledger: registro inmutable de movimientos.
- Reserva: compromiso temporal de saldo.
- Captura: consumo definitivo de una parte de la reserva.
- Liberación: devolución del importe reservado que no se ha consumido.

### 7.2. Ejemplo de operación

Un usuario dispone de 20 euros.

Al iniciar un viaje se reservan 5 euros.

| Concepto | Antes | Después |
|---|---:|---:|
| Saldo disponible | 20,00 € | 15,00 € |
| Saldo reservado | 0,00 € | 5,00 € |
| Saldo total | 20,00 € | 20,00 € |

El viaje finaliza y cuesta 3,20 euros.

Se capturan 3,20 euros y se liberan 1,80 euros.

| Concepto | Resultado |
|---|---:|
| Saldo disponible | 16,80 € |
| Saldo reservado | 0,00 € |
| Saldo total | 16,80 € |
| Importe consumido | 3,20 € |

### 7.3. Modelo de movimientos

Se distinguirán los movimientos económicos de las reservas.

Ejemplos de movimientos:

- WalletCredited.
- AmountCaptured.
- ReservationReleased.

Las reservas tendrán su propio identificador y ciclo de vida.

No se modificará el historial económico para simular una operación inversa. Se registrará un nuevo movimiento compensatorio cuando sea necesario.

### 7.4. Idempotencia

Las operaciones económicas deben poder reintentarse sin duplicar movimientos.

Cada operación crítica dispondrá de una clave de idempotencia o identificador de operación.

Un reintento con el mismo identificador debe devolver el resultado ya registrado o reconocer que la operación fue procesada.

No debe producir una segunda captura ni una segunda liberación.

### 7.5. Decisión de consistencia

La modificación del saldo y la escritura de los movimientos correspondientes deben formar parte de una misma transacción de base de datos.

El saldo disponible no se calculará consultando todo el historial del ledger en cada petición. Se mantendrá una proyección transaccional del saldo, cuya coherencia se garantizará junto con los movimientos inmutables.

## 8. Concurrencia y transacciones

Las operaciones de inicio y finalización de un viaje pueden competir entre sí.

Por ejemplo, dos usuarios podrían intentar alquilar la misma bicicleta prácticamente al mismo tiempo.

La aplicación debe impedir que ambas operaciones tengan éxito.

### 8.1. Inicio del viaje

El caso de uso de inicio debe garantizar:

1. El usuario existe y puede alquilar.
2. El usuario no tiene otro viaje activo.
3. La bicicleta existe.
4. La bicicleta está disponible.
5. La bicicleta pertenece a una estación.
6. La credencial es válida.
7. Existe saldo suficiente.
8. La reserva se registra correctamente.
9. El viaje se crea.
10. La bicicleta pasa a estado `IN_USE`.

Los cambios que requieran consistencia inmediata se ejecutarán dentro de una transacción.

La protección frente a concurrencia se realizará mediante bloqueos adecuados, restricciones únicas y actualizaciones condicionales en PostgreSQL.

### 8.2. Finalización del viaje

El caso de uso de finalización debe garantizar:

1. El viaje existe.
2. El viaje está activo.
3. La estación de destino existe.
4. La estación dispone de capacidad.
5. Se calcula el importe definitivo.
6. Se captura el importe correspondiente.
7. Se libera el importe restante.
8. Se finaliza el viaje.
9. La bicicleta vuelve a estar disponible.
10. La bicicleta queda asociada a la estación de destino.

La operación debe ser atómica respecto a las modificaciones que deben mantenerse consistentes.

### 8.3. Bloqueos

Se definirán estrategias explícitas para evitar:

- Doble alquiler.
- Doble finalización.
- Sobrecarga de una estación.
- Doble captura.
- Reservas superiores al saldo disponible.

Cuando una operación necesite bloquear varios recursos, se establecerá un orden determinista de adquisición de bloqueos para reducir el riesgo de deadlocks.

### 8.4. Pruebas de concurrencia

Se probarán escenarios reales contra PostgreSQL:

- Dos usuarios intentando alquilar la misma bicicleta.
- Un usuario intentando iniciar dos viajes.
- Dos bicicletas intentando ocupar la última plaza de una estación.
- Dos peticiones simultáneas de finalización.
- Reintentos de operaciones económicas.

SQLite no será suficiente para validar estos escenarios, ya que el comportamiento de concurrencia y bloqueo no es equivalente al de PostgreSQL.

## 9. Eventos y mensajería

Se utilizará RabbitMQ para procesar de forma asíncrona operaciones que no necesiten formar parte de la transacción principal.

### 9.1. Eventos iniciales

| Evento | Descripción |
|---|---|
| `TripStarted` | Se ha iniciado un viaje |
| `TripCompleted` | Se ha finalizado un viaje |
| `BikeMarkedForMaintenance` | Una bicicleta pasa a mantenimiento |
| `WalletCredited` | Se ha registrado una recarga |

Los eventos representan hechos que ya han sucedido.

No deben confundirse con comandos, que representan solicitudes para ejecutar una operación.

### 9.2. Transactional Outbox

No se publicarán mensajes directamente en RabbitMQ dentro de una transacción de negocio sin un mecanismo de consistencia.

Se utilizará el patrón Transactional Outbox.

La operación de negocio y la inserción del evento en la tabla outbox se realizarán dentro de la misma transacción de PostgreSQL.

Un proceso independiente publicará los mensajes pendientes en RabbitMQ.

```mermaid
sequenceDiagram
    participant API
    participant DB as PostgreSQL
    participant Outbox
    participant Publisher
    participant MQ as RabbitMQ
    participant Consumer

    API->>DB: Iniciar transacción
    API->>DB: Modificar estado del dominio
    API->>Outbox: Insertar evento pendiente
    API->>DB: Commit
    Publisher->>Outbox: Buscar eventos pendientes
    Publisher->>MQ: Publicar evento
    MQ->>Consumer: Entregar mensaje
    Consumer->>DB: Procesar idempotentemente
    Consumer->>Outbox: Marcar publicación
```

### 9.3. Garantías

- La entrega de mensajes se considerará al menos una vez.
- Los consumidores serán idempotentes.
- Se contemplarán reintentos.
- Se contemplarán mensajes fallidos.
- Se evitará asumir que RabbitMQ garantiza por sí solo la ejecución exactamente una vez.
- Los eventos incluirán identificadores únicos.
- Se documentarán las versiones de los contratos de eventos.

### 9.4. Posibles consumidores

- Actualización de disponibilidad.
- Invalidación de caché.
- Registro de actividad.
- Actualización de proyecciones de consulta.

La operación crítica de inicio o finalización no dependerá de que una actualización de Redis o una notificación asíncrona haya terminado.

## 10. Redis y disponibilidad

Redis se utilizará para acelerar consultas frecuentes.

No será la fuente de verdad de:

- La disponibilidad real de una bicicleta.
- La capacidad de una estación.
- El estado de un viaje.
- El saldo del monedero.
- Las reservas económicas.

### 10.1. Información cacheable

- Disponibilidad resumida por estación.
- Información pública de estaciones.
- Datos de consulta del mapa.

### 10.2. Estrategia

- Cache-aside para consultas.
- TTL limitado.
- Invalidación o actualización mediante eventos.
- Posibilidad de reconstrucción desde PostgreSQL.
- Tolerancia a fallos de Redis.

La aplicación debe seguir protegiendo las invariantes del dominio aunque Redis esté caído o contenga información desactualizada.

## 11. API REST propuesta

Los endpoints son una propuesta inicial. Los contratos definitivos se documentarán durante la implementación.

### 11.1. Autenticación

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/auth/register` | Registro |
| POST | `/api/auth/login` | Inicio de sesión |

### 11.2. Estaciones

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/stations` | Listado de estaciones |
| GET | `/api/stations/{id}` | Detalle de estación |
| GET | `/api/stations/{id}/availability` | Disponibilidad |

### 11.3. Viajes

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/trips` | Iniciar viaje |
| POST | `/api/trips/{id}/finish` | Finalizar viaje |
| GET | `/api/trips/active` | Consultar viaje activo |
| GET | `/api/trips/history` | Historial de viajes |

### 11.4. Monedero

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/wallet` | Consultar monedero |
| GET | `/api/wallet/movements` | Consultar movimientos |
| POST | `/api/wallet/top-ups` | Recarga simulada |

### 11.5. Criterios de API

- Respuestas HTTP coherentes.
- Validación de entrada.
- Serialización explícita.
- Errores estructurados.
- Paginación donde corresponda.
- Autorización en operaciones privadas.
- Identificadores estables.
- Contratos documentados.
- Claves de idempotencia en operaciones críticas cuando corresponda.

## 12. Frontend mínimo

Se construirá una interfaz sencilla con React, Vite y Leaflet.

El frontend no será el foco del proyecto.

### Funcionalidades

- Login.
- Consulta de estaciones.
- Mapa de estaciones.
- Visualización de bicicletas disponibles.
- Inicio de viaje.
- Finalización de viaje.
- Consulta del viaje activo.
- Consulta del monedero.
- Historial de movimientos.

No se desarrollará un sistema de diseño complejo ni una aplicación móvil.

## 13. Testing y calidad

La calidad debe formar parte del desarrollo desde el primer día.

### 13.1. Pruebas unitarias

Se probarán:

- Value Objects.
- Entidades.
- Agregados.
- Servicios de dominio.
- Políticas de tarifas.
- Cálculo de importes.
- Transiciones de estado.
- Invariantes del monedero.

Estas pruebas no deben necesitar Symfony, PostgreSQL ni RabbitMQ.

### 13.2. Pruebas de integración

Se probarán:

- Adaptadores de persistencia.
- Repositorios.
- Transacciones.
- Outbox.
- Publicación y consumo de mensajes.
- Integración con Redis.
- Consultas CQRS.

### 13.3. Pruebas funcionales

Se probarán los flujos completos a través de la API:

- Registro y autenticación.
- Inicio de viaje.
- Finalización de viaje.
- Saldo insuficiente.
- Bicicleta no disponible.
- Estación sin capacidad.
- Reintentos.
- Operaciones duplicadas.

### 13.4. Herramientas

- Pest o PHPUnit.
- PHPStan.
- ECS.
- Symfony.
- Docker.
- PostgreSQL.
- RabbitMQ.
- Redis.
- GitHub Actions.

### 13.5. Criterios de calidad

- El código debe pasar el análisis estático configurado.
- El código debe respetar las reglas de ECS.
- Las pruebas deben ejecutarse de forma reproducible.
- Las pruebas de integración deben utilizar servicios reales mediante Docker.
- Los errores deben ser observables.
- No se deben silenciar excepciones sin justificación.
- No se deben introducir dependencias de infraestructura en el dominio.
- Los casos de uso deben tener responsabilidades claras.

## 14. Trabajo con CodelyTV Agent Harness

Se utilizará CodelyTV Agent Harness como apoyo al desarrollo.

El objetivo es demostrar que se sabe trabajar con agentes de IA de forma controlada y profesional.

No se delegará el proyecto completo en un único prompt.

### Flujo de trabajo

1. Analizar el requisito.
2. Investigar el contexto existente.
3. Crear un plan de implementación.
4. Dividir el trabajo en tareas pequeñas.
5. Delegar tareas concretas.
6. Revisar los cambios.
7. Ejecutar pruebas.
8. Ejecutar análisis estático.
9. Ejecutar validaciones de arquitectura.
10. Revisar el diff.
11. Corregir problemas.
12. Crear commits convencionales.
13. Crear PR cuando corresponda.
14. Documentar decisiones relevantes.

### Principios

- El agente no sustituye la revisión técnica.
- Los cambios deben ser pequeños y verificables.
- No se aceptará código que no haya sido validado.
- Los agentes deben recibir contexto suficiente.
- Las tareas deben tener criterios de aceptación.
- Las decisiones arquitectónicas deben quedar documentadas.
- Se comprobarán los nombres y capacidades reales de las skills disponibles en el repositorio de Agent Harness antes de incorporarlas al flujo.

### Conventional Commits

Se utilizará una convención similar a:

- `feat: add trip initiation`
- `feat: implement wallet reservations`
- `fix: prevent duplicate trip completion`
- `test: add wallet concurrency tests`
- `refactor: isolate rental domain`
- `docs: document rental architecture`
- `chore: configure phpstan`

## 15. Plan de desarrollo: 14 jornadas

Las jornadas representan unidades de trabajo efectivo, no necesariamente días naturales consecutivos.

El orden puede ajustarse si una dependencia técnica lo requiere, pero no se deben implementar funcionalidades sin haber definido previamente sus reglas de dominio.

### Jornada 1 — Análisis de dominio y reglas de negocio

**Objetivo:** establecer un modelo de dominio coherente antes de empezar a programar.

Tareas:

- Definir el alcance definitivo del MVP.
- Identificar actores y casos de uso.
- Definir los tres bounded contexts.
- Identificar entidades y Value Objects.
- Identificar agregados y sus límites.
- Documentar invariantes.
- Definir estados y transiciones.
- Analizar los flujos de inicio y finalización.
- Definir las reglas económicas del monedero.
- Crear los primeros ADRs.

Entregables:

- Modelo de dominio inicial.
- Diagrama de bounded contexts.
- Diagrama de ciclo de vida del viaje.
- Catálogo de invariantes.
- ADRs iniciales.
- Backlog funcional y técnico.

Criterio de aceptación:

El dominio debe estar suficientemente definido para poder implementar los primeros casos de uso sin inventar reglas de negocio durante la programación.

### Jornada 2 — Infraestructura y esqueleto del proyecto

**Objetivo:** preparar una base técnica reproducible.

Tareas:

- Crear el repositorio.
- Configurar PHP y Symfony.
- Configurar Composer.
- Preparar Docker Compose.
- Incorporar PostgreSQL.
- Incorporar RabbitMQ.
- Incorporar Redis.
- Configurar variables de entorno.
- Configurar PHPStan.
- Configurar ECS.
- Configurar Pest o PHPUnit.
- Preparar GitHub Actions.
- Definir estructura inicial de módulos.

Entregables:

- Proyecto Symfony ejecutable.
- Servicios Docker funcionando.
- Primera pipeline de CI.
- Configuración de calidad.
- Estructura inicial documentada.

Criterio de aceptación:

Un desarrollador debe poder clonar el repositorio y levantar el entorno siguiendo las instrucciones documentadas.

### Jornada 3 — Dominio de movilidad

**Objetivo:** implementar las reglas de bicicletas y estaciones.

Tareas:

- Implementar `Bike`.
- Implementar `Station`.
- Definir estados de bicicleta.
- Implementar transiciones permitidas.
- Implementar reglas de capacidad.
- Definir identificadores.
- Crear Value Objects necesarios.
- Implementar pruebas unitarias.

Entregables:

- Modelo de dominio de movilidad.
- Reglas de estado.
- Pruebas unitarias.

Criterio de aceptación:

No debe ser posible representar mediante operaciones válidas una bicicleta disponible sin estación o una estación por encima de su capacidad.

### Jornada 4 — Dominio de alquiler y tarifas

**Objetivo:** modelar el ciclo de vida de los viajes.

Tareas:

- Implementar `Trip`.
- Implementar `Tariff`.
- Implementar `UnlockCredential`.
- Definir estados del viaje.
- Definir inicio y finalización.
- Definir cálculo de duración.
- Definir cálculo del coste.
- Congelar la tarifa aplicada al inicio.
- Definir reglas de viajes activos.
- Crear pruebas unitarias.

Entregables:

- Modelo de dominio de alquiler.
- Value Objects necesarios.
- Política de cálculo de tarifas.
- Pruebas unitarias.

Criterio de aceptación:

El dominio debe impedir transiciones inválidas y conservar la tarifa aplicable al viaje, sin depender de cambios posteriores en la configuración tarifaria.

### Jornada 5 — Dominio del monedero y ledger

**Objetivo:** implementar la lógica económica.

Tareas:

- Implementar `Money`.
- Implementar `Wallet`.
- Implementar `LedgerEntry`.
- Implementar `WalletReservation`.
- Definir saldo disponible y reservado.
- Implementar reserva.
- Implementar captura.
- Implementar liberación.
- Implementar recarga simulada.
- Definir identificadores de idempotencia.
- Crear pruebas unitarias de operaciones económicas.

Entregables:

- Modelo de dominio del monedero.
- Ledger inmutable.
- Reglas de reservas.
- Pruebas de importes y transiciones.

Criterio de aceptación:

No debe ser posible gastar más saldo del disponible, capturar dos veces una reserva o liberar un importe superior al reservado.

### Jornada 6 — Persistencia y transacciones

**Objetivo:** conectar el dominio con PostgreSQL mediante adaptadores.

Tareas:

- Diseñar las tablas necesarias.
- Implementar migraciones.
- Crear adaptadores de repositorios.
- Definir mapeos de persistencia.
- Configurar transacciones.
- Implementar restricciones de integridad.
- Implementar restricciones para viajes activos.
- Definir bloqueos y orden de adquisición.
- Probar persistencia y recuperación.

Entregables:

- Esquema inicial de PostgreSQL.
- Migraciones.
- Adaptadores de persistencia.
- Pruebas de integración.

Criterio de aceptación:

Las reglas críticas deben estar protegidas tanto en el dominio como mediante mecanismos de consistencia de PostgreSQL cuando corresponda.

### Jornada 7 — Caso de uso de inicio de viaje

**Objetivo:** implementar el flujo completo de alquiler.

Tareas:

- Crear el comando de inicio.
- Implementar su handler.
- Validar el usuario.
- Validar la credencial.
- Validar la bicicleta.
- Comprobar que no existe otro viaje activo.
- Comprobar el saldo.
- Reservar el importe.
- Crear el viaje.
- Cambiar el estado de la bicicleta.
- Ejecutar la operación transaccional.
- Añadir pruebas de integración.
- Añadir pruebas de concurrencia.

Entregables:

- Caso de uso de inicio.
- Pruebas funcionales.
- Pruebas de concurrencia.

Criterio de aceptación:

Dos peticiones concurrentes no pueden iniciar dos viajes con la misma bicicleta ni crear viajes activos duplicados para el mismo usuario.

### Jornada 8 — Caso de uso de finalización y liquidación

**Objetivo:** completar el ciclo económico y operativo del viaje.

Tareas:

- Crear el comando de finalización.
- Validar el viaje activo.
- Validar la estación de destino.
- Comprobar la capacidad disponible.
- Calcular el coste definitivo.
- Capturar el importe.
- Liberar el saldo restante.
- Finalizar el viaje.
- Cambiar el estado de la bicicleta.
- Asociar la bicicleta a la estación de destino.
- Ejecutar la operación transaccional.
- Añadir pruebas de errores y concurrencia.

Entregables:

- Caso de uso de finalización.
- Liquidación del viaje.
- Pruebas funcionales.
- Pruebas de concurrencia.

Criterio de aceptación:

La operación no puede dejar un viaje finalizado con una bicicleta todavía en uso, ni liquidar económicamente dos veces el mismo viaje.

### Jornada 9 — Eventos, Outbox y RabbitMQ

**Objetivo:** introducir comunicación asíncrona fiable.

Tareas:

- Definir contratos de eventos.
- Implementar la tabla outbox.
- Registrar eventos dentro de transacciones.
- Implementar el publicador.
- Configurar RabbitMQ.
- Definir exchanges y colas.
- Implementar consumidores.
- Añadir identificadores de evento.
- Añadir deduplicación.
- Definir reintentos.
- Definir tratamiento de mensajes fallidos.
- Añadir pruebas de integración.

Entregables:

- Transactional Outbox.
- Publicador.
- Consumidores iniciales.
- Contratos de eventos.
- Pruebas de idempotencia.

Criterio de aceptación:

Una operación de negocio confirmada debe conservar su evento pendiente de publicación aunque RabbitMQ no esté disponible en ese momento.

### Jornada 10 — API REST y CQRS

**Objetivo:** exponer los casos de uso y consultas.

Tareas:

- Crear controladores HTTP.
- Crear DTOs de entrada.
- Implementar validaciones.
- Implementar comandos.
- Implementar consultas.
- Definir respuestas.
- Definir errores.
- Implementar autenticación.
- Implementar autorización.
- Documentar endpoints.
- Añadir pruebas funcionales.

Entregables:

- API REST inicial.
- Consultas y comandos separados.
- Documentación de API.
- Pruebas funcionales.

Criterio de aceptación:

La API debe exponer los flujos principales sin introducir reglas de negocio en los controladores.

### Jornada 11 — Redis y disponibilidad

**Objetivo:** optimizar las consultas de estaciones y bicicletas.

Tareas:

- Definir claves de caché.
- Implementar consultas cacheables.
- Configurar TTL.
- Implementar invalidación o actualización.
- Integrar consumidores de eventos.
- Definir comportamiento ante caída de Redis.
- Probar consistencia eventual.
- Verificar que las operaciones críticas no confían en Redis.

Entregables:

- Adaptador Redis.
- Consultas optimizadas.
- Política de caché.
- Pruebas de integración.

Criterio de aceptación:

La aplicación debe poder seguir aplicando las reglas de negocio cuando Redis no esté disponible o sus datos estén desactualizados.

### Jornada 12 — Frontend mínimo

**Objetivo:** construir una interfaz demostrable para los flujos principales.

Tareas:

- Crear aplicación React.
- Configurar Vite.
- Configurar Leaflet.
- Crear login.
- Crear vista de estaciones.
- Crear mapa.
- Mostrar disponibilidad.
- Implementar inicio de viaje.
- Implementar finalización.
- Mostrar viaje activo.
- Mostrar monedero e historial.

Entregables:

- Frontend mínimo.
- Mapa de estaciones.
- Flujos principales conectados con la API.

Criterio de aceptación:

Una persona debe poder realizar una demostración completa del ciclo de alquiler desde la interfaz.

### Jornada 13 — Robustez, calidad y observabilidad

**Objetivo:** reforzar el comportamiento ante errores y asegurar la calidad técnica.

Tareas:

- Ejecutar todas las pruebas.
- Completar casos límite.
- Revisar transacciones.
- Revisar concurrencia.
- Revisar idempotencia.
- Revisar tratamiento de errores.
- Ajustar PHPStan.
- Ajustar ECS.
- Revisar logs.
- Revisar configuración Docker.
- Revisar GitHub Actions.
- Revisar dependencias.
- Corregir problemas detectados.

Entregables:

- Suite de pruebas consolidada.
- Análisis estático satisfactorio.
- Pipeline estable.
- Logs útiles.
- Correcciones de robustez.

Criterio de aceptación:

Los flujos críticos deben estar cubiertos por pruebas y la pipeline debe validar automáticamente los controles de calidad establecidos.

### Jornada 14 — Documentación y demo final

**Objetivo:** preparar el proyecto para que pueda ser evaluado por otra persona.

Tareas:

- Completar README.
- Completar diagramas.
- Revisar ADRs.
- Documentar arquitectura.
- Documentar instalación.
- Documentar decisiones de dominio.
- Documentar eventos.
- Documentar API.
- Añadir datos de demostración.
- Preparar escenario de demo.
- Revisar historial de commits.
- Revisar PRs.
- Revisar backlog futuro.

Entregables:

- README completo.
- ADRs.
- Diagramas.
- Instrucciones reproducibles.
- Escenario de demostración.
- Roadmap.

Criterio de aceptación:

Un desarrollador externo debe poder comprender el proyecto, levantarlo y ejecutar el escenario de demostración siguiendo la documentación.

## 16. Decisiones arquitectónicas iniciales (ADR)

Los siguientes ADRs se proponen como decisiones iniciales. Se formalizarán individualmente en el repositorio.

| ADR | Decisión | Estado inicial |
|---|---|---|
| ADR-001 | Monolito modular | Accepted |
| ADR-002 | Arquitectura Hexagonal | Accepted |
| ADR-003 | PostgreSQL como fuente de verdad | Accepted |
| ADR-004 | Ledger económico inmutable | Accepted |
| ADR-005 | Importes en unidades menores enteras | Accepted |
| ADR-006 | Concurrencia protegida en PostgreSQL | Accepted |
| ADR-007 | Transactional Outbox | Accepted |
| ADR-008 | RabbitMQ para mensajería asíncrona | Accepted |
| ADR-009 | Redis como caché, no como fuente de verdad | Accepted |
| ADR-010 | Tarifa congelada al inicio del viaje | Accepted |
| ADR-011 | Integración con cerraduras IoT | Deferred |
| ADR-012 | Pasarela de pagos real | Deferred |
| ADR-013 | Geofencing | Deferred |
| ADR-014 | Redistribución inteligente | Deferred |
| ADR-015 | Predicción de demanda | Deferred |
| ADR-016 | Aplicación móvil nativa | Deferred |

## 17. Estructura de directorios propuesta

La estructura exacta se ajustará al esqueleto de Symfony y a las decisiones de organización que se validen durante la primera jornada.

Una posible organización:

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
```

Principios:

- Cada módulo mantiene sus propias responsabilidades.
- No se crearán dependencias circulares.
- `Shared` no será un cajón de sastre.
- No se compartirán entidades entre bounded contexts.
- La comunicación entre módulos será explícita.
- Las dependencias se orientarán hacia el dominio.

## 18. Criterios de finalización del MVP

BiciPola se considerará terminado cuando:

- Un usuario pueda registrarse y autenticarse.
- Existan estaciones y bicicletas de demostración.
- Se pueda consultar su disponibilidad.
- Un usuario pueda iniciar un viaje.
- No pueda alquilarse una bicicleta dos veces.
- No pueda iniciarse más de un viaje por usuario.
- Se reserve saldo correctamente.
- Se pueda finalizar un viaje en otra estación.
- Se calcule la tarifa correctamente.
- Se liquide el viaje sin duplicar movimientos.
- Se libere el saldo no consumido.
- Se registren los eventos.
- El Outbox publique los eventos mediante RabbitMQ.
- Los consumidores sean idempotentes.
- Redis se utilice para consultas no críticas.
- Existan pruebas unitarias, de integración y funcionales.
- PHPStan y ECS estén configurados.
- Docker permita levantar el entorno.
- GitHub Actions ejecute las validaciones.
- La documentación permita reproducir la demo.

## 19. Filosofía de implementación

El proyecto debe demostrar criterio técnico, no acumulación de tecnologías.

Las prioridades serán:

1. Reglas de negocio correctas.
2. Consistencia de los datos.
3. Límites de dominio claros.
4. Diseño mantenible.
5. Pruebas relevantes.
6. Integración asíncrona fiable.
7. Calidad automatizada.
8. Documentación profesional.
9. Interfaz mínima y funcional.

La arquitectura debe resolver problemas reales del proyecto. No se introducirán patrones, capas o herramientas únicamente para aumentar la complejidad aparente.

El resultado esperado es un backend sólido, entendible y defendible técnicamente en una entrevista.