CRUD Clientes - PHP POO
=======================

Descripción:
-------------
Este proyecto es un CRUD (Crear, Leer, Actualizar, Eliminar) de clientes usando PHP orientado a objetos y MySQL.

Archivos incluidos:
-------------------
- index.php       → Listado de clientes, búsqueda y tabla.
- formulario.php  → Formulario para agregar y editar clientes.
- Cliente.php     → Clase Cliente con todos los métodos CRUD.
- db.php          → Clase de conexión a la base de datos.
- (opcional) clientesDB.sql → Archivo SQL para crear la base de datos y tabla.

Instrucciones para ejecutar:
-----------------------------
1. Copiar la carpeta 'crudclientes' dentro de htdocs de XAMPP.
2. Abrir XAMPP y asegurarse de que Apache y MySQL estén encendidos.
3. Crear la base de datos 'clientesDB' en phpMyAdmin.
   Tabla 'clientes':
      - id INT AUTO_INCREMENT PRIMARY KEY
      - nombre VARCHAR(100) NOT NULL
      - email VARCHAR(100) NOT NULL
      - telefono VARCHAR(20) NOT NULL
4. Abrir en el navegador: http://localhost/crudclientes/index.php

Uso:
-----
- Agregar Cliente: clic en "Agregar Cliente", llenar el formulario y enviar.
- Editar Cliente: clic en "Editar" junto al cliente deseado, modificar y enviar.
- Eliminar Cliente: clic en "Eliminar" junto al cliente deseado y confirmar.
- Buscar Cliente: escribir el nombre o email en la barra de búsqueda y presionar "Buscar". Las coincidencias se resaltan en la tabla.

Notas:
-------
- El proyecto funciona con XAMPP en Windows.
- No se incluyen estilos CSS; el proyecto es funcional sin ellos.
- La búsqueda solo filtra y resalta coincidencias en nombre o email.

Autor:
-------
[Tu nombre aquí]
