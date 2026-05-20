Documentación del proyecto

Introducción:
El sistema de registro tiene como objetivo permitir que nuevos usuarios creen una cuenta proporcionando datos básicos como nombre, correo electrónico y contraseña. 
Por otro lado, el módulo de login permite que los usuarios ya registrados accedan a su área privada. Aquí PHP juega un papel fundamental mediante el uso de sesiones, que permiten mantener la identidad del usuario mientras navega por la aplicación. Si las credenciales son correctas, se inicia una sesión y se redirige al usuario a la sección correspondiente; si no lo son, el sistema muestra mensajes de error claros y accesibles.

Funcionalidades:
El módulo de registro permite que nuevos usuarios creen una cuenta dentro del sistema. Sus funciones esenciales son:
* Captura de datos del usuario: normalmente nombre, correo electrónico y contraseña, aunque puede ampliarse según las necesidades del proyecto.
* Validación de la información: se comprueba que los campos no estén vacíos, que el correo tenga un formato válido y que la contraseña cumpla ciertos requisitos mínimos.
* Prevención de duplicados: se verifica que el correo o el nombre de usuario no estén ya registrados en la base de datos.
* Inserción en la base de datos: una vez validados y procesados, los datos se guardan de forma segura para permitir el acceso futuro del usuario.

El módulo de login permite que los usuarios registrados accedan a su área privada. Sus funciones principales incluyen:
* Autenticación de credenciales: se compara el correo y la contraseña introducidos con los datos almacenados en la base de datos.
* Gestión de sesiones: si las credenciales son correctas, se inicia una sesión que mantiene al usuario identificado mientras navega por la aplicación.
* Control de acceso: se restringe el acceso a páginas internas, permitiendo que solo usuarios autenticados puedan ver ciertos contenidos o realizar determinadas acciones.
* Cierre de sesión (logout): permite finalizar la sesión y limpiar los datos almacenados, garantizando la seguridad del usuario.



Diagrama de clase de User, Diagrama de sequencias de Login y Registro:

USER
           



     Class diagram

+---------------------------+
|      UserController       |
+---------------------------+
| + login(email, pass)     |
| + register(datos...)      |
| + logout()                |
+---------------------------+

            ^
            |
         use|
            |

+---------------------------+
|       conexion.php        |
+---------------------------+
| + conectarBD()            |
+---------------------------+




LOGIN

     

   Sequence diagram for Login

User        login_Admin.php     UserController     Base de Datos
 |                |                   |                   |
 |  POST name,email,pass,gender       |                   |
 |--------------->|                   |                   |
 |                | validar campos    |                   |
 |                | (test_input)      |                   |
 |                |                   |                   |
 |                | si OK ? login()   |                   |
 |                |------------------>|                   |
 |                |                   | SELECT usuario    |
 |                |                   |------------------>| 
 |                |                   | resultado         |
 |                |                   |<------------------|
 |                | respuesta login   |                   |
 |                |<------------------|                   |
 | redirige según rol                 |                   |
 |<---------------|                   |                   |


REGISTRO

       Sequence diagram for Register

User        registro.php       UserController     Base de Datos
 |                |                   |                   |
 | POST datos registro                |                   |
 |--------------->|                   |                   |
 |                | validar campos    |                   |
 |                | (test_input)      |                   |
 |                |------------------>|                   |
 |                |                   | INSERT usuario    |
 |                |                   |------------------>| 
 |                |                   | confirmación      |
 |                |                   |<------------------|
 |                | respuesta         |                   |
 |                |<------------------|                   |
 | mensaje éxito/error                |                   |
 |<---------------|                   |                   |



LOGOUT

       Sequence diagram for Register

User        registro.php       UserController     Base de Datos
 |                |                   |                   |
 | POST datos registro                |                   |
 |--------------->|                   |                   |
 |                | validar campos    |                   |
 |                | (test_input)      |                   |
 |                |------------------>|                   |
 |                |                   | INSERT usuario    |
 |                |                   |------------------>| 
 |                |                   | confirmación      |
 |                |                   |<------------------|
 |                | respuesta         |                   |
 |                |<------------------|                   |
 | mensaje éxito/error                |                   |
 |<---------------|                   |                   |








