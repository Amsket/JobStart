PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS usuarios (
  id TEXT PRIMARY KEY,
  nombre TEXT NOT NULL,
  correo TEXT NOT NULL UNIQUE COLLATE NOCASE,
  clave_hash TEXT NOT NULL,
  rol TEXT NOT NULL CHECK (rol IN ('estudiante', 'publicador', 'administrador')),
  creado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS perfiles (
  usuario_id TEXT PRIMARY KEY REFERENCES usuarios(id) ON DELETE CASCADE,
  biografia TEXT NOT NULL DEFAULT '',
  github_url TEXT NOT NULL DEFAULT '',
  portafolio_url TEXT NOT NULL DEFAULT '',
  linkedin_url TEXT NOT NULL DEFAULT '',
  actualizado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS habilidades (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  usuario_id TEXT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  nombre TEXT NOT NULL,
  UNIQUE (usuario_id, nombre)
);

CREATE TABLE IF NOT EXISTS proyectos (
  id TEXT PRIMARY KEY,
  usuario_id TEXT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  titulo TEXT NOT NULL,
  descripcion TEXT NOT NULL,
  tecnologias TEXT NOT NULL DEFAULT '',
  repositorio_url TEXT NOT NULL DEFAULT '',
  evidencia_url TEXT NOT NULL DEFAULT '',
  creado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS oportunidades (
  id TEXT PRIMARY KEY,
  publicador_id TEXT NOT NULL REFERENCES usuarios(id) ON DELETE RESTRICT,
  titulo TEXT NOT NULL,
  organizacion TEXT NOT NULL,
  tipo TEXT NOT NULL,
  modalidad TEXT NOT NULL,
  descripcion TEXT NOT NULL,
  fecha_cierre TEXT NOT NULL,
  estado TEXT NOT NULL DEFAULT 'publicada' CHECK (estado IN ('publicada', 'cerrada')),
  creado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS oportunidad_habilidades (
  oportunidad_id TEXT NOT NULL REFERENCES oportunidades(id) ON DELETE CASCADE,
  nombre TEXT NOT NULL,
  PRIMARY KEY (oportunidad_id, nombre)
);

CREATE TABLE IF NOT EXISTS postulaciones (
  id TEXT PRIMARY KEY,
  oportunidad_id TEXT NOT NULL REFERENCES oportunidades(id) ON DELETE CASCADE,
  estudiante_id TEXT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  mensaje TEXT NOT NULL,
  estado TEXT NOT NULL DEFAULT 'pendiente' CHECK (estado IN ('pendiente', 'aceptada', 'rechazada')),
  creada_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (oportunidad_id, estudiante_id)
);

CREATE INDEX IF NOT EXISTS indice_oportunidades_cierre ON oportunidades(fecha_cierre);
CREATE INDEX IF NOT EXISTS indice_oportunidades_publicador ON oportunidades(publicador_id);
CREATE INDEX IF NOT EXISTS indice_postulaciones_estudiante ON postulaciones(estudiante_id, creada_en DESC);
CREATE INDEX IF NOT EXISTS indice_postulaciones_oportunidad ON postulaciones(oportunidad_id, estado);
CREATE INDEX IF NOT EXISTS indice_habilidades_nombre ON habilidades(nombre COLLATE NOCASE);
CREATE INDEX IF NOT EXISTS indice_oportunidad_habilidades_nombre ON oportunidad_habilidades(nombre COLLATE NOCASE);
