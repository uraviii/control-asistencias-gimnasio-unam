-- Crea la base de datos dedicada a las pruebas automatizadas.
-- IMPORTANTE: la suite de tests BORRA y recrea todas las tablas de esta base
-- en cada corrida (RefreshDatabase), por eso está separada de la de desarrollo.
CREATE DATABASE IF NOT EXISTS control_asistencias_gym_testing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON control_asistencias_gym_testing.* TO 'gym_user'@'%';

FLUSH PRIVILEGES;