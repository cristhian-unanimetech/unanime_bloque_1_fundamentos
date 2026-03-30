# Bloque 1 -  Fundamentos del desarrollo Web
## Cliente - Servidor
* Cliente: programa, dispostivo o usuario que realiza una petición
Ejemplos:
1. Navegador cuando entra a una web
2. Filezilla cuando realiza una conexión
3. Mi ordenador cuando cuando se conecta a una IP por SSH

* Servidor: equipo o sistema que recibe la petición y responde.
1. Un hosting
2. Máquina remota
3. SV SQL

## Concepto API REST
Una API REST es un mecanismo que permite a una aplicación o servidor acceder a un recurso externo dentro de su aplicación.

1. Se accede unicamente mediante URL
2. No tiene estado, cada solicitud trae la información necesaria procesar la misma
3. Se hace mediate HTTP para realizar funciones de bases de datos CRUD (Crear, Leer, Actualizar y Eliminar)

## Conexión a BBDD(MySQL y MongoDB)
Para la conexión a las bases de datos necesitaremos:

* MySQL:
1. Host o IP
3. Puerto
2. Tipo de codificación
3. Servidor Proxy (Opcional)
4. Usuario y contraseña

* MongoDB:
1. Url específico o LocalHost
2. Puede tener autenticación (usuario y contraseña)

## Diferencias entre SQL y NoSQL
### Tipos de modelo
* SQL: 
1. Modelo relacional
2. Formada por tablas (filas y columnas)
3. Estricto, organizado y estructurado
3. Escalable verticalmente (migrar a un sv más grande)

* NoSQL:
1. Modelo no relacional
2. Formadada por colecciones orientadas en columnas
3. Flexible
4. Escalable horizontalmente (servidores, nodos...)

### Conceptos básico SQL (SELECT, INSERT, UPDATE)
Las 3 son tipos de sentencias

SELECT: sirve para recoger información de las tabla
* SELECT * FROM usuarios;
* SELECT nombre FROM usuarios;
* SELECT * usuarios WHERE id=3;

INSERT: Sirve para la inserción de información en nuestras tablas
* INSERT INTO usuarios (nombre, apellido, direccion, rol) VALUES ('Alejandro', 'Ortiz', 'Pozo 21', 'admin');

UPDATE: Sirve para la actualización de datos en nuestras tablas
* UPDATE usuarios SET nombre='Alex' WHERE id=2;
