Alisson Jazmín Peña Cortéz - 19858939

Las capturas las he creado en formato pdf, explicando también como ejecutar los proyectos,
cada uno se encuentra en debida carpeta.

Pasos para la instalación y ejecución
Para ejecutar este proyecto en su entorno local, siga estos pasos:

Requisitos previos:

PHP: Instalación de PHP en el sistema.

Extensión SQL Server: Debe tener instalada la extensión oficial de Microsoft para la conectividad con SQL Server (php_sqlsrv y php_pdo_sqlsrv). Estas deben estar declaradas y habilitadas en su archivo php.ini activo.

SQL Server: Instancia de Microsoft SQL Server en ejecución.

Configuración de la Base de Datos:

Ejecute el script de creación de tablas (script.sql) en SQL Server Management Studio para generar la estructura necesaria.

Asegúrese de que las credenciales de acceso a la base de datos (usuario, contraseña y nombre del servidor) sean correctas.

Ejecución:

Ubique la carpeta del proyecto en la ruta de su preferencia.

Configure los parámetros de conexión en el archivo conexion.php según su entorno local.

Ejecución del servidor: Abra una terminal en la carpeta del proyecto y ejecute el servidor integrado de PHP con el siguiente comando:

Bash
php -S localhost:3000
Abra su navegador y acceda a la dirección: http://localhost:3000/index.php.

Al igual las pruebas están en los pdf mencionados anteriormente.

Lo que aprendí: Comparativa de enfoques
Durante el desarrollo de esta práctica, aprendí a gestionar formularios e inserción de datos utilizando un entorno de desarrollo profesional con conectividad directa a servidores SQL:

Gestión de formularios en PHP: Aprendí a manejar el ciclo de vida de las solicitudes mediante $_POST y el uso del operador de fusión de null (??) para evitar errores de llaves no definidas. También comprendí cómo integrar la lógica de validación de datos dentro del mismo archivo para mantener un flujo de trabajo ágil pero seguro.

Conectividad mediante extensiones: La configuración de la extensión externa para comunicar PHP con SQL Server fue fundamental. Entendí cómo realizar el puente entre un lenguaje web y una base de datos empresarial mediante la correcta habilitación de las librerías sqlsrv en el php.ini.

Integración de base de datos dinámica: Aprendí a llenar componentes de interfaz (como el <select> de "Tipo de beca") directamente mediante consultas SQL, lo que permite que el sistema sea escalable y se actualice automáticamente sin intervención manual.

Control de integridad y errores: Experimenté con la gestión de restricciones de base de datos como las UNIQUE KEY en el DUI, lo cual me obligó a implementar un manejo de errores (captura de códigos 2627) que mejora la experiencia del usuario final al recibir alertas claras sobre registros duplicados, evitando que el sistema muestre errores técnicos crudos.

Aclarar que por espacio, yo no tengo xamp, al igual que dicho programa no me funciona, entonces opte por crear dos bases iguales pero diferentes en cada proyecto.