
pipeline {
    agent any

    environment {
        APP_ENV = 'testing'
        APP_DEBUG = 'false'

        DB_CONNECTION = 'pgsql'
        DB_HOST = '127.0.0.1'
        DB_PORT = '5432'
        DB_DATABASE = 'pharmacy_ci'

        DOCKER_IMAGE = 'pharmacien-app:latest'
        DAST_TARGET = 'http://127.0.0.1:8001'

        SONAR_PROJECT_KEY = 'zakaariaa_PharmacienApplication'
        SONAR_ORG = 'zakaariaa'
    }

    stages {

        // ==========================================
        // 1. CHECKOUT
        // ==========================================
        stage('Checkout') {
            steps {
                echo 'Cloning PharmacienApplication...'
                checkout scm
            }
        }

        // ==========================================
        // 2. COMPOSER INSTALL
        // ==========================================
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

        // ==========================================
        // 3. NPM INSTALL
        // ==========================================
        stage('NPM Install') {
            steps {
                sh 'npm ci'
            }
        }

        // ==========================================
        // 4. FRONTEND BUILD
        // ==========================================
        stage('Frontend Build') {
            steps {
                sh 'npm run build'
            }
        }

        // ==========================================
        // 5. LARAVEL SETUP
        // ==========================================
        stage('Laravel Setup') {
            steps {
                sh '''
                    cp .env.example .env
                    php artisan key:generate --force
                    mkdir -p reports
                '''
            }
        }

        // ==========================================
        // 6. CODE QUALITY - PINT
        // ==========================================
        stage('Code Quality - Pint') {
            steps {
                sh '''
                    vendor/bin/pint --test
                '''
            }
        }

        // ==========================================
        // 7. DEPENDENCY AUDIT
        // ==========================================
        stage('Dependency Audit') {
            steps {
                sh '''
                    composer audit
                    npm audit --audit-level=high
                '''
            }
        }

        // ==========================================
        // 8. DATABASE + PHPUNIT
        // ==========================================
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

        // ==========================================
        // 9. SONARCLOUD
        // ==========================================
        stage('SonarQube Analysis') {
            steps {
                withCredentials([
                    string(
                        credentialsId: 'sonar-token',
                        variable: 'SONAR_TOKEN'
                    )
                ]) {
                    sh '''
                        set -e

                        docker run --rm \
                            -e SONAR_HOST_URL=https://sonarcloud.io \
                            -e SONAR_TOKEN="$SONAR_TOKEN" \
                            -e SONAR_SCANNER_JAVA_OPTS="-Djava.net.preferIPv4Stack=true -Djava.net.preferIPv6Addresses=false" \
                            -v "$(pwd):/usr/src" \
                            sonarsource/sonar-scanner-cli
                    '''
                }
            }
        }

        // ==========================================
        // 10. SAST - SEMGREP VIA DOCKER
        // ==========================================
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

        // ==========================================
        // 11. GITLEAKS
        // ==========================================
        stage('Secrets Scan - Gitleaks') {
            steps {
                sh '''
                    set -e

                    docker run --rm \
                        -v "$(pwd):/repo" \
                        zricethezav/gitleaks:latest \
                        detect \
                        --source /repo \
                        --verbose \
                        --report-format json \
                        --report-path /repo/reports/gitleaks.json
                '''
            }
        }

        // ==========================================
        // 12. DOCKER BUILD + TRIVY
        // ==========================================
        stage('Docker Build + Trivy') {
            when {
                expression {
                    fileExists('Dockerfile')
                }
            }
            steps {
                sh '''
                    set -e

                    docker build -t "$DOCKER_IMAGE" .

                    docker run --rm \
                        -v /var/run/docker.sock:/var/run/docker.sock \
                        -v "$HOME/.cache/trivy:/root/.cache/" \
                        aquasec/trivy:latest \
                        image \
                        --severity HIGH,CRITICAL \
                        --exit-code 1 \
                        "$DOCKER_IMAGE"
                '''
            }
        }

        // ==========================================
        // 13. DAST - OWASP ZAP
        // ==========================================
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

                        echo "Starting OWASP ZAP..."

                        docker run --rm \
                            --network host \
                            -v "$WORKSPACE/reports:/zap/wrk/:rw" \
                            ghcr.io/zaproxy/zaproxy:stable \
                            zap-baseline.py \
                            -t "$DAST_TARGET" \
                            -J zap-report.json \
                            -r zap-report.html
                    '''
                }
            }
        }
    }

    // ==========================================
    // POST ACTIONS
    // ==========================================
    post {

        always {
            echo 'Pipeline execution finished.'

            sh '''
                if [ -f reports/laravel-server.pid ]; then
                    kill "$(cat reports/laravel-server.pid)" 2>/dev/null || true
                    rm -f reports/laravel-server.pid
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

            sh '''
                rm -f .env
            '''
        }

        success {
            echo 'SUCCESS: All pipeline stages passed!'
        }

        failure {
            echo 'FAILURE: One or more pipeline stages failed!'
        }

        cleanup {
            echo 'Cleanup completed.'
        }
    }
}
