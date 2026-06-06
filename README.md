# Technologie Chmurowe - Laboratorium 14
**Autor:** Kacper Kot

## Opis Projektu
Zadanie polegało na uruchomieniu zintegrowanego środowiska LEMP (Linux, Nginx, MySQL, PHP) oraz panelu phpMyAdmin przy użyciu Docker Compose. Zaimplementowano zaawansowaną architekturę, spełniającą standardy bezpieczeństwa:
- **Dedykowany obraz PHP**: Zbudowano własny obraz PHP-FPM (na bazie Alpine) z wbudowanym rozszerzeniem `mysqli` (poprzez `Dockerfile`).
- **Bezpieczeństwo (Docker Secrets)**: Hasło do bazy danych jest przekazywane bezpiecznie przy użyciu mechanizmu `secrets`, bez użycia zmiennych środowiskowych z hasłem w formie jawnej.
- **Izolacja sieciowa**: Zastosowano sieci `front_net` oraz `back_net`. Sieć `back_net` posiada flagę `internal: true`, co oznacza całkowitą izolację bazy danych i silników PHP od sieci zewnętrznej.
- **Nginx jako Router**: Serwer Nginx pełni rolę głównego punktu wejścia, obsługując dwa wirtualne serwery (port 4001 dla aplikacji, port 6001 dla phpMyAdmin).

## 2. Uruchomienie środowiska
Budowanie autorskiego obrazu PHP i uruchomienie usług:
```bash
docker compose up -d --build
```
Status uruchomionych kontenerów
```bash
C:\Users\kacka\Desktop\Lab14>docker compose ps
NAME           IMAGE                   COMMAND                  SERVICE         CREATED       STATUS       PORTS
db_server      mysql:8.0               "docker-entrypoint.s…"   mysql_db        3 hours ago   Up 3 hours   3306/tcp, 33060/tcp
nginx_router   nginx:alpine            "/docker-entrypoint.…"   web_router      3 hours ago   Up 3 hours   0.0.0.0:4001->4001/tcp, [::]:4001->4001/tcp, 0.0.0.0:6001->6001/tcp, [::]:6001->6001/tcp
php_engine     lab14-php_processor     "docker-php-entrypoi…"   php_processor   3 hours ago   Up 3 hours   9000/tcp
pma_engine     phpmyadmin:fpm-alpine   "/docker-entrypoint.…"   db_admin        3 hours ago   Up 3 hours   9000/tcp
```

## 3. Uzasadnienie architektury
Zastosowanie internal: true w sieci back_net zapewnia, że kontenery db_server, php_engine oraz pma_engine są całkowicie niedostępne z sieci zewnętrznej. Komunikacja odbywa się wyłącznie za pośrednictwem serwera Nginx (web_router), który posiada interfejsy w obu sieciach, pełniąc rolę bezpiecznego reverse-proxy.

## 4. Działanie
Aplikacja PHP (port 4001): Strona wyświetla komunikat o udanym połączeniu z bazą danych MySQL przy użyciu sterownika mysqli oraz listę dostępnych baz danych.

phpMyAdmin (port 6001): Panel zarządzania bazą danych jest poprawnie serwowany przez Nginx i pozwala na autoryzację oraz operacje na danych.
