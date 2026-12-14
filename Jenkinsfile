
pipeline {
    agent any

    options {
        disableConcurrentBuilds()
    }

    environment {
        APP_ENV = 'testing'
        APP_DEBUG = 'false'

        DB_CONNECTION = 'pgsql'
        DB_HOST = '127.0.0.1'
        DB_PORT = '5432'
        DB_DATABASE = 'pharmacy_ci'

        DOCKER_IMAGE = 'pharmacien-app:latest'

        TRIVY_IMAGE = 'aquasec/trivy@sha256:6c905f47039ccead7e05e9c452b9a880e02d5a410d7eb6b70fa71fd9f7f54a36'

        DAST_TARGET = 'http://127.0.0.1:8001'

        SONAR_PROJECT_KEY = 'zakaariaa_PharmacienApplication'
        SONAR_ORG = 'zakaariaa'
    }

    stages {

        // 1. CHECKOUT
        stage('Checkout') {
            steps {
                echo 'Cloning PharmacienApplication...'
                checkout scm

                sh '''
                    echo "========== CHECKOUT DIAGNOSTIC =========="
                    git branch --show-current
                    git rev-parse HEAD
                    git log -1 --oneline
                    git remote -v
                    echo "=========================================="
                '''
            }
        }

        // 2. COMPOSER INSTALL
        stage('Composer Install') {
            steps {
                sh '''
                    composer install \
                        --no-interaction \
                        --prefer-dist \
                        --no-progress \
                        --optimize-autoloader
                '''
            }
        }

        // 3. NPM INSTALL
        stage('NPM Install') {
            steps {
                sh 'npm ci'
            }
        }

        // 4. FRONTEND BUILD
        stage('Frontend Build') {
            steps {
                sh 'npm run build'
            }
        }

        // 5. LARAVEL SETUP
        stage('Laravel Setup') {
            steps {
                sh '''
                    cp .env.example .env
                    php artisan key:generate --force
                    mkdir -p reports
                '''
            }
        }

        // 6. CODE QUALITY - PINT
        stage('Code Quality - Pint') {
            steps {
                sh '''
                    vendor/bin/pint --test
                '''
            }
        }

        // 7. DEPENDENCY AUDIT
        stage('Dependency Audit') {
            steps {
                sh '''
                    composer audit
                    npm audit --audit-level=high
                '''
            }
        }

        // 8. DATABASE + PHPUNIT
        stage('Tests - PHPUnit') {
            steps {
                withCredentials([
                    usernamePassword(
                        credentialsId: 'postgres-ci',
                        usernameVariable: 'DB_USERNAME',
                        passwordVariable: 'DB_PASSWORD'
                    )
                ]) {
                    sh '''
                        set -e

                        export PGPASSWORD="$DB_PASSWORD"

                        echo "Checking PostgreSQL database..."

                        DB_EXISTS=$(psql \
                            -h "$DB_HOST" \
                            -p "$DB_PORT" \
                            -U "$DB_USERNAME" \
                            -d postgres \
                            -tAc "SELECT 1 FROM pg_database WHERE datname = '$DB_DATABASE'")

                        if [ "$DB_EXISTS" != "1" ]; then
                            echo "Creating database $DB_DATABASE..."

                            createdb \
                                -h "$DB_HOST" \
                                -p "$DB_PORT" \
                                -U "$DB_USERNAME" \
                                "$DB_DATABASE"
                        else
                            echo "Database already exists."
                        fi

                        export DB_CONNECTION=pgsql
                        export DB_HOST="$DB_HOST"
                        export DB_PORT="$DB_PORT"
                        export DB_DATABASE="$DB_DATABASE"
                        export DB_USERNAME="$DB_USERNAME"
                        export DB_PASSWORD="$DB_PASSWORD"

                        php artisan config:clear
                        php artisan migrate:fresh --force

                        php artisan test \
                            --log-junit reports/phpunit.xml
                    '''
                }
            }
        }

        // 9. SONARCLOUD
        stage('SonarCloud Analysis') {
            steps {
                withCredentials([
                    string(
                        credentialsId: 'sonar-token',
                        variable: 'SONAR_TOKEN'
                    )
                ]) {
                    sh '''
                        set -e

                        echo "Starting SonarCloud analysis..."

                        docker run --rm \
                            -e SONAR_HOST_URL=https://sonarcloud.io \
                            -e SONAR_TOKEN="$SONAR_TOKEN" \
                            -e SONAR_SCANNER_JAVA_OPTS="-Djava.net.preferIPv4Stack=true -Djava.net.preferIPv6Addresses=false" \
                            -v "$(pwd):/usr/src" \
                            -w /usr/src \
                            sonarsource/sonar-scanner-cli
                    '''
                }
            }
        }

        // 10. SAST - SEMGREP
        stage('SAST - Semgrep') {
            steps {
                sh '''
                    set -e

                    mkdir -p reports

                    docker run --rm \
                        -v "$(pwd):/src" \
                        semgrep/semgrep \
                        semgrep scan \
                        --config p/php \
                        --json \
                        --output /src/reports/semgrep.json \
                        --exclude vendor \
                        --exclude node_modules \
                        /src
                '''
            }
        }

        // 11. DOCKER BUILD + TRIVY
        stage('Docker Build + Trivy') {
            when {
                expression {
                    fileExists('Dockerfile')
                }
            }

            steps {
                sh '''
                    set -e

                    echo "========== DOCKER BUILD =========="

                    docker build -t "$DOCKER_IMAGE" .

                    mkdir -p reports
                    mkdir -p /var/lib/jenkins/.cache/trivy

                    echo "========== TRIVY FULL REPORT =========="

                    docker run --rm \
                        -v /var/run/docker.sock:/var/run/docker.sock \
                        -v /var/lib/jenkins/.cache/trivy:/root/.cache/trivy \
                        -v "$WORKSPACE:/work" \
                        "$TRIVY_IMAGE" \
                        image \
                        --skip-db-update \
                        --severity HIGH,CRITICAL \
                        --exit-code 0 \
                        --format json \
                        --output /work/reports/trivy.json \
                        "$DOCKER_IMAGE"

                    echo "Trivy JSON report generated."

                    echo "========== TRIVY SECURITY GATE =========="

                    docker run --rm \
                        -v /var/run/docker.sock:/var/run/docker.sock \
                        -v /var/lib/jenkins/.cache/trivy:/root/.cache/trivy \
                        "$TRIVY_IMAGE" \
                        image \
                        --skip-db-update \
                        --ignore-unfixed \
                        --scanners vuln \
                        --severity CRITICAL \
                        --exit-code 1 \
                        "$DOCKER_IMAGE"

                    echo "No CRITICAL vulnerability with a known fix."
                '''
            }
        }

        // 12. DAST - OWASP ZAP
        stage('DAST - OWASP ZAP') {
            steps {
                withCredentials([
                    usernamePassword(
                        credentialsId: 'postgres-ci',
                        usernameVariable: 'DB_USERNAME',
                        passwordVariable: 'DB_PASSWORD'
                    )
                ]) {
                    sh '''
                        set -e

                        mkdir -p reports
                        chmod 775 reports

                        echo "Starting Laravel application..."

                        export DB_USERNAME="$DB_USERNAME"
                        export DB_PASSWORD="$DB_PASSWORD"

                        php artisan config:clear

                        php artisan serve \
                            --host=0.0.0.0 \
                            --port=8001 \
                            > reports/laravel-server.log 2>&1 &

                        echo $! > reports/laravel-server.pid

                        echo "Waiting for Laravel..."

                        READY=0

                        for i in $(seq 1 30); do
                            if curl -fsS "$DAST_TARGET" > /dev/null; then
                                READY=1
                                echo "Laravel is ready."
                                break
                            fi

                            sleep 2
                        done

                        if [ "$READY" -ne 1 ]; then
                            echo "Laravel failed to start."
                            cat reports/laravel-server.log
                            exit 1
                        fi

                        echo "Laravel is ready for DAST."

                        echo "Starting OWASP ZAP..."

                        docker run --rm \
                            --user root \
                            --network host \
                            -v "$WORKSPACE/reports:/zap/wrk/:rw" \
                            ghcr.io/zaproxy/zaproxy:stable \
                            zap-baseline.py \
                            -I \
                            -t "$DAST_TARGET" \
                            -J zap-report.json \
                            -r zap-report.html

                        echo "========== ZAP REPORTS =========="

                        ls -lh reports/zap-report.*

                        echo "ZAP scan completed."
                    '''
                }
            }
        }

        // 13. DEPLOY TO PRODUCTION
        stage('Deploy') {
            steps {
                sh '''
                    set -eu

                    PROJECT_DIR="/home/zakaria/projets/PharmacienApplication"
                    COMPOSE_FILE="$PROJECT_DIR/docker-compose.yml"

                    echo "========== DEPLOYMENT STARTED =========="

                    # Vérifier les chemins
                    test -d "$PROJECT_DIR"
                    test -f "$COMPOSE_FILE"
                    test -s "$PROJECT_DIR/.env"

                    # Vérifier le commit Jenkins
                    test -n "${GIT_COMMIT:-}"

                    echo "Jenkins commit: $GIT_COMMIT"

                    # Récupérer la branche de production
                    git -C "$PROJECT_DIR" fetch origin upgrade-laravel-12

                    REMOTE_COMMIT=$(git -C "$PROJECT_DIR" rev-parse FETCH_HEAD)

                    # Refuser un déploiement si GitHub a changé
                    if [ "$REMOTE_COMMIT" != "$GIT_COMMIT" ]; then
                        echo "ERROR: GitHub branch changed during pipeline."
                        echo "Run the pipeline again before deployment."
                        exit 1
                    fi

                    # Mettre à jour le code de production
                    git -C "$PROJECT_DIR" checkout -B upgrade-laravel-12 "$GIT_COMMIT"

                    # Vérifier les fichiers nécessaires
                    test -d "$WORKSPACE/vendor"
                    test -d "$WORKSPACE/public/build"

                    # Synchroniser les dépendances Composer
                    echo "Synchronizing Composer dependencies..."

                    rm -rf "$PROJECT_DIR/vendor"
                    cp -a "$WORKSPACE/vendor" "$PROJECT_DIR/vendor"

                    # Synchroniser les fichiers frontend
                    echo "Synchronizing frontend build..."

                    rm -rf "$PROJECT_DIR/public/build"
                    cp -a "$WORKSPACE/public/build" "$PROJECT_DIR/public/build"

                    # Synchroniser le manifeste Laravel Composer
                    mkdir -p "$PROJECT_DIR/bootstrap/cache"

                    find "$PROJECT_DIR/bootstrap/cache" \
                        -maxdepth 1 -type f -name '*.php' -delete

                    cp -R "$WORKSPACE/bootstrap/cache/." \
                        "$PROJECT_DIR/bootstrap/cache/"

                    # Vérifier le fichier de production
                    test -s "$PROJECT_DIR/.env"

                    if ! grep -q '^DB_PASSWORD=.' "$PROJECT_DIR/.env"; then
                        echo "ERROR: DB_PASSWORD is missing."
                        exit 1
                    fi

                    # Vérifier que l'image analysée par Trivy existe
                    docker image inspect "$DOCKER_IMAGE" > /dev/null

                    # Vérifier la configuration Docker Compose
                    docker compose \
                        --project-directory "$PROJECT_DIR" \
                        --env-file "$PROJECT_DIR/.env" \
                        -f "$COMPOSE_FILE" \
                        config --quiet

                    echo "========== RESTARTING APPLICATION =========="

                    # Ne pas redémarrer PostgreSQL
                    # Ne pas supprimer le volume pgdata
                    docker compose \
                        --project-directory "$PROJECT_DIR" \
                        --env-file "$PROJECT_DIR/.env" \
                        -f "$COMPOSE_FILE" \
                        up -d \
                        --no-deps \
                        --no-build \
                        --force-recreate \
                        app web

                    # Nettoyer les caches Laravel
                    docker compose \
                        --project-directory "$PROJECT_DIR" \
                        --env-file "$PROJECT_DIR/.env" \
                        -f "$COMPOSE_FILE" \
                        exec -T app php artisan optimize:clear

                    echo "========== CONTAINER STATUS =========="

                    docker compose \
                        --project-directory "$PROJECT_DIR" \
                        --env-file "$PROJECT_DIR/.env" \
                        -f "$COMPOSE_FILE" \
                        ps

                    # Vérifier la disponibilité HTTP
                    echo "========== HTTP HEALTH CHECK =========="

                    READY=0

                    for i in $(seq 1 30); do
                        if curl -fsS http://127.0.0.1:8000/ > /dev/null; then
                            READY=1
                            echo "Application is accessible."
                            break
                        fi

                        sleep 2
                    done

                    if [ "$READY" -ne 1 ]; then
                        echo "ERROR: Application is not accessible."

                        docker compose \
                            --project-directory "$PROJECT_DIR" \
                            --env-file "$PROJECT_DIR/.env" \
                            -f "$COMPOSE_FILE" \
                            logs --tail=100 app web

                        exit 1
                    fi

                    echo "========== DEPLOYMENT SUCCESS =========="
                    echo "Application: http://192.168.1.165:8000"
                '''
            }
        }
    }

    // POST ACTIONS
    post {

        always {
            echo 'Pipeline execution finished.'

            sh '''
                if [ -f reports/laravel-server.pid ]; then
                    kill "$(cat reports/laravel-server.pid)" 2>/dev/null || true
                    rm -f reports/laravel-server.pid
                fi

                rm -f .env

                if [ -d reports ]; then
                    chmod -R u+rwX,go+rX reports || true
                fi
            '''

            junit(
                testResults: 'reports/phpunit.xml',
                allowEmptyResults: true
            )

            archiveArtifacts(
                artifacts: 'reports/**/*',
                allowEmptyArchive: true
            )
        }

        success {
            echo 'SUCCESS: All pipeline stages passed and deployment completed!'
        }

        failure {
            echo 'FAILURE: One or more pipeline stages failed!'
        }

        cleanup {
            echo 'Cleanup completed.'
        }
    }
}

