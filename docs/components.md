# ADHOC Components

**Estado:** 🟡 En desarrollo

**Versión:** 1.0.0

---

# Objetivo

Este documento define el catálogo oficial de componentes reutilizables de ADHOC.

Cada componente debe tener una única responsabilidad y poder reutilizarse en cualquier parte de la plataforma.

Los componentes son independientes de WordPress, Gutenberg o Blocksy.

---

# Convenciones

## CSS

El proyecto utiliza una convención basada en BEM simplificado.

Ejemplo:

```text
hero
hero__content
hero__image

btn
btn--primary
btn--secondary
```

Reglas:

- Un componente = un archivo CSS.
- Máximo dos niveles (`__` y `--`).
- No utilizar IDs para estilos.
- Evitar selectores dependientes del HTML generado por Gutenberg.

---

# Componentes

## Hero

**Estado**

🟡 En desarrollo

### Responsabilidad

Presentar la propuesta de valor principal del sitio y dirigir al usuario hacia la siguiente acción.

### Elementos

```text
hero
hero__content
hero__image
```

### Contenido

- H1
- Texto descriptivo
- CTA principal
- CTA secundario
- Imagen

### Utilizado en

- Inicio
- Landing Pages

### Dependencias

- Button

---

## Button

**Estado**

⚪ Pendiente

### Responsabilidad

Ejecutar acciones principales y secundarias del usuario.

### Variantes

```text
btn
btn--primary
btn--secondary
```

### Utilizado en

- Hero
- Diagnosticar
- Aprende
- Tienda
- Footer
- CTA

---

## Product Card

**Estado**

⚪ Pendiente

### Responsabilidad

Mostrar un producto de forma consistente en toda la plataforma.

---

## Category Card

**Estado**

⚪ Pendiente

### Responsabilidad

Representar una categoría o una plaga.

---

## Feature Card

**Estado**

⚪ Pendiente

### Responsabilidad

Comunicar beneficios o características.

---

## CTA Banner

**Estado**

⚪ Pendiente

### Responsabilidad

Invitar al usuario a realizar una acción importante.

---

## Article Card

**Estado**

⚪ Pendiente

### Responsabilidad

Mostrar artículos del centro de aprendizaje.

---

## Video Card

**Estado**

⚪ Pendiente

### Responsabilidad

Mostrar videos y tutoriales.

---

## FAQ Accordion

**Estado**

⚪ Pendiente

### Responsabilidad

Organizar preguntas frecuentes.

---

## Header

**Estado**

🟢 Base implementada

---

## Footer

**Estado**

⚪ Pendiente
