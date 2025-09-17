# Examen Parcial LP3 - Sitio Web Completo

## Descripción del Proyecto

Este proyecto es un sitio web completo desarrollado para el Examen Parcial de Lenguajes de Programación 3, utilizando las tecnologías HTML, CSS, JavaScript, PHP y MySQL.

## Tecnologías Utilizadas

- **HTML5**: Estructura semántica del sitio web
- **CSS3**: Estilos responsive y efectos visuales
- **JavaScript**: Interactividad y validaciones del lado del cliente
- **PHP**: Lógica del servidor y procesamiento de datos
- **MySQL**: Base de datos para almacenamiento de contactos

## Estructura del Proyecto

```
parcial_lp3/
├── index.html          # Página principal
├── contactos.php      # Página de contactos
├── styles.css          # Estilos CSS
├── script.js           # JavaScript
├── conexion.php        # Conexión a base de datos
├── procesar.php        # Procesamiento CRUD
├── database_setup.sql  # Script de base de datos
└── bienvenida.php      # Pagina de bienvenida
└── README.md           # Documentación
```

## Características Implementadas

### Página de Inicio (index.html)

1. **Menú de Navegación**: Menú responsive con enlaces a Inicio y Contactos
2. **Galería de Imágenes**: Galería responsive con 6 imágenes placeholder
3. **Contenedor con Efecto Hover**: Div que cambia de color al pasar el mouse
4. **Contenido de Texto**: 4 columnas con texto Lorem Ipsum
5. **Botón Interactivo**: Botón que muestra un alert() al hacer clic
6. **Console.log**: Mensaje personalizado en la consola del navegador
7. **Footer**: Información del desarrollador, contacto y enlace a red social

### Página de Contactos (contactos.html)

1. **Formulario Responsive**: Formulario con campos nombre, teléfono y mensaje
2. **Validaciones HTML5**: Campos requeridos con atributo `required`
3. **Validaciones JavaScript**:
   - Campo nombre: Solo acepta letras y espacios
   - Campo teléfono: Solo acepta números
4. **Funcionalidad CRUD**: Agregar, listar, modificar y eliminar contactos
5. **Redirección Automática**: Después de cada acción, regresa a la página de inicio

### Base de Datos (MySQL)

- **Tabla**: `contactos`
- **Campos**:
  - `id`: Clave primaria auto-incremental
  - `nombre`: VARCHAR(100) - Nombre del contacto
  - `telefono`: VARCHAR(20) - Número de teléfono
  - `mensaje`: TEXT - Mensaje del contacto
  - `fecha`: TIMESTAMP - Fecha y hora de creación

## Funcionalidades CRUD

## Desarrollador

**Nombre**: Marcelo Silvero  
**Contacto**: +595 981 234 567  
**GitHub**: [github.com/marcelosilvero](https://github.com/chelosil/Examen_parcial_lp3)

---

*Proyecto desarrollado por Marcelo Silvero para el Examen Parcial de Lenguajes de Programación 3*
