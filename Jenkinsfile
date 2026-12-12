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
        DAST_TARGET = 'http://127.0.0.1:8000'
        
        // Configuration SonarCloud
        SONAR_PROJECT_KEY = 'zakaariaa_PharmacienApplication'
        SONAR_ORG = 'zakaariaa'
    }

    stages {

        stage('Checkout') {
            steps {
                echo 'Cloning PharmacienApplication...'
                checkout scm
            }
        }

        stage('Composer Install') {
            steps {
                sh 'composer install --no-interaction --prefer-dist --no-progress'
            }
        }

        stage('NPM Install') {
            steps {
                sh 'npm ci'
            }
        }

        stage('Frontend Build') {
            steps {
                sh 'npm run build'
            }
        }

        stage('Laravel Setup') {
            steps {
                sh '''
                    cp .env.example .env
                    php artisan key:generate --force
                    mkdir -p reports
                '''
            }
        }

        stage('Code Quality - Pint') {
            steps {
                sh 'vendor/bin/pint --test'
            }
        }

        stage('Dependency Audit') {
            steps {
                sh '''
                    composer audit
                    npm audit --audit-level=high
                '''
            }
        }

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
                        export DB_USERNAME="$DB_USERNAME"
                        export DB_PASSWORD="$DB_PASSWORD"
                        php artisan config:clear
                        php artisan migrate:fresh --force
                        php artisan test --log-junit reports/phpunit.xml || true
                    '''
                }
            }
        }

        // ==========================================
        // NOUVELLE ÉTAPE : SONARQUBE CLOUD
        // ==========================================
        stage('SonarQube Analysis') {
            steps {
                withSonarQubeEnv('SonarCloud') {
                    sh '''
                        docker run --rm \
                            -e SONAR_HOST_URL="${SONAR_HOST_URL}" \
                            -e SONAR_TOKEN="${SONAR_AUTH_TOKEN}" \
                            -v "$(pwd):/usr/src" \
                            sonarsource/sonar-scanner-cli
                    '''
                }
            }
        }

        stage('SAST - Semgrep') {
            steps {
                sh '''
                    semgrep scan --config p/php --error --exclude vendor --exclude node_modules .
                '''
            }
        }

        stage('Secrets Scan - Gitleaks') {
            steps {
                sh 'gitleaks detect --source . --verbose'
            }
        }

        stage('Docker Build + Trivy') {
            when {
                expression { fileExists('Dockerfile') }
            }
            steps {
                sh '''
                    docker build -t "$DOCKER_IMAGE" .
                    trivy image --severity HIGH,CRITICAL --exit-code 1 "$DOCKER_IMAGE"
                '''
            }
        }

        stage('DAST - OWASP ZAP') {
            steps {
                sh '''
                    mkdir -p reports
                    docker run --rm --network host \
                        -v "$WORKSPACE/reports:/zap/wrk/:rw" \
                        ghcr.io/zaproxy/zaproxy:stable \
                        zap-baseline.py -t "$DAST_TARGET" -J zap-report.json -r zap-report.html
                '''
            }
        }
    }

    post {
        always {
            echo 'Pipeline execution finished.'
            junit(testResults: 'reports/phpunit.xml', allowEmptyResults: true)
            archiveArtifacts(artifacts: 'reports/*', allowEmptyArchive: true)
        }
        success {
            echo 'SUCCESS: All pipeline stages passed!'
        }
        failure {
            echo 'FAILURE: One or more pipeline stages failed!'
        }
        cleanup {
            sh 'rm -f .env'
        }
    }
}
