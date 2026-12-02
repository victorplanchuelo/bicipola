# Contexto general — BiciPola y EcoRoute

> Documento de referencia para desarrollar dos proyectos backend de portfolio de forma secuencial, aprovechando los aprendizajes del primero sin introducir acoplamiento innecesario entre ambos.

## 1. Objetivo general

Se desarrollarán dos proyectos backend independientes:

1. **BiciPola:** sistema de gestión de bicicletas compartidas.
2. **EcoRoute:** sistema de monitorización de contenedores y gestión de recogida de residuos urbanos.

Los dos proyectos tienen un objetivo común: demostrar conocimientos de ingeniería backend mediante aplicaciones realistas, con reglas de negocio, arquitectura mantenible, persistencia fiable, procesamiento asíncrono y pruebas automatizadas.

No se pretende construir dos aplicaciones excesivamente complejas.

Se busca demostrar capacidad para:

- Analizar un problema.
- Identificar reglas de negocio.
- Diseñar un dominio.
- Definir límites arquitectónicos.
- Implementar casos de uso.
- Gestionar persistencia y concurrencia.
- Diseñar APIs.
- Procesar eventos.
- Escribir pruebas.
- Automatizar controles de calidad.
- Documentar decisiones.
- Trabajar con agentes de IA de manera profesional.

## 2. Estrategia de desarrollo

Los proyectos se desarrollarán de forma secuencial.

**Orden establecido:**

1. BiciPola.
2. Revisión de aprendizajes y reutilización.
3. EcoRoute.

No se desarrollarán simultáneamente.

### Fase 1 — BiciPola

BiciPola será el primer proyecto.

Se utilizará para establecer una forma de trabajo, validar el stack y adquirir experiencia práctica con:

- Symfony.
- PHP.
- Arquitectura Hexagonal.
- DDD.
- CQRS.
- PostgreSQL.
- RabbitMQ.
- Redis.
- Docker.
- Testing.
- PHPStan.
- ECS.
- GitHub Actions.
- CodelyTV Agent Harness.

El proyecto tendrá su propio repositorio y configuración.

### Fase 2 — Revisión de aprendizajes

Una vez finalizado el MVP de BiciPola, se realizará una revisión técnica.

Se identificarán:

- Configuraciones que funcionan bien.
- Patrones de implementación repetibles.
- Convenciones útiles.
- Problemas encontrados.
- Decisiones que conviene mantener.
- Decisiones que conviene modificar.
- Componentes que pueden reutilizarse.
- Componentes que deben permanecer específicos del proyecto.

No se extraerá código por el simple hecho de que aparezca en ambos proyectos.

La reutilización debe aportar valor real y no generar abstracciones prematuras.

### Fase 3 — EcoRoute

EcoRoute comenzará como un proyecto independiente.

Se utilizarán los aprendizajes de BiciPola para acelerar la configuración y evitar repetir errores.

Antes de implementar EcoRoute, se revisará qué elementos pueden trasladarse directamente y cuáles necesitan adaptación.

El dominio de EcoRoute se diseñará desde cero.

## 3. Qué comparten los proyectos

Ambos proyectos comparten una serie de principios técnicos.

| Aspecto | BiciPola | EcoRoute |
|---|---|---|
| Lenguaje | PHP | PHP |
| Framework | Symfony | Symfony |
| Arquitectura | Hexagonal | Hexagonal |
| Diseño | DDD | DDD |
| Patrón de consultas | CQRS | CQRS |
| Organización | Monolito modular | Monolito modular |
| Persistencia | PostgreSQL | PostgreSQL |
| Mensajería | RabbitMQ | RabbitMQ |
| Caché | Redis | Redis |
| Entorno | Docker | Docker |
| Testing | Pest o PHPUnit | Pest o PHPUnit |
| Análisis estático | PHPStan | PHPStan |
| Estilo | ECS | ECS |
| CI | GitHub Actions | GitHub Actions |
| Flujo de IA | Agent Harness | Agent Harness |

Que compartan tecnologías no significa que deban compartir código.

Cada proyecto tendrá sus propias dependencias, configuración, decisiones y ciclo de vida.

## 4. Qué NO se compartirá

Los proyectos no compartirán sus modelos de dominio.

### BiciPola

Su dominio estará relacionado con:

- Usuarios.
- Estaciones.
- Bicicletas.
- Alquileres.
- Tarifas.
- Monederos.
- Saldos.
- Reservas.
- Liquidaciones.

### EcoRoute

Su dominio estará relacionado con:

- Contenedores.
- Sensores.
- Telemetría.
- Lecturas.
- Umbrales.
- Órdenes de recogida.
- Vehículos.
- Operaciones.

No se intentará crear un modelo de dominio común.

