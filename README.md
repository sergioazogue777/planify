# Planify

Agenda cultural de Castellón. Proyecto de Tecnologías Web de la UJI, curso 2026/2027. Todas las actividades, cuentas y compras son ficticias.

## Cómo probarlo

Necesitas PHP 8. Abre una terminal en la raíz del proyecto y ejecuta estos comandos.

```bash
cd publico
php -S localhost:8000
```

Abre [Planify en local](http://localhost:8000/portal.php). Para parar el servidor pulsa Ctrl+C. Servimos solo la carpeta `publico/` para que el navegador no pueda descargar las cuentas ni las compras de `recursos/` a través del servidor PHP local.

| Papel | Correo | Clave |
| --- | --- | --- |
| Visitante | Sin iniciar sesión | |
| Usuario | usuario@planify.test | planify123 |
| Administrador | admin@planify.test | planify123 |

La demo está pensada para un servidor local. El repositorio es público. Usa solo datos inventados y evita subir los cambios que generen tus pruebas en los JSON. Si quieres repetir las pruebas desde cero, abre otra copia del ZIP. Si alguna fecha de ejemplo ya ha pasado, crea un evento futuro desde la cuenta de administración.

## Reparto propuesto

Cada integrante necesita un formulario y un listado. Conviene que cada uno sepa seguir los datos de su parte desde la pantalla hasta el archivo que se consulta o se modifica.

| Persona | Formulario y listado en paginas/ | Qué explicar en la defensa |
| --- | --- | --- |
| Izabela | `formularioActividad.php` y `gestionarActividades.php` | Cómo se valida el alta, se asigna un ID y se añade la actividad al JSON. También la galería. |
| Berto | `actividades.php` contiene el formulario de búsqueda y el listado de resultados | Cómo se filtran los datos en `publico/js/actividades.js`, se abre `detalleActividad.php` por ID y se cargan las noticias. |
| Sebas | `registro.php` y `listarUsuarios.php` | Quién puede consultar usuarios, cómo funciona `login.php` y qué guarda `personalizar.php`. |
| Sergio | `comprar.php` y `misEntradas.php` | De dónde salen el precio, el usuario y las plazas disponibles. También el juego de `juego.php`. |

## Una demostración entre los cuatro

1. **Izabela** entra como administradora y pulsa Gestionar y Nueva actividad. Crea «Concierto UJI» en «Aula Magna», con fecha futura, 10 plazas y precio de 12 €. Comprueba que aparece en el listado. La gestión de esta versión se limita a registrar y listar.
2. **Berto** cierra sesión y busca «Aula Magna» en Actividades. Prueba también una fecha que no coincida. Los dos filtros son opcionales. Si están rellenos, tienen que cumplirse los dos. La búsqueda ignora mayúsculas y distingue tildes.
3. **Sebas** registra una cuenta de prueba con una contraseña de al menos 7 caracteres y un número. Inicia sesión e intenta abrir `portal.php?action=listarUsuarios`. PHP debe denegar el acceso aunque se escriba la dirección a mano. En Preferencias, cambia el tamaño de letra y navega a otra página.
4. **Sergio** compra dos entradas del concierto. Deben aparecer 24 € en Mis entradas y quedar ocho plazas en la ficha. Recarga el historial y comprueba que la compra no se ha repetido. Entra con otra cuenta y comprueba que no ve esas entradas.

Para una prueba de compra rápida se puede usar «Jazz en la plaza» con los datos iniciales. También hay una actividad gratuita y otra agotada.

## Cómo está hecho y por qué

### PHP y páginas comunes

- Dentro de `publico/` están `portal.php`, `apiPortal.php`, los estilos, las imágenes y los scripts. Los datos y las plantillas están fuera de esa carpeta. PHP los carga usando `../` para subir un nivel.
- `portal.php` lee la acción de la URL y comprueba que la página existe y que el rol puede verla. Por ejemplo, en `portal.php?action=detalleActividad&id=1`, la acción elige la página y el ID elige la actividad.
- Los archivos de `partials/` son `header.php`, `menu.php`, `aside.php` y `footer.php`. Se incluyen desde PHP para evitar repetir el mismo HTML en todas las páginas. El menú varía según el rol.
- `paginas/home.php` contiene la galería. Desde el pie se accede a `quienesSomos.php`, `politicaLegal.php` y `cookies.php`. En `publico/css/estilo.css` usamos Grid, Flexbox y reglas para pantallas pequeñas.
- `acciones.php` procesa los formularios POST. El registro siempre crea un usuario normal. La contraseña se guarda con `password_hash` y se comprueba con `password_verify`. En la sesión guardamos el identificador, nombre y rol.
- `funciones.php` reúne operaciones que se repiten. Por ejemplo, `leerJSON` convierte un JSON en un array, `buscarPorId` recorre ese array por ID y `escaparHTML` permite mostrar un texto sin que el navegador lo interprete como HTML.

### Qué se guarda

En `recursos/` hay cuatro listas. `usuarios.json` guarda las cuentas y la preferencia de suscripción. `actividades.json` guarda los eventos y su aforo. `compras.json` relaciona cada usuario con una actividad y una cantidad. `noticias.json` contiene el texto del lateral.

**¿Cómo guardamos los cambios?** Leemos el JSON como un array de PHP, añadimos o modificamos un elemento y escribimos la lista completa en el mismo fichero. Para la demo hacemos las pruebas de una en una.

**¿Por qué no se modifica el aforo al comprar?** El aforo indica cuánta gente cabe. Para saber cuántas plazas quedan, recorremos las compras de esa actividad y restamos las entradas vendidas. Así cada venta se guarda en un único fichero.

**¿Qué evita que se guarde un total inventado?** `publico/js/compras.js` calcula una vista previa. Al confirmar, PHP toma el precio del evento, la identidad de la sesión y la cantidad del formulario. Comprueba las plazas y guarda la compra. Después redirige al historial para que recargar no vuelva a enviar el formulario.

### JavaScript y asincronía

- `apiPortal.php` devuelve únicamente noticias o actividades en JSON. En `publico/js/portal.js`, Fetch espera esos datos sin recargar la página. Las noticias se añaden al lateral y la galería cambia de imagen cada cinco segundos. Se puede pausar.
- `publico/js/actividades.js` evita la recarga al enviar el buscador, recorre la lista y crea una tarjeta por coincidencia. Una lista vacía se distingue de un error al cargar los datos.
- `publico/js/personalizar.js` guarda el tamaño de letra en localStorage con una clave por usuario. El navegador recuerda el tamaño. El servidor recuerda la suscripción simulada. No se envían correos.
- `publico/js/juego.js` dibuja tres taquillas en Canvas. Se muestra la entrada un segundo y luego se oculta. La posición horizontal del clic indica la taquilla elegida. También sirven las teclas 1, 2 y 3. En cinco rondas se suma un punto por cada acierto.

### Detalles que conviene saber explicar

El B1 trata las excepciones. El B2 separa la plantilla de la página. El B3 trabaja con sesiones, roles y datos en JSON. El B4 utiliza Canvas, eventos y preferencias por usuario. El B5 carga datos con Fetch y modifica el DOM.

**¿Cómo funciona el login?** El formulario de `paginas/login.php` envía el correo y la contraseña por POST. En `acciones.php`, el bucle `foreach` recorre las cuentas. Si el correo coincide y `password_verify` acepta la clave, PHP renueva el identificador de sesión y guarda el ID, el nombre y el rol. La función `redirigir` redirige al inicio y termina la ejecución. Si el bucle acaba sin encontrar una coincidencia, se muestra un error.

**¿Cómo se cierra la sesión?** El botón Salir envía un formulario. PHP ejecuta `session_destroy()` y vuelve a la portada. En la siguiente petición ya no hay un rol guardado, así que se muestra el menú de visitante.

## Antes de entregar

Repetid la demostración, probad un correo duplicado y una compra sin plazas, y comprobad el teclado y la vista móvil. Guardad los resultados y los informes de validación de vuestra versión. Documentad el reparto real, las fuentes y las consultas a ChatGPT, incluida la ayuda con el código, el logo y las imágenes.

Queda preparar la memoria PDF de hasta diez páginas con portada, diseño, prototipos, implementación y evaluación. La bibliografía y los anexos van aparte. Después de entregar el PDF y el ZIP, hay que pedir cita para la defensa en grupo.
