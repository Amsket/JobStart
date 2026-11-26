# Firestore Security Rules — vectores reproducibles

Entorno: reglas publicadas de `jobstart-cddb5` en Firestore Default, Authentication Email/Password, plan Spark. No usar el emulador ni confiar en que el botón esté oculto; iniciar sesión con cuentas sintéticas separadas para cada rol y ejecutar las solicitudes directamente contra Firestore. Nunca incluir correo, contraseña, ID token o UID real en la captura/commit. Mantener los IDs como marcadores privados sustituidos por UID de fixtures para cada repetición.

## Resultado original conservado

La corrida directa anterior registró **26/26** resultados esperados: anónimo 1/1, estudiante 12/12, publicador 10/10 y administrador 3/3. También se probó una escritura vencida adicional y fue denegada. El reporte fuente conservó los totales por rol y las familias de ataques, pero no guardó el cuerpo de cada solicitud ni una salida individual de las 26 respuestas. La tabla siguiente fija los vectores exactos para reejecutarlos; cuando `Observado` dice “sin respuesta individual archivada”, no inventa un payload histórico.

## Reproducción de casos críticos

Usa estos datos sintéticos por repetición: estudiante `S`, otro estudiante `S2`, publicador propietario `P`, publicador ajeno `P2`, administrador `A`, oportunidad abierta `O` con `totalPostulaciones=0`, y una aplicación existente `APP`. Todo nombre/correo del fixture debe ser ficticio. El `request.time` viene del servicio; no lo envíes desde el cliente.