Tampoco se crearán agregados genéricos que intenten representar conceptos diferentes de ambos proyectos.

Cada aplicación tendrá sus propios:

- Entidades.
- Agregados.
- Value Objects.
- Casos de uso.
- Eventos de dominio.
- Repositorios.
- Políticas.
- Reglas de negocio.

## 5. Estrategia de reutilización

La reutilización se evaluará al finalizar BiciPola.

Se utilizarán tres categorías.

### 5.1. Reutilización directa

Elementos que probablemente puedan trasladarse con pocos cambios:

- Configuración de PHPStan.
- Configuración de ECS.
- Workflows de GitHub Actions.
- Convenciones de commits.
- Plantillas de Pull Requests.
- Plantillas de issues.
- Configuración básica de Docker.
- Estructura de documentación.
- Formato de ADRs.
- Convenciones de testing.
- Guías de uso de Agent Harness.

### 5.2. Reutilización adaptada

Elementos que podrían servir como referencia, pero que deberán revisarse:

- Configuración de Symfony.
- Estructura de directorios.
- Integración con RabbitMQ.
- Integración con Redis.
- Adaptadores de infraestructura.
- Implementación del Transactional Outbox.
- Manejo de errores.
- Observabilidad.
- Fixtures.
- Utilidades de testing.

Antes de reutilizar estos componentes se comprobará que sus responsabilidades son realmente equivalentes.

### 5.3. Sin reutilización

Elementos que permanecerán específicos:

- Modelo de dominio.
- Agregados.
- Casos de uso.
- Reglas de negocio.
- API de negocio.
- Eventos de dominio.
- Políticas de negocio.
- Consultas específicas.
- Modelo de persistencia del dominio.

## 6. Repositorios independientes

Cada proyecto tendrá su propio repositorio.

Ejemplo:

```text
portfolio/
├── BiciPola/
│   ├── src/
│   ├── tests/
│   ├── docs/
│   ├── frontend/
│   ├── docker-compose.yml
│   ├── composer.json
│   └── README.md
│
└── EcoRoute/
    ├── src/
    ├── tests/
    ├── docs/
    ├── frontend/
    ├── docker-compose.yml
    ├── composer.json
    └── README.md
```

Esta estructura representa la organización conceptual de los proyectos, no obliga a mantenerlos dentro de un único repositorio.

Lo recomendable es que cada uno tenga su repositorio Git independiente.

No se creará un monorepo únicamente para compartir configuraciones.

## 7. Estrategia de infraestructura

Cada proyecto dispondrá de su propia infraestructura.

### BiciPola

- PostgreSQL.
- RabbitMQ.
- Redis.
- Aplicación Symfony.
- Frontend React.

### EcoRoute

- PostgreSQL.
- RabbitMQ.
- Redis.
- Aplicación Symfony.
- Frontend React.

Durante el desarrollo podrán utilizarse los mismos servicios instalados en el equipo, pero cada proyecto tendrá su propia configuración y aislamiento lógico.

Se evitarán conflictos de:

- Puertos.
- Bases de datos.
- Volúmenes.
- Colas.
- Variables de entorno.
- Contenedores.
- Redes Docker.

No se compartirán datos de negocio entre las aplicaciones.

## 8. Estrategia de calidad

Los dos proyectos utilizarán una estrategia de calidad equivalente.

### Testing

- Pruebas unitarias.
- Pruebas de integración.
- Pruebas funcionales.
- Pruebas de concurrencia cuando corresponda.

### Análisis estático

PHPStan se utilizará para detectar errores y mejorar la seguridad del código.

### Estilo

ECS establecerá convenciones consistentes.

### CI

GitHub Actions ejecutará los controles definidos en cada repositorio.

### Criterio

La configuración inicial podrá partir de BiciPola, pero EcoRoute deberá disponer de sus propios workflows y validaciones.

No se considerará que EcoRoute está validado porque BiciPola tenga una pipeline correcta.

## 9. Estrategia de documentación

Los dos repositorios mantendrán documentación independiente.

Documentación prevista:

- README.
- Plan de desarrollo.
- ADRs.
- Diagramas de arquitectura.
- Diagramas de dominio.
- Documentación de API.
- Guía de instalación.
- Guía de testing.
- Instrucciones de desarrollo.
- Escenario de demostración.

Se podrá reutilizar la estructura documental y las plantillas.

El contenido será específico de cada proyecto.

## 10. CodelyTV Agent Harness

Los dos proyectos utilizarán Agent Harness como herramienta de apoyo al desarrollo.

Se seguirá un proceso equivalente:

1. Investigar.
2. Analizar requisitos.
3. Crear planes.
4. Descomponer tareas.
5. Delegar trabajo.
6. Implementar.
7. Validar.
8. Revisar.
9. Corregir.
10. Crear commits.
11. Crear Pull Requests.
12. Documentar.

