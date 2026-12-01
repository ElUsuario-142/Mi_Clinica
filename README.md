# Mi Clínica

## Descripción del proyecto

Mi Clínica es un sistema web de gestión clínica desarrollado como Trabajo Integrador de Estática. Su objetivo es facilitar la administración de pacientes, diagnósticos y consultas médicas mediante una aplicación conectada a una base de datos MySQL.

## Tecnologías utilizadas

- PHP
- MySQL / MariaDB
- MySQLi
- HTML5
- CSS3
- Bootstrap 5
- XAMPP
- Git y GitHub
- Visual Studio Code

## Funcionalidades

### Gestión de pacientes

- Alta, baja, modificación y listado de pacientes.
- Registro de datos personales y obra social.
- Selección de diagnósticos existentes.
- Carga opcional de fotografías.
- Validación de datos mediante PHP.

### Gestión de diagnósticos

- Alta, baja, modificación y listado de diagnósticos.
- Registro de descripción de internación.
- Registro del diagnóstico principal.
- Administración de costos adicionales.
- Protección de diagnósticos con pacientes asociados.

### Gestión de consultas

- Alta, baja, modificación y listado de consultas médicas.
- Asociación de consultas con pacientes existentes.
- Registro del monto total.
- Clasificación por nivel de urgencia: baja, media y alta.
- Visualización de información relacionada mediante INNER JOIN.

## Base de datos

La base de datos se denomina `mi_clinica` y está compuesta por tres tablas:

| Tabla | Clave primaria | Descripción |
|---|---|---|
| diagnostico | id_diagno | Almacena los diagnósticos médicos. |
| paciente | id_pac | Almacena la información de los pacientes. |
| consulta | id_consulta | Almacena las consultas médicas. |

### Relaciones

- Un diagnóstico puede estar asociado a varios pacientes.
- Un paciente puede tener varias consultas.
- Las relaciones se consultan mediante INNER JOIN.
- La integridad referencial se controla mediante PHP, sin utilizar restricciones de claves foráneas, respetando la consigna del trabajo.

## Validaciones y seguridad

El sistema incorpora las siguientes medidas:

- Validación de campos obligatorios.
- Validación de tipos y longitud de datos.
- Validación de nombres y apellidos.
- Control de montos negativos.
- Verificación de registros relacionados.
- Consultas SQL preparadas mediante MySQLi.
- Escape de contenido HTML mediante htmlspecialchars.
- Restricción de eliminación de registros con dependencias.

## Estructura del proyecto

| Archivo o directorio | Descripción |
|---|---|
| assets/ | Hojas de estilo y fotografías. |
| config/ | Configuración de la conexión a MySQL. |
| consultas/ | ABM de consultas médicas. |
| database/ | Archivos SQL de la base de datos. |
| diagnosticos/ | ABM de diagnósticos. |
| includes/ | Componentes reutilizables de la interfaz. |
| pacientes/ | ABM de pacientes. |
| validaciones/ | Funciones de validación PHP. |
| index.php | Página principal del sistema. |
| README.md | Documentación del proyecto. |

## Instalación y ejecución

### Requisitos

- PHP 8 o superior.
- Extensiones mysqli, mbstring y fileinfo.
- MySQL o MariaDB.
- XAMPP.
- Git, si se desea clonar el repositorio.

### Pasos de instalación

1. Clonar o descargar el repositorio.
2. Iniciar MySQL y Apache desde XAMPP.
3. Ingresar a http://localhost/phpmyadmin.
4. Importar el archivo `database/mi_clinica.sql`.
5. Verificar las credenciales en `config/conexion.php`.
6. Abrir una terminal en la carpeta raíz del proyecto.
7. Ejecutar el siguiente comando:

`php -S localhost:8000`

8. Ingresar desde el navegador a http://localhost:8000.

## Estado del proyecto

El sistema cuenta con los tres ABM principales, conexión a la base de datos, validaciones PHP, relaciones entre entidades y una interfaz responsive desarrollada con Bootstrap.

Como posibles mejoras futuras se contemplan la incorporación de buscadores, ordenamiento dinámico, autenticación de usuarios y controles adicionales de seguridad.



