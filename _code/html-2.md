---
layout: layouts/post.njk
title: Guía HTML & CSS 2
description: Este artículo es una guía rápida sobre HTML & CSS para no programadores
ogImg: /img/blog/html-for-babies.jpg
url: /html-2
date: "2021-11-13"
tags: ["html5", "html", "css", "frontend"]
menu: true
---

<aside class="post-menu">

## Temas

- [Enlaces y Recursos](#enlaces-y-recursos)
- [¿Qué es _HTML_?](#¿qué-es-html%3F)
- [Estructura básica](#estructura-básica)
- [_Template_ inicial](#template-inicial)
- [Comentarios](#comentarios)
- [Etiquetas _HTML_](#etiquetas-html)
  - [Encabezados](#encabezados)
  - [Etiquetas de Texto](#etiquetas-de-texto)
  - [Listas](#listas)
  - [Tablas](#tablas)
  - [Enlaces](#enlaces)
  - [Imágenes](#imágenes)
  - [Audio y Video](#audio-y-video)
  - [Iframe](#iframe)
  - [Etiquetas Semánticas](#etiquetas-semánticas)
  - [Detalles](#detalles)
- [¿Qué es _CSS_?](#¿qué-es-css%3F)
- [Selectores _CSS_](#selectores-css)
  - [Selector de Etiquetas](#selector-de-etiquetas)
  - [Selector de Identificador](#selector-de-identificador)
  - [Selector de Clases](#selector-de-clases)
  - [Selector Universal](#selector-universal)
  - [Pseudo Clases](#pseudo-clases)
  - [Selector Descendiente](#selector-descendiente)
- [Variables _CSS_](#variables-css)
- [Orden del Código](#orden-del-código)
- [Modelo de Caja](#modelo-de-caja)
- [Línea _VS_ Bloque](#línea-vs-bloque)
- [Unidades de Medida](#unidades-de-medida)
- [Retículas](#retículas)

---

</aside>

## Enlaces y Recursos

Está es una guía rápida sobre _HTML_ y _CSS_, sobre todo para no programadores.

En esta sección encontrarán todos los enlaces y recursos que vayamos viendo a lo largo de las clases:

- Presentación [**Hablemos de Programación**](https://jonmircha.com/programacion).
- Lista de Cursos de [**_HTML & CSS_ en _YouTube_**](https://youtube.com/playlist?list=PLvq-jIkSeTUZ7FtDshwPGlZoLSWyR5ryt).
- [**_Code Sandbox_**](https://codesandbox.io/), editor de código en línea.
- [**_HTML Reference_**](https://htmlreference.io/).
- [**_CSS Reference_**](https://cssreference.io/).
- Sitios para comprimir y redimensionar imágenes:
  - [**_TinyPNG_**](https://tinypng.com/).
  - [**_iLoveIMG_**](https://www.iloveimg.com/).
- [**_Google Fonts_**](https://fonts.google.com/).
- [**_HTML Color Codes_**](https://htmlcolorcodes.com/es/).

[🔼 Regresar](#temas)

---

## ¿Qué es _HTML_?

Significa _Hyper Text Markup Language_, Lenguaje de Marcado de Hiper Texto.

_HTML_ es un lenguaje de marcado de etiquetas que define el contenido de la _web_.

Una **etiqueta** es cada elemento del documento y las vamos a reconocer por que están entre **picoparéntesis**.

```html
<etiqueta>Contenido de la etiqueta</etiqueta>

<p>Hola Mundo</p>
```

Las etiquetas van a tener **atributos**, estos describen alguna característica de las etiqueta.

La sintaxis de los atributos es la siguiente:

```html
<etiqueta atributo="valor">Contenido de la etiqueta</etiqueta>

<html lang="es"></html>
```

Hay dos tipos de etiquetas:

1.  Las que abren y cierran en 2 etiquetas

    ```html
    <head></head>

    <body></body>
    ```

1.  Las que abren y cierran en 1 etiqueta

    ```html
    <meta charset="UTF-8" />

    <img src"" alt="" />
    ```

[🔼 Regresar](#temas)

---

## Estructura básica

La estructura básica de un documento _HTML_ es:

```html
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
  </head>
  <body></body>
</html>
```

### `<!DOCTYPE html>`

Especifica el tipo de documento y define que está bajo el estándar de _HTML5_.

### `<html lang="en"></html>`

La etiqueta _html_ representa el nodo principal del documento, y tiene el atributo _lang_, que nos indica el idioma en el que el contenido del documento estará escrito.

Por ejemplo: _en, es, jp, de, fr, pt,_ etc.

Si quieres ser más específico en la declaración del idioma, en el que redactas tu documento, puedes agregar el dominio del país al valor del atributo _lang_.

Por ejemplo _es-MX, es-CO, es-CL, es-AR, en-US, en-UK, en-AU, en-CA,_ etc.

El documento _HTML_ consta de 2 partes:

1. Cabeza ( **_head_** ) y
1. Cuerpo ( **_body_** ).

### `<head></head>`

En la cabeza, vamos a tener etiquetas que establecen ciertas configuraciones al documento, como el idioma, el juego de carcactéres, el _viewport_, _favicon_, hojas de estilos, etc.

Adicionalmente definimos la meta información del documento, estos meta datos les sirven a los algoritmos de _internet_ para dar información del contenido del documento a los motores de búsqueda como el título y la meta descripción.

### `<body></body>`

En el cuerpo, irá todo el contenido textual y multimedia que queremos mostrar en el documento (todo lo que el usuario verá en el navegador).

### `<meta charset="UTF-8" />`

El _charset_ define el juego de caracteres que usará el documento, _UTF-8_ es la codificación universal para soportar caracteres ajenos al inglés.

### `<meta name="viewport" content="width=device-width,initial-scale=1.0" />`

La meta etiqueta _viewport_ define como se visualizará el contenido en cualquier dispositivo, sea móvil, tableta, computadora de escritorio. Esta etiqueta es fundamental cuando hacemos diseño responsivo.

### `<title>Título del documento</title>`

La etiqueta _title_ representa el título de nuestro documento, éste se ve en la pestaña del navegador, también es el texto que se ve en los resultados de motores de búsqueda, el título no debe exceder los 65 carácteres.

[🔼 Regresar](#temas)

---

## _Template_ inicial

Adicionalmente a la estructura básica agregaremos 3 etiquetas más:

### `<meta name="description" content="Descripción del documento." />`

La meta etiqueta **_description_**, es una breve descripción del contenido que se encontrará en el documento, también aparece en los resultados de los motores de búsqueda, debajo del enlace del resultado, no debe exceder los 165 caracteres.

![Título y Meta Descripción](img/blog/html-title-description.jpg)

### `<link rel="icon" href="img/favicon.png" />`

Un **_favicon_** es la imagen que se ve al lado del título de nuestro HTML en la pestaña del navegador, tiene que ser una imagen de **dimensiones cuadradas** y en **formato _.png_** ![Favicon](img/blog/html-favicon.jpg)

### `<link rel="stylesheet" href="css/style.css" />`

Esta etiqueta _link_ nos permite enlazar la hoja de estilos _CSS_ al documento _HTML_.

Entonces agregando estas 3 etiquetas la estructura básica quedaría así:

```html
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Título del documento</title>
    <meta name="description" content="Descripción del documento." />
    <link rel="icon" href="img/favicon.png" />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body></body>
</html>
```

[🔼 Regresar](#temas)

---

## Comentarios

Los comentarios son textos que son ignorados por el navegador. No se visualizarán. Sirven a los programadores para dejar notas en el código.

### Comentarios en _HTML_

```html
<!-- Esto es un comentario html por lo cual no se verá -->

<!--
  Esto es
  otro comentario html,
  en varías
  líneas de
  código
-->
```

### Comentarios en _CSS_

```css
/* Esto es un comentario css por lo cual no se verá *;

/*
  Esto es otro
  comentario css,
  en varías
  líneas de código
*/
```

[🔼 Regresar](#temas)

---

## Etiquetas HTML

![Etiquetas HTML](img/blog/html-periodic-table.png)

[🔼 Regresar](#temas)

---

### Encabezados

Se utilizan para definir encabezados (títulos) de texto. El número indica la jerarquía, siendo _h1_ el título principal y _h6_ el de menor importancia.

Se recomienda que sólo exista un título principal por documento como una buena práctica de **_SEO_** (_Search Engine Optimization_).

Puedes tener tantos _h2, h3, h4, h5_ y _h6_ como requiera la jerarquía textual de tu contenido.

```html
<h1>Encabezado 1</h1>
<h2>Encabezado 2</h2>
<h3>Encabezado 3</h3>
<h4>Encabezado 4</h4>
<h5>Encabezado 5</h5>
<h6>Encabezado 6</h6>
```

<style>
  h1#encabezado-1 {
    font-size: clamp(2rem, 6vw, 3.5rem);
  }
</style>

<aside class="example">

# Encabezado 1

## Encabezado 2

### Encabezado 3

#### Encabezado 4

##### Encabezado 5

###### Encabezado 6

</aside>

[🔼 Regresar](#temas)

---

### Etiquetas de Texto

Son etiquetas que nos van a permitir visualizar y dar formato a los textos de nuestro documento:

- **_p_**: define un párrafo.
- **_b_**: define texto en negritas.
- **_i_**: define texto en itálicas.
- **_u_**: define texto subrayado.
- **_mark_**: define texto remarcado.
- **_small_**: define letras pequeñas.
- **_sub_**: define un subíndice.
- **_sup_**: define un superíndice.
- **_blockquote_**: define una cita textual.
- **_cite_**: define la referencia de una cita textual.
- **_span_**: define un bloque de texto en línea, no tiene carga semántica.
- **_br_**: define un salto de línea ( dibuja un _enter_ ).
- **_hr_**: define un salto semántico de contenido ( dibuja una línea horizontal ).

```html
<p>
  Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea minus iusto hic
  aperiam ratione, reiciendis, repellat sunt voluptatum deleniti inventore
  obcaecati, eaque ad! Quae excepturi sit unde, culpa exercitationem nostrum?
</p>
<p>
  Todo este bloque de texto es un párrafo. <b>Este texto esta en negritas</b>.
  <i>Este texto esta en itálicas</i>. <u>Este texto esta subrayado</u>.
  <mark>Este texto esta remarcado</mark>.
  <small>Este texto esta en letras pequeñas.</small>
</p>
<p>
  La fórmula de agua es <b><i>H<sub>2</sub>O</i></b> .
</p>
<p>
  La fórmula de la relatividad introducida por <i>Einstein</i> es
  <b
    ><i>E=mc<sup>2</sup></i></b
  >.
</p>
<hr />
<blockquote>
  "No hay necesidad de perturbar el alma por cosas que no puedes controlar".
  <br />
  <cite>Marco Aurelio</cite>
</blockquote>
<hr />
<p>
  Esto es un <span>bloque génerico de texto en línea</span>, que esta dentro de
  un párrafo que tiene más texto.
</p>
<p>
  Lorem ipsum dolor sit amet consectetur, adipisicing elit. <br />
  Aspernatur, aliquam. <br /><br />Eveniet beatae, ullam repellendus molestias,
  et doloremque id dolorem omnis necessitatibus distinctio maxime magnam
  perferendis quasi placeat rem harum provident.
</p>
```

<aside class="example">
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea minus iusto hic
    aperiam ratione, reiciendis, repellat sunt voluptatum deleniti inventore
    obcaecati, eaque ad! Quae excepturi sit unde, culpa exercitationem nostrum?
  </p>
  <p>
    Todo este bloque de texto es un párrafo. <b>Este texto esta en negritas</b>.
    <i>Este texto esta en itálicas</i>. <u>Este texto esta subrayado</u>.
    <mark>Este texto esta remarcado</mark>.
    <small>Este texto esta en letras pequeñas.</small>
  </p>
  <p>
    La fórmula de agua es <b><i>H<sub>2</sub>O</i></b
    >.
  </p>
  <p>
    La fórmula de la relatividad introducida por <i>Einstein</i> es
    <b
      ><i>E=mc<sup>2</sup></i></b
    >.
  </p>
  <hr />
  <blockquote>
    "No hay necesidad de perturbar el alma por cosas que no puedes controlar".
    <br />
    <cite>Marco Aurelio</cite>
  </blockquote>
  <hr />
  <p>
    Esto es un <span>bloque génerico de texto en línea</span>, que esta dentro de
    un párrafo que tiene más texto.
  </p>
  <p>
    Lorem ipsum dolor sit amet consectetur, adipisicing elit. <br />
    Aspernatur, aliquam. <br /><br />Eveniet beatae, ullam repellendus molestias,
    et doloremque id dolorem omnis necessitatibus distinctio maxime magnam
    perferendis quasi placeat rem harum provident.
  </p>
</aside>

[🔼 Regresar](#temas)

---

### Listas

En _HTML_ principalmente tenemos 2 tipos de listas:

1.  Ordenadas ( **_ol_** - _order list_ ): Los elementos están numerados.
2.  Desordenadas ( **_ul_** - _unorder list_ ): Los elementos están listados con viñetas.

Los elementos de ambas listas se llaman _list items_ ( **_li_** ).

El atributo **_type_** permita cambiar la numeración o el estilo de la viñeta del _list item_.

El atributo **_reversed_** permite invertir el orden de los elementos de una lista ordenada.

El atributo **_start_** permite cambiar el valor inicial de los elementos de una lista ordenada.

```html
<ol>
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ol>

<ol type="i">
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ol>

<ol reversed>
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ol>

<ol start="100">
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ol>

<ul>
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ul>

<ul type="circle">
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ul>

<ul type="square">
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ul>
```

<aside class="example">
  <ol>
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
  <ol type="i">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
  <ol reversed>
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
  <ol start="100">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
  <ul>
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ul>
  <ul type="circle">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ul>
  <ul type="square">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ul>
</aside>

[🔼 Regresar](#temas)

---

### Tablas

Las tablas nos permiten tabular datos, las etiquetas para dibujar una tabla son:

- **_table_**: Define la tabla en sí misma.
- **_tr_**: Define la filas ( _table row_ ) de la tabla.
- **_td_**: Define las celdas ( _table data_ ) dentro de las filas, lo que a su vez formará las
- **_th_**: Define las celdas de cabecera ( _table header_ ) dentro de la primer fila de la tabla, suele ser la fila de títulos de nuestra tabla.

```html
<table border="1">
  <tr>
    <th>Ciudad</th>
    <th>País</th>
    <th>Continente</th>
  </tr>
  <tr>
    <td>Ciudad de México</td>
    <td>México</td>
    <td>América</td>
  </tr>
  <tr>
    <td>Tokyo</td>
    <td>Japón</td>
    <td>Asia</td>
  </tr>
  <tr>
    <td>Reikiavik</td>
    <td>Islandia</td>
    <td>Europa</td>
  </tr>
</table>
```

<aside class="example">
  <table border="1">
    <tr>
      <th>Ciudad</th>
      <th>País</th>
      <th>Continente</th>
    </tr>
    <tr>
      <td>Ciudad de México</td>
      <td>México</td>
      <td>América</td>
    </tr>
    <tr>
      <td>Tokyo</td>
      <td>Japón</td>
      <td>Asia</td>
    </tr>
    <tr>
      <td>Reikiavik</td>
      <td>Islandia</td>
      <td>Europa</td>
    </tr>
  </table>
</aside>

[🔼 Regresar](#temas)

---

### Enlaces

Nos permiten enlazar documentos _HTML_ entre sí, secciónes internas del propio documento o vincular hacia sitios y aplicaciones externas.

En el atributo **_href_** colocamos la _url_ del enlace que queremos vincular.

El atributo **_target_** con el valor **_\_blank_** permite abrir el enlace en una nueva pestaña, esto es muy útil cuando tenemos enlaces hacia sitios externos y redes sociales.

```html
<a href="cursos.html">Ir a la página Cursos</a>
<a href="https://youtube.com/jonmircha" target="_blank">Canal de YouTube</a>
<a href="#top">Regresar al Temario</a>
<a href="mailto:jonmircha@gmail.com">jonmircha@gmail.com</a>
```

<aside class="example">
  <a href="cursos.html">Ir a la página Cursos</a>
  <a href="https://youtube.com/jonmircha" target="_blank">Canal de YouTube</a>
  <a href="#top">Regresar al Temario</a>
  <a href="mailto:jonmircha@gmail.com">jonmircha@gmail.com</a>
</aside>

[🔼 Regresar](#temas)

---

### Imágenes

La etiqueta **_img_** nos permite incrustar imágenes en nuestro documento _html_.

En el atributo **_src_** se define la ruta donde se encuentra la imagen.

En el atributo **_alt_** se define un texto alternativo para la imagen, este texto no se visualiza, pero es importante agregarlo por temas de accesibilidad ( este texto lo leerán los _screen readers_ de una persona con discapacidad visual ).

Formatos de imágenes aceptados en la _web_:

1. jpg / jpeg
1. png
1. gif
1. svg
1. webp

```html
<img src="img/html-for-babies.jpg" alt="HTML para bebés" />
<img src="img/kenai.png" alt="Kenai" />
<img src="img/this-is-fine.gif" alt="This is Fine" />
<img src="img/html5.svg" alt="HTML5" />
<img src="img/wolf-chamanic.webp" alt="Chamanic Wolf" />
```

<style>
  #imgs img {
    margin: initial;
    display: initial;
  }
</style>
<aside id="imgs" class="example">
  <img
    src="img/blog/html-for-babies.jpg"
    alt="HTML para bebés"
  />
  <img src="img/kenai.png" alt="Kenai" />
  <img src="img/blog/this-is-fine.gif" alt="This is Fine" />
  <img src="img/category/html5.svg" alt="HTML5" />
  <img src="img/blog/wolf-chamanic.webp" alt="Chamanic Wolf" />
  
</aside>

[🔼 Regresar](#temas)

---

### Audio y Video

La etiqueta **_audio_** y **_video_** nos permite incrustar elementos multimedia en formato **_mp3_** y **_mp4_** en nuestro documento _html_.

En el atributo **_src_** se define la ruta donde se encuentra el archivo multimedia.

El atributo **_controls_** permite visualizar los controles de reproducción del elemento multimedia.

El atributo **_preload_** permite que se precargue el elemento multimedia, cuando se cargue el documento _html_ en el navegador.

El atributo **_poster_** define una imagen previa que se visualizara antes de reproducir el video.

```html
<audio src="assets/feels-patrick-patrikios.mp3" controls preload></audio>

<video
  src="assets/kenai.mp4"
  poster="img/puesta-de-sol.jpg"
  controls
  preload
></video>
```

<aside class="example">
  <audio
    src="img/media/feels-patrick-patrikios.mp3"
    controls
    preload
  ></audio>
  <video
    src="img/media/kenai.mp4"
    poster="img/blog/puesta-de-sol.jpg"
    controls
    preload
  ></video>
</aside>

[🔼 Regresar](#temas)

---

### Iframe

Permite cargar contenido externo que se encuentre en otro sitio o plataforma, por ejemplo un video de _YouTube_, un mapa de _Google_, Documentos _PDFs_, etc.

```html
<iframe width="100%" height="600px" src="media/emmet-cheat-sheet.pdf"></iframe>
```

<aside class="example">
  <iframe
    width="100%"
    height="600px"
    src="img/media/emmet-cheat-sheet.pdf"
  ></iframe>
  <iframe
    width="560"
    height="315"
    src="https://www.youtube.com/embed/-oK6zL01fNM"
    title="YouTube video player"
    frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
    allowfullscreen
  ></iframe>
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.7967633746757!2d-99.16456534929854!3d19.3779508473825!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ffa3f9df712d%3A0xd3da5bca9ec18776!2sParque%20Arboledas!5e0!3m2!1ses-419!2smx!4v1654916688853!5m2!1ses-419!2smx"
    width="600"
    height="450"
    style="border: 0"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
  ></iframe>
</aside>

[🔼 Regresar](#temas)

---

### Etiquetas Semánticas

Definen la estructura semántica de las partes que conforman la interfaz del documento _html_, es decir, proporcionan sentido y significado a cada una de las etiquetas con su contenido.

![Etiquetas Semánticas HTML5](img/blog/html5-semantic-tags.png)

Algunas de estas etiquetas son:

- **_div_**: Es una etiqueta contenedora de bloque que no tiene semántica.
- **_header_**: Representa la cabecera del sitio o de una sección.
- **_nav_**: Representa una navegación.
- **_main_**: Define la sección de contenido principal, se recomienda que sólo exista uno por documento.
- **_aside_**: Representa una sección de contenido complementario o secundario.
- **_article_**: Representa una sección autocontenida (que por sí sola se explica o se entiende).
- **_section_**: Representa una sección de contenido genérico.
- **_footer_**: Pié de página del sitio o de una sección.

```html
<div>Esto es una div</div>
<header>Esto es un header</header>
<nav>Esto es un nav</nav>
<main>Esto es un main</main>
<aside>Esto es un aside</aside>
<article>Esto es un article</article>
<section>Esto es una section</section>
<footer>Esto es un footer</footer>
```

<aside class="example">
  <div>Esto es una div</div>
  <header>Esto es un header</header>
  <nav>Esto es un nav</nav>
  <main class="m-sm-0">Esto es un main</main>
  <aside>Esto es un aside</aside>
  <article>Esto es un article</article>
  <section>Esto es una section</section>
  <footer>Esto es un footer</footer>
</aside>

[🔼 Regresar](#temas)

---

### Detalles

Un detalle es un bloque de contenido que puede alternar su visualización a manera de acordeón.

La etiqueta **_details_**, es el contenedor del acordeón completo.

La etiqueta **_summary_**, es el resumen que siempre se verá del acordeón.

El contenido restante que este dentro del **_details_**, se mantendrá oculto hasta que el usuario de clic al **_summary_**.

El atributo **_open_** hace que el contenido del detalle permanezca visible cuando el documento carga.

```html
<details>
  <summary>Resumen del Detalle</summary>
  <div>
    <p>Contenido oculto del detalle</p>
    <img src="img/this-is-fine.gif" alt="This is Fine" />
    <p>
      Lorem ipsum dolor, sit amet consectetur adipisicing elit. Aliquam, quasi
      quo! Autem, mollitia voluptate necessitatibus optio quam, nisi dolorum
      ducimus magni unde illum perspiciatis soluta ipsa vitae fuga inventore
      reprehenderit!
    </p>
  </div>
</details>
<details open>
  <summary>Resumen del Detalle</summary>
  <div>
    <p>
      Este detalle tiene el atributo <b><i>open</i></b
      >, por lo que comienza abierto al cargar el documento.
    </p>
    <img src="img/this-is-fine.gif" alt="This is Fine" />
    <p>
      Lorem ipsum dolor, sit amet consectetur adipisicing elit. Aliquam, quasi
      quo! Autem, mollitia voluptate necessitatibus optio quam, nisi dolorum
      ducimus magni unde illum perspiciatis soluta ipsa vitae fuga inventore
      reprehenderit!
    </p>
  </div>
</details>
```

<aside class="example">
  <details>
    <summary>Resumen del Detalle</summary>
    <div>
      <p>Contenido oculto del detalle</p>
      <img src="img/blog/this-is-fine.gif" alt="This is Fine" />
      <p>
        Lorem ipsum dolor, sit amet consectetur adipisicing elit.
        Aliquam, quasi quo! Autem, mollitia voluptate necessitatibus
        optio quam, nisi dolorum ducimus magni unde illum perspiciatis
        soluta ipsa vitae fuga inventore reprehenderit!
      </p>
    </div>
  </details>
  <details open>
    <summary>Resumen del Detalle</summary>
    <div>
      <p>
        Este detalle tiene el atributo <b><i>open</i></b
        >, por lo que comienza abierto al cargar el documento.
      </p>
      <img src="img/blog/this-is-fine.gif" alt="This is Fine" />
      <p>
        Lorem ipsum dolor, sit amet consectetur adipisicing elit.
        Aliquam, quasi quo! Autem, mollitia voluptate necessitatibus
        optio quam, nisi dolorum ducimus magni unde illum perspiciatis
        soluta ipsa vitae fuga inventore reprehenderit!
      </p>
    </div>
  </details>
</aside>

[🔼 Regresar](#temas)

---

## ¿Qué es _CSS_?

Significa _Cascading Style Sheet_, Hojas de Estilo en Cascada.

_CSS_ es un lenguaje de definición de estilos que provee diseño y presentación a la _web_.

Una hoja de estilos se invoca con la etiqueta **_link_**:

```html
<link rel="stylesheet" href="css/style.css" />
```

### Sintaxis CSS

El código _CSS_ se escribe en reglas de estilos, una regla se compone de 2 partes:

1.  El **selector** al que se aplica la regla y,
2.  El **bloque de declaraciones** de estilos.

```css
selector {
  propiedad: valor;
  otra-propiedad: otro-valor;
}
```

Por ejemplo:

```css
html {
  font-family: sans-serif;
  font-size: 16px;
  background-color: black;
  color: white;
}
```

[🔼 Regresar](#temas)

---

## Selectores _CSS_

Un selector, es cualquier etiqueta _HTML_ a la que se le aplica una regla _CSS_.

Existen diferentes tipos de selectores:

- [Selector de Etiquetas](#selector-de-etiquetas)
- [Selector de Identificador](#selector-de-identificador)
- [Selector de Clases](#selector-de-clases)
- [Selector Universal](#selector-universal)
- [Pseudo Clases](#pseudo-clases)
- [Selector Descendiente](#selector-descendiente)
- Entre otros más...

[🔼 Regresar](#temas)

---

### Selector de Etiquetas

Es cualquier etiqueta _HTML_.

```css
/* En el CSS */
li {
  background-color: lavender;
  color: deeppink;
}
```

```html
<!-- En el HTML -->
<ul>
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ul>
```

<aside class="example">
  <style>
    .example-tag li {
      background-color: lavender;
      color: deeppink;
    }
  </style>
  <ul class="example-tag">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ul>
</aside>

[🔼 Regresar](#temas)

### Selector de Identificador

Es cualquier etiqueta _HTML_ que tiene asignado un valor en el atributo **_id_**.

En la hoja de estilos para definir un identificador se antepone el símbolo del **_#_** antes de su nombre.

```css
/* En el CSS */
#titulo-principal {
  font-family: sans-serif;
  font-size: 30px;
  text-align: center;
  background-color: teal;
  color: springgreen;
}
```

```html
<!-- En el HTML -->
<h1 id="titulo-principal">Título Principal</h1>
```

<aside class="example">
  <style>
    #titulo-principal {
      font-family: sans-serif;
      font-size: 30px;
      text-align: center;
      background-color: teal;
      color: springgreen;
    }
  </style>
  <h1 id="titulo-principal">Hola Mundo</h1>
</aside>

---

### Selector de Clases

Es cualquier etiqueta _HTML_ que tiene asignado un valor en el atributo **_class_**.

En la hoja de estilos para definir una clase se antepone el símbolo del **_._** antes de su nombre.

```css
/* En el CSS */
.bg-khaki {
  background-color: khaki;
}

.text-chocolte {
  color: chocolate;
}

.text-right {
  text-align: right;
}
```

```html
<!-- En el HTML -->
<p class="bg-khaki text-chocolte text-right">
  Lorem, ipsum dolor sit amet consectetur adipisicing elit. Deserunt quaerat
  iure error est perferendis, consectetur nesciunt dignissimos molestias
  voluptates molestiae ex! Provident voluptates quasi dolor magni eum minus quis
  quae.
</p>
```

<aside class="example">
  <style>
    .bg-khaki {
      background-color: khaki;
    }
    .text-chocolte {
      color: chocolate;
    }
    .text-right {
      text-align: right;
    }
  </style>
  <p class="bg-khaki text-chocolte text-right">
    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Deserunt
    quaerat iure error est perferendis, consectetur nesciunt
    dignissimos molestias voluptates molestiae ex! Provident
    voluptates quasi dolor magni eum minus quis quae.
  </p>
</aside>

[🔼 Regresar](#temas)

---

### Selector Universal

Aplica los estilos a todas las etiquetas del documento _HTML_.

```css
/* En el CSS */
* {
  box-sizing: border-box;
}
```

[🔼 Regresar](#temas)

---

### Pseudo Clases

Son estados especiales de las etiquetas _HTML_, por ejemplo:

- Cuando tenemos el puntero del ratón sobre la etiqueta ( **_hover_** ).
- Cuando el elemento es el primero descendiente del contendor ( **_first-child_** ).
- Cuando el elemento es el último descendiente del contendor ( **_last-child_** ).
- Cuando el elemento es el _enésimo_ descendiente del contendor ( **_nth-child_** ).
- Existen muchas más...

```css
/* En el CSS */
a {
  color: dodgerblue;
}

a:hover {
  color: orangered;
}

li:first-child {
  background-color: turquoise;
}

li:last-child {
  background-color: powderblue;
}

li:nth-child(3) {
  background-color: skyblue;
}
```

```html
<!-- En el HTML -->
<a href="https://youtube.com/jonmircha" target="_blank">Ir a <i>YouTube</i></a>
<ol>
  <li>Primavera</li>
  <li>Verano</li>
  <li>Otoño</li>
  <li>Invierno</li>
</ol>
```

<aside class="example">
  <style>
    a.pseudo-link {
      color: dodgerblue;
      transition: none;
    }
    a.pseudo-link:hover {
      color: orangered;
    }
    .seasons li:first-child {
      background-color: turquoise;
    }
    .seasons li:last-child {
      background-color: powderblue;
    }
    .seasons li:nth-child(3) {
      background-color: skyblue;
    }
  </style>
  <a
    class="pseudo-link"
    href="https://youtube.com/jonmircha"
    target="_blank"
    >Ir a <i>YouTube</i></a
  >
  <ol class="seasons">
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
</aside>

[🔼 Regresar](#temas)

---

### Selector Descendiente

El **espacio en blanco** en _CSS_ es el selector de hijos descendientes.

Aplica los estilos al segundo selector, que es descendiente del primer selector, es decir el segundo se encuentra contenido dentro del primero, en la estructura del documento _HTML_.

```css
/* En el CSS */
.seasons h4 {
  background-color: yellowgreen;
}

.seasons li:first-child {
  background-color: springgreen;
}

.seasons li:last-child {
  background-color: palegreen;
}

.seasons li:nth-child(3) {
  background-color: darkseagreen;
}
```

```html
<!-- En el HTML -->
<div class="seasons">
  <h4>Las Estaciones del Año</h4>
  <ol>
    <li>Primavera</li>
    <li>Verano</li>
    <li>Otoño</li>
    <li>Invierno</li>
  </ol>
</div>
```

<aside class="example">
  <style>
    .seasons h4 {
      background-color: yellowgreen;
    }
    .seasons li:first-child {
      background-color: springgreen;
    }
    .seasons li:last-child {
      background-color: palegreen;
    }
    .seasons li:nth-child(3) {
      background-color: darkseagreen;
    }
  </style>
  <div class="seasons">
    <h4>Las Estaciones del Año</h4>
    <ol>
      <li>Primavera</li>
      <li>Verano</li>
      <li>Otoño</li>
      <li>Invierno</li>
    </ol>
  </div>
</aside>

[🔼 Regresar](#temas)

---

## Variables CSS

Una **variable** es un espacio donde podemos almacenar información. En _CSS_ una variable empieza por dos guiones medios "**_\--_**".

Si queremos que la variable este disponible para todo el documento _HTML_, debemos definirla en el selector **_:root_**, éste hace referencia a la raíz del documento, que es la etiqueta _html_.

Para usar una variable se hace uso de la función **_var()_**.

```css
/* En el CSS */
:root {
  --color-first: rgb(40, 167, 226);
  --color-second: rgb(23, 18, 38);
  --color-black: rgb(0, 0, 0);
  --color-white: rgb(255, 255, 255);
  --font-primary: Avenir, system-ui, sans-serif;
  --font-size: 16px;
}

html {
  font-family: var(--font-primary);
  font-size: var(--font-size);
  color: var(--color-white);
  background-color: var(--color-black);
}

.bg-first-color {
  background-color: var(--color-first);
}

.bg-second-color {
  background-color: var(--color-second);
}
```

[🔼 Regresar](#temas)

---

## Orden del Código

Es importante mantener un orden en nuestro código _CSS_, para que se aplique de forma correcta y evitemos tener problemas de cascáda o especificidad.

El orden que te sugiero es el siguiente:

1.  Definición de **variables**.
1.  Definición de estilos de **etiquetas _html_**
1.  Definición de estilos de **secciones** o **componentes** de tu interfaz de usuario.
1.  Definición de estilos de **clases utilitarias**.

Por ejemplo:

```css
/* ********** VARIBLES ********** */
:root {
  --first-color: rgb(40, 167, 226);
  --second-color: rgb(23, 18, 38);
  --black-color: rgb(0, 0, 0);
  --white-color: rgb(255, 255, 255);
}

/* ********** ETIQUETAS HTML ********** */
html {
  font-family: sans-serif;
  font-size: 16px;
}

a {
  color: var(--first-color);
}

a:hover {
  color: var(--second-color);
}

img {
  max-width: 100%;
}

/* ********** SECCIONES o COMPONENTES de UI ********** */
.logo {
  width: 200px;
  height: auto;
  background-color: var(--second-color);
  border: 5px solid var(--first-color);
  border-radius: 50%;
}

/* ********** CLASES UTILITARIAS ********** */
.bg-first-color {
  background-color: var(--first-color);
}

.bg-second-color {
  background-color: var(--second-color);
}

.border-first-color {
  border: 5px solid var(--first-color);
}

.border-second-color {
  border: 5px solid var(--second-color);
}

.rounded {
  border-radius: 50%;
}
```

[🔼 Regresar](#temas)

---

## Modelo de Caja

Es la forma en que _CSS_ visualiza a las etiquetas _HTML_, y ¿cómo las ve?, cómo si fueran cajas.

Dentro del modelo de caja intervienen las siguientes propiedades _CSS_:

![Modelo de Caja CSS](img/blog/box-model.jpg)

1. **_width_**: Define el ancho del **contenido** de la caja.
1. **_height_**: Define el alto del **contenido** de la caja.
1. **_border_**: Define el borde que delimita cada caja _HTML_.
1. **_padding_**: Define el relleno de la caja. Es el **espaciado interno** entre el borde y el contenido de la caja.
1. **_margin_**: Define el margen de la caja. Es el **espaciado externo** entre el borde la caja y el resto de los elementos _HTML_.
1. **_box-sizing_**: Define desde dónde empieza el **tamaño de la caja**. El valor por defecto es **_content-box_**. Pero el valor que vamos a aplicar a todas nuestras cajas es **_border-box_**.

Dentro del modelo de caja hay que considerar que una caja tendrá 4 lados:

1. Arriba ( **_top_** ).
1. Abajo ( **_bottom_** ).
1. Izquierda ( **_left_** ).
1. Derecho ( **_right_** ).

[🔼 Regresar](#temas)

---

## Línea _VS_ Bloque

### _display: inline; vs display: block;_

#### Etiquetas de Línea

Son etiquetas que sólo ocupan el espacio que requieren, ignoran las propiedades **_width_** y **_height_**.

Etiquetas que son de naturaleza de línea, son:

- Todas las que dan formato al texto como **_span, b, i, u, sup, sub, mark, small, a,_** etc.
- Todas las etiquetas de contenido multimedia como **_img, audio, video, iframe,_** etc.

#### Etiquetas de Bloque

Son etiquetas que ocupan todo el ancho de la línea en que han sido colocadas, lo que generará saltos de línea ( _enters_ ) para las etiquetas que tiene antes y después.

Ejemplos de etiquetas de bloque son:

- Los encabezados **_h1, h2, h3, h4, h5, h6_**.
- Etiquetas contenedoras como **_div, p, details, summary, ul, ol, li, table_**.
- Etiquetas de salto como **_hr, br_**.
- Etiquetas semánticas como **_header, nav, main, article, section, aside, footer_**.

#### Valores de la propiedad _display_

- **_inline_**: Ocupa sólo el espacio que requiere, ignora las propiedades de _width_ y _height_.
- **_block_**: Ocupa todo el espacio a lo ancho, genera saltos de línea, para los elementos que lo rodean.
- **_inline-block_**: Es una mezcla de _inline_ y _block_, ocupa sólo el espacio que requieren pero acepta las propiedades de _width_ y _height_.
- **_none_**: Oculta el elemento de la visualización en el navegador, es decir, si carga el contenido pero no se ve.
- [**_flexbox_**]({{'/flexbox' | url}}).
- [**_grid_**]({{'/grid' | url}}).
- Entre otros más...

<aside class="example">
  <style>
    .d-inline {
      background-color: palegreen;
      display: inline;
    }
    .d-block {
      background-color: palegreen;
      display: block;
    }
    .d-inline-block {
      background-color: palegreen;
      display: inline-block;
      width: 100px;
      height: 50px;
    }
    .d-none {
      background-color: palegreen;
      display: none;
    }
  </style>
  <h5><i>display: inline;</i></h5>
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit.
    <span class="d-inline">Hola Mundo</span> Eius voluptatum quia
    necessitatibus blanditiis earum quas, libero neque laborum suscipit
    similique nostrum accusamus eaque magnam inventore doloremque
    corporis vel molestiae fuga?
  </p>
  <h5><i>display: block;</i></h5>
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit.
    <span class="d-block">Hola Mundo</span> Eius voluptatum quia
    necessitatibus blanditiis earum quas, libero neque laborum suscipit
    similique nostrum accusamus eaque magnam inventore doloremque
    corporis vel molestiae fuga?
  </p>
  <h5><i>display: inline-block;</i></h5>
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit.
    <span class="d-inline-block">Hola Mundo</span> Eius voluptatum quia
    necessitatibus blanditiis earum quas, libero neque laborum suscipit
    similique nostrum accusamus eaque magnam inventore doloremque
    corporis vel molestiae fuga?
  </p>
  <h5><i>display: none;</i></h5>
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit.
    <span class="d-none">Hola Mundo</span> Eius voluptatum quia
    necessitatibus blanditiis earum quas, libero neque laborum suscipit
    similique nostrum accusamus eaque magnam inventore doloremque
    corporis vel molestiae fuga?
  </p>
</aside>

[🔼 Regresar](#temas)

---

## Unidades de Medida

En _CSS_ tenemos dos tipos de unidades de medida:

1.  Absolutas y
1.  Relativas

### Medidas Absolutas

Su valor no cambia, son unidades del mundo real. Por ejemplo: **_pc, cm, mm, in, Q, pt, px_.**

Las unidades absolutas más usadas en _CSS_ son los puntos y los pixeles:

- **_1pt = 1/72in_**.
- **_1px = 1/96in_**.

### Medidas Relativas

Su valor es relativo a un contexto. Algunas medidas son:

- **Porcentajes ( _%_ )**: Su valor es relativo al tamaño de su contenedor. Los valores van de 0 a 100.
- **Unidades del _Viewport_ ( _vw, vh_ )**: Su valor es relativo al tamaño de la pantalla. Los valores van de 0 a 100.
- **_Root EM_ ( _rem_ )**: Su valor hace referencia al tamaño de fuente ( **_font-size_** ) de la etiqueta **_html_** Sí _html_ tiene un valor de _16px_, entonces esa será la equivalencia de _1rem_. **_16px = 1rem_**.
- **Caracteres ( _ch_ )**: Su valor hace referencia a la anchura de los caracteres. Por ejemplo un valor de _5ch_, significa que tendrá un tamaño de 5 caracteres.

[🔼 Regresar](#temas)

---

## Retículas

### _Grid System_: Filas y Columnas

En _CSS_ podemos generar sistemas de retículas mediante un módulo que se llama **_Grid_**, que nos permite generar filas y columnas para maquetar el contenido de nuestras interfaces _web_.

Si quieres aprender más sobre _Grid CSS_ te dejo mi [**curso en _YouTube_**](https://youtube.com/playlist?list=PLvq-jIkSeTUY628cyd9LVbXSXi2xG9mUl).

```css
/* En CSS */
.grid-3 {
  display: grid;
  grid-template-columns: 20% 30% 50%;
}

.col {
  border: thin solid black;
  padding: 1rem;
}
```

```html
<!-- En HTML -->
<section class="grid-3">
  <div class="col">
    <h4>Columna 1</h4>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque nobis
      unde ullam modi non quae voluptatum placeat!
    </p>
  </div>
  <div class="col">
    <h4>Columna 2</h4>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque nobis
      unde ullam modi non quae voluptatum placeat!
    </p>
  </div>
  <div class="col">
    <h4>Columna 3</h4>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque nobis
      unde ullam modi non quae voluptatum placeat!
    </p>
  </div>
  <div class="col">
    <h4>Columna 4</h4>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque nobis
      unde ullam modi non quae voluptatum placeat!
    </p>
  </div>
  <div class="col">
    <h4>Columna 5</h4>
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque nobis
      unde ullam modi non quae voluptatum placeat!
    </p>
  </div>
</section>
```

 <aside class="example">
  <style>
    .grid-3 {
      display: grid;
      grid-template-columns: 20% 30% 50%;
    }
    .col {
      border: thin solid black;
      padding: 1rem;
    }
  </style>
  <section class="grid-3">
    <div class="col">
      <h4>Columna 1</h4>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Doloremque nobis unde ullam modi non quae voluptatum placeat!
      </p>
    </div>
    <div class="col">
      <h4>Columna 2</h4>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Doloremque nobis unde ullam modi non quae voluptatum placeat!
      </p>
    </div>
    <div class="col">
      <h4>Columna 3</h4>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Doloremque nobis unde ullam modi non quae voluptatum placeat!
      </p>
    </div>
    <div class="col">
      <h4>Columna 4</h4>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Doloremque nobis unde ullam modi non quae voluptatum placeat!
      </p>
    </div>
    <div class="col">
      <h4>Columna 5</h4>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Doloremque nobis unde ullam modi non quae voluptatum placeat!
      </p>
    </div>
  </section>
</aside>

[🔼 Regresar](#temas)

---
