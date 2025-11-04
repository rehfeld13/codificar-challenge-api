#!/bin/bash

if [ $# -eq 0 ]; then
    echo "Project Track API - Docker Helper"
    echo ""
    echo "Usage: ./docker.sh [command]"
    echo ""
    echo "Commands:"
    echo "  up          - Start all containers"
    echo "  down        - Stop all containers"
    echo "  build       - Build containers"
    echo "  restart     - Restart all containers"
    echo "  artisan     - Run artisan command (e.g., ./docker.sh artisan migrate)"
    echo "  composer    - Run composer command (e.g., ./docker.sh composer install)"
    echo "  test        - Run PHPUnit tests"
    echo "  bash        - Access app container bash"
    echo "  logs        - Show container logs"
    echo "  fresh       - Fresh install (rebuild, migrate, seed)"
    exit 0
fi

case "$1" in
    up)
        docker-compose up -d
        ;;
    down)
        docker-compose down
        ;;
    build)
        docker-compose build --no-cache
        ;;
    restart)
        docker-compose restart
        ;;
    artisan)
        shift
        docker-compose exec app php artisan "$@"
        ;;
    composer)
        shift
        docker-compose exec app composer "$@"
        ;;
    test)
        docker-compose exec app php artisan test
        ;;
    bash)
        docker-compose exec app bash
        ;;
    logs)
        docker-compose logs -f
        ;;
    fresh)
        docker-compose down -v
        docker-compose build --no-cache
        docker-compose up -d
        sleep 5
        docker-compose exec app php artisan migrate:fresh --seed
        ;;
    *)
        echo "Invalid command. Use './docker.sh' to see available commands."
        exit 1
        ;;
esac
