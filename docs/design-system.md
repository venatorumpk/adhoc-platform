# ADHOC Design System

Estado: 🟢 Aprobado

Versión: 2.0.0

Última actualización: 2026-07-09

---

# Objetivo

El Design System define el lenguaje visual de ADHOC.

Es la fuente de verdad para cualquier implementación:

- WordPress
- WooCommerce
- Blocksy
- adhoc-core
- Landing Pages
- Aplicaciones futuras

Las tecnologías implementan este documento, nunca al contrario.

---

# Principios

- Mobile First
- Simplicidad
- Accesibilidad
- Consistencia
- Alto rendimiento
- Reutilización de componentes
- Una única fuente de verdad

---

# Breakpoints

| Dispositivo | Resolución |
|-------------|------------|
| Mobile | 360–767 px |
| Tablet | 768–1023 px |
| Desktop | 1024 px en adelante |

## Principios

Todo componente se diseña primero para Mobile.

Posteriormente se adapta a Tablet y Desktop.

Nunca al revés.

---

# Color Tokens

| Token                | Valor     |
| -------------------- | --------- |
| `--color-primary`    | `#4F8F5B` |
| `--color-brand`      | `#C62E23` |
| `--color-text`       | `#111111` |
| `--color-surface`    | `#F5F5F5` |
| `--color-border`     | `#E6E6E6` |
| `--color-background` | `#FFFFFF` |


---

# Semántica de colores

## BRAND
Uso

Logo
Identidad visual
Acentos de marca

## Primary

Uso

Botones
CTA
Enlaces activos
Estados positivos

---

## Action

Uso

- Hover
- Confirmaciones
- Estados positivos

---

## Text

Uso

- Texto
- Encabezados
- Navegación

---

## Surface

Uso

- Tarjetas
- Fondos secundarios

---

## Border

Uso

- Separadores
- Formularios
- Tarjetas
- Tablas

---

## Background

Uso

- Fondo principal del sitio

---

# Tipografía

## Familias

| Uso | Fuente |
|------|---------|
| Encabezados | Poppins |
| Texto | Inter |

---

# Escala tipográfica

| Elemento | Tamaño | Peso | Line Height |
|-----------|---------|---------|--------------|
| H1 | 40 px | 700 | 1.2 |
| H2 | 32 px | 700 | 1.25 |
| H3 | 28 px | 600 | 1.3 |
| H4 | 24 px | 600 | 1.35 |
| H5 | 20 px | 600 | 1.4 |
| H6 | 18 px | 600 | 1.4 |
| Body | 16 px | 400 | 1.7 |
| Small | 14 px | 400 | 1.6 |

---

# Espaciado

Unidad base

8 px

## Tokens

| Token | Valor |
|---------|---------|
| --space-xs | 4 px |
| --space-sm | 8 px |
| --space-md | 16 px |
| --space-lg | 24 px |
| --space-xl | 32 px |
| --space-2xl | 48 px |
| --space-3xl | 64 px |
| --space-4xl | 96 px |

## Reglas

- Utilizar únicamente la escala definida.
- Evitar márgenes arbitrarios.
- Mantener ritmo vertical consistente.

---

# Border Radius

| Token | Valor |
|---------|---------|
| --radius-sm | 6 px |
| --radius-md | 12 px |
| --radius-lg | 20 px |
| --radius-xl | 32 px |

---

# Elevación

| Nivel | Uso |
|--------|------|
| 0 | Sin sombra |
| 1 | Tarjetas |
| 2 | Dropdowns |
| 3 | Modales |

## Principios

Sombras suaves.

Nunca utilizar sombras muy oscuras.

---

# Contenedor

| Dispositivo | Ancho |
|-------------|--------|
| Mobile | 100% |
| Tablet | 100% |
| Desktop | 1200 px |

Padding lateral

Mobile

16 px

Tablet

24 px

Desktop

32 px

---

# Botones

Altura mínima

48 px

Border Radius

12 px

Peso

600

Texto

Sentence case

Nunca MAYÚSCULAS sostenidas.

---

# Iconografía

- Minimalista
- Línea simple
- Fácil reconocimiento
- Consistencia visual

---

# Movimiento

Duración

150–250 ms

Easing

ease-out

Evitar animaciones innecesarias.

---

# Componentes

Todos los componentes deberán reutilizar el Design System.

Ejemplos

- Header
- Footer
- Hero
- Product Card
- Category Card
- CTA
- Feature List
- Video Card
- Article Card

No se diseñarán componentes específicos para una sola página.

---

# Accesibilidad

- Contraste AA mínimo.
- Área táctil mínima de 44 × 44 px.
- Navegación por teclado.
- Texto legible.
- No depender únicamente del color para transmitir información.

---

# Reglas del proyecto

- Mobile First.
- Un componente, una responsabilidad.
- No duplicar estilos.
- No utilizar colores fuera del Design System.
- No utilizar tamaños arbitrarios.
- WordPress implementa el Design System; no lo define.
