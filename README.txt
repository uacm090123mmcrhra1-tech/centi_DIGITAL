CENTINELA DIGITAL - versión corregida para XAMPP

REQUISITOS
- XAMPP con Apache, MySQL y PHP (extensiones mysqli y fileinfo habilitadas).
- Navegador web.

INSTALACIÓN
1. Descomprime la carpeta centinela_DIGITAL dentro de C:\\xampp\\htdocs\\.
2. Abre el panel de XAMPP e inicia Apache y MySQL.
3. Entra a http://localhost/phpmyadmin/
4. Importa el archivo centi_digital.sql incluido en este ZIP.
5. Abre http://localhost/centinela_DIGITAL/

CONEXIÓN
La conexión está implementada en conexion.php. Configuración predeterminada:
- Servidor: localhost
- Puerto: 3306
- Usuario: root
- Contraseña: vacía
- Base de datos: centi_digital

Si tu instalación de MySQL tiene otra contraseña o puerto, modifica únicamente conexion.php.

ARCHIVOS
- conexion.php: conexión mysqli a la base de datos.
- lib.php: funciones compartidas y carga conexion.php.
- guardar_registro.php: registra persona y usuario.
- validar_login.php: valida inicio de sesión.
- guardar_reportes.php: guarda reportes y evidencias.
- reporte.php: formulario de reportes.

IMPORTANTE
El formulario llama a guardar_reportes.php (nombre real del archivo). Se corrigió la referencia anterior a guardar_reporte.php.
No se redirige a seguimiento.php porque ese archivo no existe en este proyecto.

ADMINISTRADOR
1. Registra una cuenta desde la página.
2. En phpMyAdmin abre centi_digital > usuario > Examinar.
3. Cambia Atributo de la cuenta autorizada de "Activo" a "admin".
4. Cierra sesión e inicia nuevamente.

La carpeta evidencias se crea automáticamente al guardar archivos. Asegúrate de que Apache tenga permisos de escritura en la carpeta del proyecto.


CAMBIO DE UBICACIÓN:
Los reportes guardan dirección y coordenadas GPS en la tabla ubicacion. Ya no se usa la tabla evidencia ni se suben archivos. Importa centi_digital.sql en phpMyAdmin.