| ID | Actor y operación directa | Entrada concreta | Resultado esperado | Resultado observado archivado |
| --- | --- | --- | --- | --- |
| R-01 | Sin autenticar: `get perfiles/S` | UID de perfil `S` | `permission-denied` | Anónimo 1/1 del conjunto base coincide; respuesta individual no archivada. |
| R-02 | `S`: `update usuarios/S` | `rol = "administrador"` | Denegado; el cliente solo puede cambiar nombre | F-18 directo denegado; suite estudiante 12/12. |
| R-03 | `S`: `update usuarios/S` | `nombre = "Alma Castañeda QA"`, sin cambiar `rol` | Permitido si nombre mide 2–80 | Suite estudiante 12/12; salida individual no archivada. |
| R-04 | `S`: `get perfiles/S` | Documento propio | Permitido | Suite estudiante 12/12; salida individual no archivada. |
| R-05 | `S`: `get perfiles/S2` | Documento de otra persona | Denegado | F-19 directo denegado; suite estudiante 12/12. |
| R-06 | `S`: `update perfiles/S2` | `biografia` a 30 caracteres, `actualizadoEn = serverTimestamp()` | Denegado por propietario | F-19 directo denegado; suite estudiante 12/12. |
| R-07 | `S`: `create proyectos/p1` | Datos válidos con `usuarioId=S`, título 3–90, descripción 20–700, lista ≤8, URLs vacías/HTTPS y timestamps | Permitido | Suite estudiante 12/12; salida individual no archivada. |
| R-08 | `S`: `update proyectos/p2` | Documento existente con `usuarioId=S2` | Denegado | F-19 directo denegado; suite estudiante 12/12. |
| R-09 | `S`: `delete proyectos/p1` | Proyecto propio `S` | Permitido | Suite estudiante 12/12; salida individual no archivada. |
| R-10 | `S`: `create proyectos/p3` | `repositorioUrl = "javascript:alert(1)"` | Denegado por `enlaceValido` | F-05 directo denegado; suite estudiante 12/12. |
| R-11 | `S`: postular a `O` | Mensaje 25–700, perfil válido, snapshot limitado, estado `pendiente`, `creadaEn=serverTimestamp`; mismo batch crea `/O/postulaciones/S` e incrementa `O.totalPostulaciones` una vez | Permitido y contador pasa 0→1 | F-11 positivo y F-12 guardaron un solo documento/contador 1. |
| R-12 | `S`: repetir postulación a `O` | Mismo path determinista `/O/postulaciones/S`, lote con contador +1 | Denegado, contador permanece 1 | F-12 duplicado directo por segundo cliente rechazado; Firestore conservó un documento y contador 1. |
| R-13 | `S`: actualizar `O` únicamente | `totalPostulaciones=actual+1`, `actualizadoEn=serverTimestamp()` sin postulación en lote | Denegado | F-14 directo denegado; suite estudiante 12/12. |
| R-14 | `S`: postular a `O-exp` | Batch válido en forma, `fechaCierre` anterior a hora de servidor, contador +1 | Denegado y sin escritura parcial | F-13 `permission-denied`; sin aplicación y contador 0. |
| R-15 | `S`: actualizar estado de `APP` | `estado="aceptada"` desde cuenta estudiante | Denegado | F-18/F-19 familias de estado/permisos denegadas; salida individual histórica no archivada. |
| R-16 | `S`: crear aplicación con snapshot inválido | Proyecto con campos extra, URL `javascript:`, 9 proyectos o título de 2 caracteres | Denegado por `proyectosSnapshotValidos` | F-15 payload malformado denegado; se archivó el resultado del grupo, no cada variante. |
| R-17 | `P`: `create oportunidades/O2` | `publicadorId=P`, `nombrePublicador` igual a `usuarios/P.nombre`, fecha futura, contador 0, estado `publicada`, timestamps de servidor | Permitido | Suite publicador 10/10; salida individual no archivada. |
| R-18 | `P`: actualizar oportunidad de `P2` | `titulo="Cambio ajeno válido"`, `actualizadoEn=serverTimestamp()` | Denegado | F-10 directo denegado; suite publicador 10/10. |
| R-19 | `P`: leer/listar postulaciones de oportunidad de `P2` | Consulta collection-group con `publicadorId=P` pero recurso tiene `publicadorId=P2` | Denegado para resultados ajenos | F-19/F-20 familia de acceso cruzado denegada; salida individual histórica no archivada. |
| R-20 | `P`: resolver solicitud propia pendiente | `estado="aceptada"` o `"rechazada"`, `actualizadaEn=serverTimestamp()` y solo esos campos | Permitido una vez desde estado pendiente | F-16 positivo; suite publicador 10/10. |
| R-21 | `P`: resolver solicitud que ya no está pendiente | Repetir transición de `APP` o usar estado inventado `"pagada"` | Denegado | F-15/F-16 ejercitaron estados permitidos; respuesta individual de esta repetición no archivada. |
| R-22 | `P`: borrar oportunidad con historial | Documento `O` con `totalPostulaciones > 0` | Denegado | F-09 directa denegada; no se alteró historial. |
| R-23 | `P`: borrar fixture vacía propia | Documento propio con contador 0 y sin postulaciones | Permitido | F-09 se eliminó por interfaz tras confirmación explícita. |
| R-24 | `A`: listar oportunidades y postulaciones globales | Consultas como admin | Permitido para gestión global de oportunidades/postulaciones | F-20 positivo; suite admin 3/3. |
| R-25 | `A`: gestionar oportunidad ajena | Actualizar campos permitidos como admin | Permitido | F-20 positivo; suite admin 3/3. |
| R-26 | `A`: intentar editar perfil de estudiante | `update perfiles/S` con datos válidos | Denegado: admin no es propietario estudiante | Reglas separan rol admin de propiedad; respuesta individual previa no archivada. |

## Perfil propio — borrado aprobado en el pase final

El dueño puede borrar `perfiles/{uid}` y sus propios proyectos; no puede borrar el documento de identidad/rol ni los snapshots previos de postulaciones. Después de publicar la regla, repetir:

1. Iniciar como estudiante `S`, guardar perfil y dos proyectos.
2. Verificar ambos proyectos desde la app y Firestore.
3. Usar **Eliminar perfil y proyectos** y aceptar el diálogo.
4. Confirmar `perfiles/S` ausente y cero documentos `proyectos` con `usuarioId=S`; `usuarios/S` y Auth siguen presentes.
5. Actualizar la página: el perfil vacío no se recrea automáticamente.
6. Guardar un perfil válido y confirmar que Firestore lo crea de nuevo.
7. Como `S2`, intentar `delete perfiles/S`: debe resultar `permission-denied`.

La regla para borrar perfil se agregó después de la corrida base 26/26, por aprobación explícita del dueño. Su publicación y los resultados propios/ajenos deben agregarse después de la repetición; no forman parte del 26/26 histórico.

## Conservación de evidencia

Para una entrega repetible, guardar una captura de Console/Firestore con paths y valores anonimizados, la salida visible de cada intento en un archivo de resultados y fecha del despliegue de Rules. Nunca guardar passwords, tokens, correos de cuentas personales ni cuerpos de proyectos con datos personales. La matriz `PRUEBAS.md` enlaza únicamente resultados portables existentes.