### En BiciPola

Se aprenderá a utilizar el flujo de trabajo de forma práctica.

Se documentarán los problemas y las mejoras que se detecten.

### En EcoRoute

Se partirá de las prácticas que hayan funcionado en BiciPola.

No se copiarán ciegamente las instrucciones, skills o configuraciones.

Se comprobará que corresponden con la versión real del Agent Harness utilizada.

## 11. Plan global

El plan global se divide en tres fases.

### Fase A — BiciPola

Objetivo: construir el primer MVP.

| Jornada | Objetivo |
|---|---|
| 1 | Dominio y reglas |
| 2 | Infraestructura |
| 3 | Movilidad |
| 4 | Alquiler y tarifas |
| 5 | Monedero y ledger |
| 6 | Persistencia y transacciones |
| 7 | Inicio de viaje |
| 8 | Finalización y liquidación |
| 9 | Outbox y RabbitMQ |
| 10 | API y CQRS |
| 11 | Redis y disponibilidad |
| 12 | Frontend |
| 13 | Robustez y calidad |
| 14 | Documentación y demo |

### Fase B — Revisión técnica

Objetivo: identificar oportunidades de reutilización.

Actividades:

- Revisar arquitectura.
- Revisar estructura.
- Revisar Docker.
- Revisar CI.
- Revisar PHPStan.
- Revisar ECS.
- Revisar testing.
- Revisar RabbitMQ.
- Revisar Redis.
- Revisar Outbox.
- Revisar Agent Harness.
- Documentar aprendizajes.
- Preparar una plantilla inicial para EcoRoute si aporta valor.

No es obligatorio extraer un paquete Composer compartido.

En esta fase se decidirá si basta con reutilizar configuraciones o si existe algún componente técnico que merezca convertirse en código compartido.

### Fase C — EcoRoute

Objetivo: construir el segundo MVP aplicando los aprendizajes del primero.

| Jornada | Objetivo |
|---|---|
| 1 | Dominio y reglas |
| 2 | Infraestructura |
| 3 | Modelo de dominio |
| 4 | Persistencia |
| 5 | Ingesta de telemetría |
| 6 | Outbox y procesamiento asíncrono |
| 7 | Estado actual y orden temporal |
| 8 | Motor de reglas y órdenes |
| 9 | Vehículos y operaciones |
| 10 | API y CQRS |
| 11 | Redis y mapa |
| 12 | Frontend y simulador |
| 13 | Robustez y calidad |
| 14 | Documentación y demo |

Las 14 jornadas de cada proyecto son estimaciones de trabajo efectivo, no compromisos de calendario.

## 12. Criterios de éxito del portfolio

El objetivo no es únicamente que las aplicaciones funcionen.

Cada proyecto deberá demostrar:

### Diseño

- Dominio bien modelado.
- Límites claros.
- Arquitectura coherente.
- Responsabilidades separadas.

### Backend

- API funcional.
- Persistencia consistente.
- Reglas de negocio protegidas.
- Tratamiento de errores.
- Control de concurrencia.

### Sistemas distribuidos

- Mensajería.
- Transactional Outbox.
- Idempotencia.
- Procesamiento asíncrono.
- Reintentos controlados.

### Calidad

- Tests relevantes.
- Análisis estático.
- Estilo consistente.
- CI.
- Documentación.

### Proceso

- Commits comprensibles.
- Pull Requests.
- ADRs.
- Planificación.
- Uso responsable de agentes de IA.

## 13. Principios que guiarán ambos proyectos

1. Primero resolver el problema, después introducir tecnología.
2. No crear abstracciones sin necesidad.
3. No utilizar microservicios por motivos estéticos.
4. Mantener el dominio independiente de la infraestructura.
5. Proteger las invariantes en el dominio y en la persistencia cuando corresponda.
6. Diseñar operaciones idempotentes.
7. Probar los casos límite.
8. Documentar las decisiones importantes.
9. Revisar el código generado por agentes.
10. Priorizar un MVP sólido frente a una lista interminable de funcionalidades.
11. Reutilizar aprendizajes, no acoplar dominios.
12. Mantener cada proyecto independiente y defendible por sí mismo.

## 14. Decisión final

La estrategia acordada es:

**Primero BiciPola. Después revisión y reutilización selectiva. Finalmente EcoRoute.**

BiciPola será la referencia práctica para validar el stack, las herramientas y el proceso de desarrollo.

EcoRoute aprovechará lo aprendido, pero tendrá su propio diseño de dominio y sus propias decisiones arquitectónicas.

La reutilización será consecuencia de la experiencia adquirida, no una obligación impuesta desde el principio.