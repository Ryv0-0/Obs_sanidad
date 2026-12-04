OBS SANIDAD - BASE NUEVA
========================

Destino solicitado:
C:\Users\LENOVO\Desktop\Trabajos Alcaldia\Observatorio_sanidad

IMPORTANTE:
1. Haz una copia de seguridad de la carpeta anterior antes de reemplazar nada.
2. El sistema incluye autenticación por cédula, panel de registros, catálogo de formatos,
   gestión de usuarios y establecimientos, y carga protegida de anexos.
3. Conserva los formularios y plantillas institucionales originales. La revisión de texto
   afecta únicamente los formularios que tenían caracteres codificados incorrectamente.
4. No sobrescribas tu base de datos original. Haz una copia de seguridad antes de ejecutar
   cualquier ajuste de base de datos.

INSTALACIÓN
-----------
A. Descomprime el contenido de OBS_SANIDAD_NUEVO directamente dentro de:
   C:\Users\LENOVO\Desktop\Trabajos Alcaldia\Observatorio_sanidad

B. Abre config\config.php y revisa usuario/contraseña MySQL.
   Para el respaldo database\base_De_datos_actual.sql, la base de datos es obs_sanidad.
   Por defecto XAMPP suele usar root sin contraseña en local:
   DB_HOST=127.0.0.1, DB_NAME=obs_sanidad, DB_USER=root, DB_PASS=

C. Importa el respaldo si aún no está en MySQL. Haz una copia de seguridad y ejecuta
   primero database\ajustes_iniciales.sql y luego database\ajustes_panel.sql sobre
   obs_sanidad. La primera conserva los campos originales de usuarios (nombre, cédula,
   username, contraseña, teléfono y correo) y agrega los alias requeridos por el panel.
   La segunda prepara formatos guardados, establecimientos, anexos y coordenadas.
   Ninguno de estos ajustes elimina tablas ni registros. No ejecutes
   crear_bd_completa.sql sobre una base con datos.

D. Para asignar cédula y contraseña al administrador existente:
   1. Abre en el navegador: http://localhost/Observatorio_sanidad/setup_admin.php
   2. Escribe la cédula que debe usar el administrador y una contraseña de al menos 10 caracteres.
   3. El asistente actualiza un administrador existente o crea uno, y solo funciona desde localhost.
   4. Después de guardar, ELIMINA setup_admin.php del proyecto.

E. Los usuarios creados desde Gestión de usuarios reciben como contraseña inicial la misma
   cédula usada para iniciar sesión. Se recomienda pedir al administrador que la cambie
   desde Gestión de usuarios después del primer acceso.

F. En “Actas y formatos” abre “Anexos registrados” para filtrar, editar, exportar o
   eliminar formatos vinculados. La exportación conjunta genera un PDF con los formatos
   seleccionados; el máximo por informe es 100. La eliminación de un formato con otros
   anexos dependientes se bloquea hasta que se eliminen primero esos anexos.

G. En los formatos, usa el botón “+” junto a cada firma para añadir otro firmante con los
   campos de esa sección. Las firmas y sus datos se guardan con el acta y aparecen al exportarla.

H. Abre:
   http://localhost/Observatorio_sanidad/

Si tu carpeta se llama distinto en htdocs, la URL debe coincidir con ese nombre.
Si trabajas directamente desde Desktop y no desde htdocs, crea un Alias de Apache o copia
el proyecto a htdocs; XAMPP no sirve automáticamente cualquier carpeta del Escritorio.

PRUEBAS
-------
- Inicia Apache y MySQL.
- Comprueba que el login aparezca centrado y se adapte a móvil/tablet.
- Prueba cédula incorrecta, contraseña incorrecta y usuario inactivo.
- Prueba mostrar/ocultar contraseña.
- Verifica cierre de sesión y que no permita volver al panel con el botón Atrás.

NOTA SOBRE DATOS ANTERIORES
---------------------------
Si el asistente de administrador no encuentra una cuenta existente, crea una cuenta nueva.
El asistente de configuración debe eliminarse después de completar la configuración inicial.
