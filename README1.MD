Configuración Inicial del Aplicativo:
Ejecución de dependencias: composer install (Se utiliza para descargar e instalar todas las librerías necesarias del proyecto).

Seguridad del sistema: php artisan key:generate (Genera la clave de cifrado única para la aplicación).

Ajustes del Servidor de Datos
Parámetros de conexión:

Conector: mysql

Servidor: 127.0.0.1

Puerto: 3306 (Enlace predeterminado para la base de datos MySQL).

Nombre de la base: laravel

Usuario: root

Clave: (Sin asignar)

Construcción de la Estructura de Datos
php artisan make:migration create_aprendices_table (Crea el archivo de esquema donde definimos las columnas de la tabla, estableciendo las llaves primarias y las relaciones externas).

php artisan migrate (Procesa los archivos de esquema para impactar y crear físicamente las tablas dentro de nuestra base de datos).

Desarrollo de Modelos
php artisan make:model Centro (Estos archivos se encargan de mapear las tablas, definir qué campos son editables y establecer los vínculos entre entidades mediante relaciones de tipo uno a muchos o pertenencia).

Getty Images

Implementación de la Lógica (Controladores)
php artisan make:controller AprendizController --resource (Crea la lógica necesaria para gestionar los módulos. Aquí se programan las respuestas para las peticiones de creación, edición y visualización. Los procesos principales son: index para el listado, store para el registro y destroy para la baja de datos).

Mapa de Navegación (Rutas)
Acceso a los módulos:

Gestión de Centros: /centros

Gestión de Sedes: /sedes

Gestión de Áreas: /areas

Gestión de Programas: /programas

Gestión de Estudiantes: /aprendices

Gestión de Docentes: /instructores

Componentes Visuales (Vistas)
index.blade.php: Es la pantalla principal de cada módulo donde se visualiza el inventario de registros y se encuentran las opciones para añadir nuevos elementos.

create.blade.php: Contiene el formulario de captura donde se ingresa la información técnica del registro para ser enviada y almacenada en el sistema.

edit.blade.php: Interfaz diseñada para modificar registros ya existentes, permitiendo corregir errores o actualizar datos de manera inmediata en la base de datos.

Evidencias de Operación
(En este apartado se adjuntan las capturas de pantalla que demuestran el funcionamiento correcto de cada proceso descrito anteriormente).