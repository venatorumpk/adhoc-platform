| Comando    | Descripción                                                                                      | Ejemplo                                    |
| ---------- | ------------------------------------------------------------------------------------------------ | ------------------------------------------ |
| `adhoc`    | Cambia automáticamente al directorio del proyecto.                                               | `adhoc`                                    |
| `gs`       | Muestra el estado del repositorio (`git status`).                                                | `gs`                                       |
| `ga`       | Agrega todos los cambios al área de preparación (`git add .`).                                   | `ga`                                       |
| `gc`       | Crea un commit con el mensaje indicado.                                                          | `gc "feat: create header"`                 |
| `gp`       | Envía la rama actual al remoto (`git push`).                                                     | `gp`                                       |
| `gl`       | Obtiene los últimos cambios del remoto (`git pull`).                                             | `gl`                                       |
| `gb`       | Lista las ramas locales (`git branch`).                                                          | `gb`                                       |
| `gco`      | Cambia de rama (`git checkout`).                                                                 | `gco develop`                              |
| `gd`       | Muestra las diferencias sin confirmar (`git diff`).                                              | `gd`                                       |
| `glog`     | Muestra el historial gráfico de Git.                                                             | `glog`                                     |
| `gfinish`  | Finaliza una sesión: agrega cambios, hace commit, push y muestra el estado final.                | `gfinish "feat: implement header"`         |
| `gsprint`  | Muestra el dashboard del proyecto: rama, estado, último commit, historial y resumen del backlog. | `gsprint`                                  |
| `gbacklog` | Agrega una idea al backlog con prioridad y categoría.                                            | `gbacklog h ux "Asistente de diagnóstico"` |

| Código | Prioridad |
| ------ | --------- |
| `h`    | Alta      |
| `m`    | Media     |
| `l`    | Baja      |

| Código     | Uso                        |
| ---------- | -------------------------- |
| `ux`       | Experiencia de usuario     |
| `ui`       | Interfaz                   |
| `seo`      | Posicionamiento            |
| `infra`    | Infraestructura            |
| `docs`     | Documentación              |
| `wp`       | WordPress                  |
| `woo`      | WooCommerce                |
| `core`     | Plugin `adhoc-core`        |
| `theme`    | Child Theme                |
| `perf`     | Rendimiento                |
| `security` | Seguridad                  |
| `api`      | Integraciones              |
| `dev`      | Herramientas de desarrollo |

adhoc          # Entrar al proyecto
gsprint        # Ver el estado del proyecto

# Trabajar...

gbacklog h seo "Crear Schema FAQ"

# Seguir trabajando...

gfinish "feat: implement homepage header"






